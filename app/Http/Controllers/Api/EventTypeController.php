<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EventTypeController extends Controller
{
    public function index()
    {
        return response()->json(EventType::orderBy('sortOrder')->get());
    }

    public function active()
    {
        $eventTypes = EventType::where('isActive', true)
            ->with(['decorations' => function ($query) {
                $query->where('isActive', true);
            }])
            ->orderBy('sortOrder')
            ->get();

        return response()->json($eventTypes);
    }

    public function show($id)
    {
        $eventType = EventType::with('decorations.decorationImages')->find($id);

        if (!$eventType) {
            return response()->json(['message' => 'Event type not found'], 404);
        }

        return response()->json($eventType);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nameAr' => 'required|string|max:255',
            'nameFr' => 'nullable|string|max:255',
            'nameEn' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'basePrice' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($request->nameEn ?: $request->nameAr);
        }

        $eventType = EventType::create($data);

        return response()->json($eventType, 201);
    }

    public function update(Request $request, $id)
    {
        $eventType = EventType::find($id);

        if (!$eventType) {
            return response()->json(['message' => 'Event type not found'], 404);
        }

        $eventType->update($request->all());

        return response()->json($eventType);
    }

    public function destroy($id)
    {
        $eventType = EventType::find($id);

        if (!$eventType) {
            return response()->json(['message' => 'Event type not found'], 404);
        }

        $eventType->delete();

        return response()->json(['message' => 'Event type deleted']);
    }

    public function seed()
    {
        $defaults = [
            ['nameAr' => 'عرس', 'nameFr' => 'Mariage', 'nameEn' => 'Wedding', 'slug' => 'wedding', 'icon' => 'fas fa-heart', 'isActive' => true, 'sortOrder' => 1],
            ['nameAr' => 'خطوبة', 'nameFr' => 'Fiançailles', 'nameEn' => 'Engagement', 'slug' => 'engagement', 'icon' => 'fas fa-ring', 'isActive' => true, 'sortOrder' => 2],
            ['nameAr' => 'عيد ميلاد', 'nameFr' => 'Anniversaire', 'nameEn' => 'Birthday', 'slug' => 'birthday', 'icon' => 'fas fa-birthday-cake', 'isActive' => true, 'sortOrder' => 3],
            ['nameAr' => 'تخرج', 'nameFr' => 'Diplomation', 'nameEn' => 'Graduation', 'slug' => 'graduation', 'icon' => 'fas fa-graduation-cap', 'isActive' => true, 'sortOrder' => 4],
            ['nameAr' => 'شركات', 'nameFr' => 'Entreprise', 'nameEn' => 'Corporate', 'slug' => 'corporate', 'icon' => 'fas fa-building', 'isActive' => true, 'sortOrder' => 5],
            ['nameAr' => 'مناسبات خاصة', 'nameFr' => 'Événements spéciaux', 'nameEn' => 'Special Events', 'slug' => 'special', 'icon' => 'fas fa-star', 'isActive' => true, 'sortOrder' => 6],
        ];

        foreach ($defaults as $eventType) {
            EventType::firstOrCreate(['slug' => $eventType['slug']], $eventType);
        }

        return response()->json(['message' => 'Event types seeded successfully', 'data' => EventType::all()]);
    }
}
