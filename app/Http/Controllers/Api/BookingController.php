<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingCapacity;
use App\Models\Customer;
use App\Models\DayAvailability;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['customer', 'eventType', 'decoration']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('bookingNumber', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('fullName', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('startDate')) {
            $query->where('eventDate', '>=', $request->startDate);
        }

        if ($request->filled('endDate')) {
            $query->where('eventDate', '<=', $request->endDate);
        }

        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);
        $total = $query->count();

        $bookings = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        if ($bookings->isNotEmpty()) {
            $customerIds = $bookings->pluck('customer_id')->unique()->filter();
            if ($customerIds->isNotEmpty()) {
                $bookingCounts = Booking::whereIn('customer_id', $customerIds)
                    ->groupBy('customer_id')
                    ->selectRaw('customer_id, count(*) as count')
                    ->pluck('count', 'customer_id');
                $bookings->each(function ($b) use ($bookingCounts) {
                    if ($b->customer) {
                        $b->customer->bookings_count = $bookingCounts[$b->customer_id] ?? 0;
                    }
                });
            }
        }

        return response()->json([
            'bookings' => $bookings,
            'total' => $total,
            'page' => (int) $page,
            'limit' => (int) $limit,
            'totalPages' => ceil($total / $limit),
        ]);
    }

    public function myBookings(Request $request)
    {
        $bookings = $request->user()->bookings()
            ->with(['customer', 'eventType', 'decoration', 'wilaya'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($bookings);
    }

    public function show($id)
    {
        $booking = Booking::with([
            'customer', 'eventType', 'decoration',
            'payments', 'invoices', 'contracts', 'wilaya', 'commune',
        ])->find($id);

        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        return response()->json($booking);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'event_type_id' => 'required|exists:event_types,id',
            'eventDate' => 'required|date',
            'decoration_id' => 'nullable|exists:decorations,id',
            'depositAmount' => 'nullable|numeric',
            'totalAmount' => 'nullable|numeric',
            'status' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();
        $data['admin_id'] = $request->user()->id;

        if (empty($data['bookingNumber'])) {
            $data['bookingNumber'] = 'BLM-' . strtoupper(substr(uniqid(), -4));
        }

        $booking = Booking::create($data);

        return response()->json($booking, 201);
    }

    public function checkAvailability(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $existingCount = Booking::whereDate('eventDate', $date)
            ->whereIn('status', ['pending', 'confirmed', 'approved'])
            ->count();

        $capacity = BookingCapacity::where('date', $date)->first();

        $maxBookings = $capacity ? $capacity->max_bookings : 2;
        $isClosed = $capacity ? $capacity->isClosed : false;
        $remaining = max(0, $maxBookings - $existingCount);

        return response()->json([
            'date' => $date,
            'existing' => $existingCount,
            'max' => (int) $maxBookings,
            'remaining' => $remaining,
            'available' => $remaining > 0 && !$isClosed,
            'isClosed' => $isClosed,
        ]);
    }

    public function createPublic(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'fullName' => 'required|string|max:255',
            'eventDate' => 'required|date',
            'event_type_id' => 'nullable|integer|exists:event_types,id',
            'decoration_id' => 'nullable|integer|exists:decorations,id',
            'wilaya_id' => 'nullable|integer|exists:wilayas,id',
            'eventDetails' => 'nullable|string',
            'depositAmount' => 'nullable|numeric',
            'budget' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check daily limit
        $existingCount = Booking::whereDate('eventDate', $request->eventDate)
            ->whereIn('status', ['pending', 'confirmed', 'approved'])
            ->count();

        $capacity = BookingCapacity::where('date', $request->eventDate)->first();
        $maxBookings = $capacity ? $capacity->max_bookings : 2;

        if (($capacity && $capacity->isClosed) || $existingCount >= $maxBookings) {
            return response()->json([
                'message' => 'عذراً، هذا التاريخ ممتلئ بالكامل. يرجى اختيار تاريخ آخر.'
            ], 422);
        }

        $customer = Customer::where('phone', $request->phone)->first();

        $isNewCustomer = false;
        if ($customer) {
            $customer->update(['fullName' => $request->fullName]);
        } else {
            $isNewCustomer = true;
            $tempPassword = substr(str_shuffle('abcdefghijklmnopqrstuvwxyz0123456789'), 0, 8);
            $customer = Customer::create([
                'phone' => $request->phone,
                'fullName' => $request->fullName,
                'password' => Hash::make($tempPassword),
            ]);
        }

        $carbonDate = Carbon::parse($request->eventDate);
        $dayOfWeek = $carbonDate->dayOfWeek;
        $ourDayOfWeek = ($dayOfWeek + 6) % 7;

        $dayAvailability = DayAvailability::where('dayOfWeek', $ourDayOfWeek)->first();

        if (!$dayAvailability || !$dayAvailability->isActive) {
            return response()->json(['message' => 'هذا اليوم غير متاح للحجوزات'], 422);
        }

        $bookingNumber = 'BLM-' . strtoupper(substr(uniqid(), -4));

        $booking = Booking::create([
            'bookingNumber' => $bookingNumber,
            'customer_id' => $customer->id,
            'event_type_id' => $request->eventTypeId,
            'decoration_id' => $request->decorationId,
            'wilaya_id' => $request->wilayaId,
            'eventDate' => $request->eventDate,
            'eventDetails' => $request->eventDetails,
            'depositAmount' => $request->depositAmount,
            'budget' => $request->budget,
            'status' => 'pending',
        ]);

        $token = $customer->createToken('customer-token', ['customer'])->plainTextToken;

        $customerBookingCount = Booking::where('customer_id', $customer->id)->count();

        return response()->json([
            'booking' => $booking->load(['customer', 'eventType', 'decoration', 'wilaya']),
            'token' => $token,
            'customer' => $customer,
            'customerBookingCount' => $customerBookingCount,
            'tempPassword' => ($isNewCustomer && isset($tempPassword)) ? $tempPassword : null,
            'instagramUrl' => 'https://instagram.com/bloomevents',
        ], 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $booking->update(['status' => $request->status]);

        if ($booking->customer) {
            Notification::create([
                'type' => 'booking_status',
                'message' => "Booking {$booking->bookingNumber} status changed to {$request->status}",
                'customer_id' => $booking->customer_id,
            ]);
        }

        Notification::create([
            'type' => 'booking_status',
            'message' => "Booking {$booking->bookingNumber} status changed to {$request->status}",
            'admin_id' => $booking->admin_id ?: 1,
        ]);

        return response()->json($booking->load(['customer', 'eventType', 'decoration']));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $booking->update($request->all());

        return response()->json($booking);
    }

    public function stats()
    {
        $total = Booking::count();
        $byStatus = Booking::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');
        $totalRevenue = Booking::sum('totalAmount');
        $totalDeposits = Booking::sum('depositAmount');
        $totalCustomers = Customer::count();

        return response()->json([
            'total' => $total,
            'byStatus' => $byStatus,
            'totalRevenue' => $totalRevenue,
            'totalDeposits' => $totalDeposits,
            'totalCustomers' => $totalCustomers,
        ]);
    }

    public function monthlyAnalytics(Request $request)
    {
        $year = $request->input('year', date('Y'));

        $analytics = Booking::whereYear('eventDate', $year)
            ->selectRaw('MONTH(eventDate) as month, count(*) as count, sum(totalAmount) as revenue, sum(depositAmount) as deposits')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json($analytics);
    }
}
