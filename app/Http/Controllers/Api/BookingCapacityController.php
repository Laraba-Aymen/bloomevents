<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookingCapacity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingCapacityController extends Controller
{
    public function index()
    {
        return response()->json(BookingCapacity::orderBy('date', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'max_bookings' => 'required|integer|min:1|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $capacity = BookingCapacity::updateOrCreate(
            ['date' => $request->date],
            [
                'max_bookings' => $request->max_bookings,
                'admin_id' => $request->user()->id,
            ]
        );

        return response()->json($capacity);
    }

    public function show($id)
    {
        $capacity = BookingCapacity::find($id);

        if (!$capacity) {
            return response()->json(['message' => 'Capacity not found'], 404);
        }

        return response()->json($capacity);
    }

    public function update(Request $request, $id)
    {
        $capacity = BookingCapacity::find($id);

        if (!$capacity) {
            return response()->json(['message' => 'Capacity not found'], 404);
        }

        $capacity->update($request->only(['max_bookings', 'isClosed']));

        return response()->json($capacity);
    }

    public function destroy($id)
    {
        $capacity = BookingCapacity::find($id);

        if (!$capacity) {
            return response()->json(['message' => 'Capacity not found'], 404);
        }

        $capacity->delete();

        return response()->json(['message' => 'Capacity deleted']);
    }
}
