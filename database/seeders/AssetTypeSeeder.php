<?php

namespace Database\Seeders;

use App\Models\AssetType;
use Illuminate\Database\Seeder;

class AssetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = [
            ['name' => 'Bàn học', 'code' => 'TABLE', 'description' => 'Bàn dùng trong lớp học hoặc văn phòng'],
            ['name' => 'Ghế', 'code' => 'CHAIR', 'description' => 'Ghế cho học sinh hoặc nhân viên'],
            ['name' => 'Máy chiếu', 'code' => 'PROJECTOR', 'description' => 'Thiết bị trình chiếu trong lớp học'],
            ['name' => 'Máy tính', 'code' => 'COMPUTER', 'description' => 'Máy tính bàn hoặc laptop'],
            ['name' => 'Tủ đựng tài liệu', 'code' => 'CABINET', 'description' => 'Tủ chứa hồ sơ, tài liệu'],
            ['name' => 'Điều hòa', 'code' => 'AIRCON', 'description' => 'Máy lạnh / điều hòa không khí'],
            ['name' => 'Thiết bị mạng', 'code' => 'NETWORK', 'description' => 'Router, Switch, Access Point'],
        ];

        foreach ($types as $t) {
            AssetType::firstOrCreate(['name' => $t['name']], $t);
        }
    }
}
