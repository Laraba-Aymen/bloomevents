<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commune;
use App\Models\Wilaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WilayaController extends Controller
{
    public function index()
    {
        return response()->json(Wilaya::with('communes')->orderBy('code')->get());
    }

    public function show($id)
    {
        $wilaya = Wilaya::with('communes')->find($id);

        if (!$wilaya) {
            return response()->json(['message' => 'Wilaya not found'], 404);
        }

        return response()->json($wilaya);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'nameFr' => 'nullable|string|max:255',
            'code' => 'nullable|integer|unique:wilayas,code',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $wilaya = Wilaya::create($request->all());

        return response()->json($wilaya, 201);
    }

    public function update(Request $request, $id)
    {
        $wilaya = Wilaya::find($id);

        if (!$wilaya) {
            return response()->json(['message' => 'Wilaya not found'], 404);
        }

        $wilaya->update($request->all());

        return response()->json($wilaya);
    }

    public function active()
    {
        return response()->json(Wilaya::with('communes')->active()->orderBy('code')->get());
    }

    public function toggleActive($id)
    {
        $wilaya = Wilaya::find($id);

        if (!$wilaya) {
            return response()->json(['message' => 'Wilaya not found'], 404);
        }

        $wilaya->update(['is_active' => !$wilaya->is_active]);

        return response()->json($wilaya);
    }

    public function destroy($id)
    {
        $wilaya = Wilaya::find($id);

        if (!$wilaya) {
            return response()->json(['message' => 'Wilaya not found'], 404);
        }

        $wilaya->delete();

        return response()->json(['message' => 'Wilaya deleted']);
    }

    public function storeCommune(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'nameFr' => 'nullable|string|max:255',
            'wilaya_id' => 'required|exists:wilayas,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $commune = Commune::create($request->all());

        return response()->json($commune, 201);
    }

    public function updateCommune(Request $request, $id)
    {
        $commune = Commune::find($id);

        if (!$commune) {
            return response()->json(['message' => 'Commune not found'], 404);
        }

        $commune->update($request->all());

        return response()->json($commune);
    }

    public function destroyCommune($id)
    {
        $commune = Commune::find($id);

        if (!$commune) {
            return response()->json(['message' => 'Commune not found'], 404);
        }

        $commune->delete();

        return response()->json(['message' => 'Commune deleted']);
    }

    public function seed()
    {
        $wilayas = [
            ['name' => 'أدرار', 'nameFr' => 'Adrar', 'code' => 1, 'communes' => ['أدرار', 'تامست', 'سال', 'بودة', 'أولف']],
            ['name' => 'الشلف', 'nameFr' => 'Chlef', 'code' => 2, 'communes' => ['الشلف', 'المرسى', 'بني حواء', 'وادي فهم', 'أولاد فارس']],
            ['name' => 'الأغواط', 'nameFr' => 'Laghouat', 'code' => 3, 'communes' => ['الأغواط', 'آفلو', 'عين ماضي', 'البيضاء', 'قصر الحيران']],
            ['name' => 'بسكرة', 'nameFr' => 'Biskra', 'code' => 7, 'communes' => ['بسكرة', 'طولقة', 'أولاد جلال', 'سيدي عقبة', 'جمورة']],
            ['name' => 'الجزائر', 'nameFr' => 'Alger', 'code' => 16, 'communes' => ['الجزائر الوسطى', 'باب الوادي', 'بوزريعة', 'الحراش', 'براقي']],
            ['name' => 'عنابة', 'nameFr' => 'Annaba', 'code' => 23, 'communes' => ['عنابة', 'الحجار', 'البوني', 'برحال', 'سيدي عمار']],
            ['name' => 'قسنطينة', 'nameFr' => 'Constantine', 'code' => 25, 'communes' => ['قسنطينة', 'الخروب', 'حامة بوزيان', 'زيغود يوسف', 'عبد الحفيظ بوصوف']],
            ['name' => 'وهران', 'nameFr' => 'Oran', 'code' => 31, 'communes' => ['وهران', 'بين الجبيلات', 'السانية', 'بطيوة', 'المسرغين']],
            ['name' => 'سطيف', 'nameFr' => 'Sétif', 'code' => 19, 'communes' => ['سطيف', 'العلمة', 'عين أرنات', 'عين ولمان', 'بني ورتيلان']],
            ['name' => 'تيبازة', 'nameFr' => 'Tipaza', 'code' => 42, 'communes' => ['تيبازة', 'شرشال', 'القليعة', 'حجوط', 'سيدي غيلاس']],
            ['name' => 'تلمسان', 'nameFr' => 'Tlemcen', 'code' => 13, 'communes' => ['تلمسان', 'شتوان', 'الحناية', 'مغنية', 'ندرومة']],
            ['name' => 'ورقلة', 'nameFr' => 'Ouargla', 'code' => 30, 'communes' => ['ورقلة', 'الرويبات', 'حاسي مسعود', 'انقوسة', 'حاسي بن عبد الله']],
            ['name' => 'بجاية', 'nameFr' => 'Béjaïa', 'code' => 6, 'communes' => ['بجاية', 'أكفادو', 'أميزور', 'وقاد,', 'صدوق']],
        ];

        foreach ($wilayas as $wilayaData) {
            $communes = $wilayaData['communes'];
            unset($wilayaData['communes']);

            $wilaya = Wilaya::firstOrCreate(['code' => $wilayaData['code']], $wilayaData);

            foreach ($communes as $communeName) {
                Commune::firstOrCreate([
                    'name' => $communeName,
                    'wilaya_id' => $wilaya->id,
                ]);
            }
        }

        return response()->json(['message' => 'Wilayas seeded successfully', 'data' => Wilaya::with('communes')->get()]);
    }
}
