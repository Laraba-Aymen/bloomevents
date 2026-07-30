<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookingCapacity;
use App\Models\WaitingList;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CalendarController extends Controller
{
    public function month(Request $request)
    {
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $startOfMonth = Carbon::create($year, $month, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $days = [];

        $current = $startOfMonth->copy();
        while ($current->lte($endOfMonth)) {
            $dateStr = $current->format('Y-m-d');

            $capacity = BookingCapacity::firstOrCreate(
                ['date' => $dateStr],
                [
                    'morning' => 0,
                    'afternoon' => 0,
                    'evening' => 0,
                    'isClosed' => false,
                ]
            );

            $bookingsCount = \App\Models\Booking::where('eventDate', $dateStr)
                ->whereIn('status', ['confirmed', 'pending'])
                ->count();

            $days[] = [
                'date' => $dateStr,
                'dayOfWeek' => $current->dayOfWeekIso,
                'dayName' => $current->locale('en')->dayName,
                'capacity' => $capacity,
                'bookingsCount' => $bookingsCount,
            ];

            $current->addDay();
        }

        return response()->json([
            'year' => (int) $year,
            'month' => (int) $month,
            'days' => $days,
        ]);
    }

    public function updateCapacity(Request $request, $date)
    {
        $validator = Validator::make($request->all(), [
            'morning' => 'nullable|integer|min:0',
            'afternoon' => 'nullable|integer|min:0',
            'evening' => 'nullable|integer|min:0',
            'isClosed' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $capacity = BookingCapacity::updateOrCreate(
            ['date' => $date],
            $request->only(['morning', 'afternoon', 'evening', 'isClosed'])
        );

        return response()->json($capacity);
    }

    public function waitingList(Request $request)
    {
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $entries = WaitingList::with(['customer', 'booking'])
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($entries);
    }
}
