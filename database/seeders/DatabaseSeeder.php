<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Operator;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Pemilik Server
        User::create([
            'role' => 'admin',
            'name' => 'Owner SakuData',
            'store_name' => 'Pusat Server TGP',
            'email' => 'admin@sakudata.id',
            'phone' => '081100000000',
            'password' => Hash::make('admin123'),
            'pin' => Hash::make('123456'),
            'balance' => 0,
            'status' => 'active',
        ]);

        // 2. Akun Demo Agen Konter (Sesuai Desain Figma)
        User::create([
            'role' => 'agent',
            'name' => 'Budi Santoso',
            'store_name' => 'Konter Maju Jaya',
            'email' => 'agen@sakudata.id',
            'phone' => '081234567890',
            'password' => Hash::make('123456'),
            'pin' => Hash::make('123456'),
            'balance' => 2450000,
            'status' => 'active',
        ]);

        // 3. Master Operator & Prefix Nomor HP
        $tsel = Operator::create([
            'name' => 'Telkomsel',
            'code' => 'TSEL',
            'prefixes' => '0811,0812,0813,0821,0822,0823,0851,0852,0853',
            'badge_color' => '#EF4444',
        ]);

        $xl = Operator::create([
            'name' => 'XL Axiata',
            'code' => 'XL',
            'prefixes' => '0817,0818,0819,0859,0877,0878',
            'badge_color' => '#3B82F6',
        ]);

        $axis = Operator::create([
            'name' => 'Axis',
            'code' => 'AXIS',
            'prefixes' => '0831,0832,0833,0838',
            'badge_color' => '#8B5CF6',
        ]);

        $isat = Operator::create([
            'name' => 'Indosat Ooredoo',
            'code' => 'ISAT',
            'prefixes' => '0814,0815,0816,0855,0856,0857,0858',
            'badge_color' => '#EAB308',
        ]);

        $tri = Operator::create([
            'name' => 'Tri (3)',
            'code' => 'TRI',
            'prefixes' => '0895,0896,0897,0898,0899',
            'badge_color' => '#EC4899',
        ]);

        $smart = Operator::create([
            'name' => 'Smartfren',
            'code' => 'SMART',
            'prefixes' => '0881,0882,0883,0884,0885,0886,0887,0888,0889',
            'badge_color' => '#F43F5E',
        ]);

        // 4. Contoh Produk Bundling & Kuota
        $products = [
            [
                'operator_id' => $tsel->id,
                'tgp_code' => 'TSEL15GB',
                'name' => 'Bundling Data 15GB 30 Hari',
                'category' => 'bundling',
                'description' => 'Kuota utama nasional 24 jam masa aktif 30 hari.',
                'modal_price' => 42000,
                'margin' => 500,
                'selling_price' => 42500,
                'suggested_retail_price' => 48000,
                'is_hot' => true,
            ],
            [
                'operator_id' => $tsel->id,
                'tgp_code' => 'TSEL5GB7D',
                'name' => 'Kuota Harian 5GB 7 Hari',
                'category' => 'kuota_harian',
                'description' => 'Kuota internet all jaringan berlaku 7 hari.',
                'modal_price' => 18500,
                'margin' => 500,
                'selling_price' => 19000,
                'suggested_retail_price' => 23000,
                'is_hot' => false,
            ],
            [
                'operator_id' => $xl->id,
                'tgp_code' => 'XLXTRA20GB',
                'name' => 'Bundling Xtra Combo 20GB',
                'category' => 'bundling',
                'description' => '15GB Kuota Utama + 5GB Kuota Aplikasi 30 Hari.',
                'modal_price' => 54000,
                'margin' => 500,
                'selling_price' => 54500,
                'suggested_retail_price' => 60000,
                'is_hot' => true,
            ],
            [
                'operator_id' => $axis->id,
                'tgp_code' => 'AXISBRONET10',
                'name' => 'Bronet 24 Jam 10GB 30 Hari',
                'category' => 'bundling',
                'description' => 'Kuota full 24 jam tanpa pembagian waktu.',
                'modal_price' => 31000,
                'margin' => 500,
                'selling_price' => 31500,
                'suggested_retail_price' => 36000,
                'is_hot' => true,
            ],
        ];

        foreach ($products as $item) {
            Product::create($item);
        }
    }
}