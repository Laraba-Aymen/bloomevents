<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookingCapacity;
use App\Models\DayAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DayAvailabilityController extends Controller
{
    public function index()
    {
        return response()->json(DayAvailability::orderBy('dayOfWeek')->get());
    }

    public function show($dayOfWeek)
    {
        $day = DayAvailability::where('dayOfWeek', $dayOfWeek)->first();

        if (!$day) {
            return response()->json(['message' => 'Day not found'], 404);
        }

        return response()->json($day);
    }

    public function update(Request $request, $dayOfWeek)
    {
        $validator = Validator::make($request->all(), [
            'maxBookings' => 'nullable|integer|min:0',
            'isActive' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $day = DayAvailability::updateOrCreate(
            ['dayOfWeek' => $dayOfWeek],
            $request->only(['maxBookings', 'isActive'])
        );

        return response()->json($day);
    }

    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'days' => 'required|array',
            'days.*.dayOfWeek' => 'required|integer|between:1,7',
            'days.*.maxBookings' => 'nullable|integer|min:0',
            'days.*.isActive' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        foreach ($request->days as $dayData) {
            DayAvailability::updateOrCreate(
                ['dayOfWeek' => $dayData['dayOfWeek']],
                [
                    'maxBookings' => $dayData['maxBookings'] ?? 3,
                    'isActive' => $dayData['isActive'] ?? true,
                ]
            );
        }

        return response()->json(['message' => 'Days updated successfully', 'data' => DayAvailability::orderBy('dayOfWeek')->get()]);
    }

    public function seed()
    {
        $defaults = [
            ['dayOfWeek' => 1, 'maxBookings' => 3, 'isActive' => true],
            ['dayOfWeek' => 2, 'maxBookings' => 3, 'isActive' => true],
            ['dayOfWeek' => 3, 'maxBookings' => 3, 'isActive' => true],
            ['dayOfWeek' => 4, 'maxBookings' => 3, 'isActive' => true],
            ['dayOfWeek' => 5, 'maxBookings' => 3, 'isActive' => true],
            ['dayOfWeek' => 6, 'maxBookings' => 3, 'isActive' => true],
            ['dayOfWeek' => 7, 'maxBookings' => 2, 'isActive' => false],
        ];

        foreach ($defaults as $day) {
            DayAvailability::firstOrCreate(
                ['dayOfWeek' => $day['dayOfWeek']],
                $day
            );
        }

        return response()->json(['message' => 'Day availabilities seeded successfully', 'data' => DayAvailability::orderBy('dayOfWeek')->get()]);
    }

    public function availableDates($year, $month)
    {
        $startOfMonth = Carbon::create($year, $month, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $availableDates = [];

        $current = $startOfMonth->copy();
        while ($current->lte($endOfMonth)) {
            $dayOfWeek = $current->dayOfWeekIso;
            $dateStr = $current->format('Y-m-d');

            $dayAvailability = DayAvailability::where('dayOfWeek', $dayOfWeek)->first();

            if ($dayAvailability && $dayAvailability->isActive) {
                $capacity = BookingCapacity::where('date', $dateStr)->first();

                if (!$capacity || !$capacity->isClosed) {
                    $availableDates[] = $dateStr;
                }
            }

            $current->addDay();
        }

        return response()->json($availableDates);
    }
}
