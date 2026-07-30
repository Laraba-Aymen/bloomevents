<?php

namespace Database\Seeders;

use App\Models\Commune;
use App\Models\Wilaya;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WilayaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $wilayas = [
            ['name' => 'الجزائر', 'nameFr' => 'Alger', 'code' => '16', 'communes' => [
                ['name' => 'الجزائر الوسطى', 'nameFr' => 'Alger Centre'],
                ['name' => 'باب الزوار', 'nameFr' => 'Bab Ezzouar'],
                ['name' => 'بوزريعة', 'nameFr' => 'Bouzareah'],
                ['name' => 'الحراش', 'nameFr' => 'El Harrach'],
            ]],
            ['name' => 'وهران', 'nameFr' => 'Oran', 'code' => '31', 'communes' => [
                ['name' => 'وهران', 'nameFr' => 'Oran'],
                ['name' => 'بئر الجير', 'nameFr' => 'Bir El Djir'],
                ['name' => 'السانية', 'nameFr' => 'Es Senia'],
                ['name' => 'قديل', 'nameFr' => 'Gdyel'],
            ]],
            ['name' => 'قسنطينة', 'nameFr' => 'Constantine', 'code' => '25', 'communes' => [
                ['name' => 'قسنطينة', 'nameFr' => 'Constantine'],
                ['name' => 'الخروب', 'nameFr' => 'El Khroub'],
                ['name' => 'عين سمارة', 'nameFr' => 'Ain Smara'],
                ['name' => 'حامة بوزيان', 'nameFr' => 'Hamma Bouziane'],
            ]],
            ['name' => 'عنابة', 'nameFr' => 'Annaba', 'code' => '23', 'communes' => [
                ['name' => 'عنابة', 'nameFr' => 'Annaba'],
                ['name' => 'الحجار', 'nameFr' => 'El Hadjar'],
                ['name' => 'البوني', 'nameFr' => 'El Bouni'],
            ]],
            ['name' => 'البليدة', 'nameFr' => 'Blida', 'code' => '9', 'communes' => [
                ['name' => 'البليدة', 'nameFr' => 'Blida'],
                ['name' => 'بوفاريك', 'nameFr' => 'Boufarik'],
                ['name' => 'بوعينان', 'nameFr' => 'Bouinan'],
            ]],
            ['name' => 'باتنة', 'nameFr' => 'Batna', 'code' => '5', 'communes' => [
                ['name' => 'باتنة', 'nameFr' => 'Batna'],
                ['name' => 'تازولت', 'nameFr' => 'Tazoult'],
                ['name' => 'عين ياقوت', 'nameFr' => 'Ain Yagout'],
            ]],
            ['name' => 'الجلفة', 'nameFr' => 'Djelfa', 'code' => '17', 'communes' => [
                ['name' => 'الجلفة', 'nameFr' => 'Djelfa'],
                ['name' => 'عين وسارة', 'nameFr' => 'Ain Oussera'],
                ['name' => 'مسعد', 'nameFr' => 'Messaad'],
            ]],
            ['name' => 'سطيف', 'nameFr' => 'Setif', 'code' => '19', 'communes' => [
                ['name' => 'سطيف', 'nameFr' => 'Setif'],
                ['name' => 'العلمة', 'nameFr' => 'El Eulma'],
                ['name' => 'عين أزال', 'nameFr' => 'Ain Azel'],
            ]],
            ['name' => 'سيدي بلعباس', 'nameFr' => 'Sidi Bel Abbes', 'code' => '22', 'communes' => [
                ['name' => 'سيدي بلعباس', 'nameFr' => 'Sidi Bel Abbes'],
                ['name' => 'سيدي علي بوسيدي', 'nameFr' => 'Sidi Ali Boussidi'],
                ['name' => 'تلموني', 'nameFr' => 'Telagh'],
            ]],
            ['name' => 'بسكرة', 'nameFr' => 'Biskra', 'code' => '7', 'communes' => [
                ['name' => 'بسكرة', 'nameFr' => 'Biskra'],
                ['name' => 'طولقة', 'nameFr' => 'Tolga'],
                ['name' => 'أولاد جلال', 'nameFr' => 'Ouled Djellal'],
            ]],
            ['name' => 'تبسة', 'nameFr' => 'Tebessa', 'code' => '12', 'communes' => [
                ['name' => 'تبسة', 'nameFr' => 'Tebessa'],
                ['name' => 'العوينات', 'nameFr' => 'El Ouinet'],
                ['name' => 'بكارية', 'nameFr' => 'Bekkaria'],
            ]],
            ['name' => 'تلمسان', 'nameFr' => 'Tlemcen', 'code' => '13', 'communes' => [
                ['name' => 'تلمسان', 'nameFr' => 'Tlemcen'],
                ['name' => 'شتوان', 'nameFr' => 'Chetouane'],
                ['name' => 'منصورة', 'nameFr' => 'Mansourah'],
            ]],
            ['name' => 'بجاية', 'nameFr' => 'Bejaia', 'code' => '6', 'communes' => [
                ['name' => 'بجاية', 'nameFr' => 'Bejaia'],
                ['name' => 'أوقاس', 'nameFr' => 'Aokas'],
                ['name' => 'تيشي', 'nameFr' => 'Tichy'],
            ]],
        ];

        foreach ($wilayas as $data) {
            $wilaya = Wilaya::firstOrCreate(
                ['code' => $data['code']],
                ['name' => $data['name'], 'nameFr' => $data['nameFr']]
            );

            foreach ($data['communes'] as $commune) {
                Commune::firstOrCreate(
                    ['name' => $commune['name'], 'wilaya_id' => $wilaya->id],
                    ['nameFr' => $commune['nameFr']]
                );
            }
        }
    }
}
