<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;
use App\Models\User;
use App\Models\Customer;
use App\Models\Bantuan;
use App\Models\Umkm;
use App\Models\Ticketing;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // ROLES
        // ==========================================
        $adminRole    = Role::create(['id' => Str::uuid(), 'name' => 'admin']);
        $surveyorRole = Role::create(['id' => Str::uuid(), 'name' => 'surveyor']);
        $customerRole = Role::create(['id' => Str::uuid(), 'name' => 'customer']);

        // ==========================================
        // USERS (Admin & Surveyor)
        // ==========================================
        $admin = User::create([
            'id'       => Str::uuid(),
            'role_id'  => $adminRole->id,
            'name'     => 'Super Admin',
            'email'    => 'admin@monitoring.com',
            'password' => Hash::make('password'),
        ]);

        $surveyor = User::create([
            'id'       => Str::uuid(),
            'role_id'  => $surveyorRole->id,
            'name'     => 'Budi Surveyor',
            'email'    => 'surveyor@monitoring.com',
            'password' => Hash::make('password'),
        ]);

        // ==========================================
        // CUSTOMERS
        // ==========================================
        $siti = Customer::create([
            'id'                => Str::uuid(),
            'role_id'           => $customerRole->id,
            'name'              => 'Siti Rahayu',
            'email'             => 'siti@gmail.com',
            'password'          => Hash::make('password'),
            'nik'               => '3301012501900001',
            'alamat'            => 'Jl. Merdeka No. 10, Yogyakarta',
            'tgl_lahir'         => '1990-01-25',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $joko = Customer::create([
            'id'                => Str::uuid(),
            'role_id'           => $customerRole->id,
            'name'              => 'Joko Santoso',
            'email'             => 'joko@gmail.com',
            'password'          => Hash::make('password'),
            'nik'               => '3301015505880002',
            'alamat'            => 'Jl. Kenanga No. 5, Sleman',
            'tgl_lahir'         => '1988-05-15',
            'status_verifikasi' => 'terverifikasi',
        ]);

        // ==========================================
        // BANTUAN
        // ==========================================
        $kurMikro = Bantuan::create([
            'id'           => Str::uuid(),
            'nama_bantuan' => 'KUR Mikro',
            'min_bantuan'  => 1000000,
            'max_bantuan'  => 50000000,
            'bunga_persen' => 6.0,
            'max_tenor'    => 36,
        ]);

        $kurKecil = Bantuan::create([
            'id'           => Str::uuid(),
            'nama_bantuan' => 'KUR Kecil',
            'min_bantuan'  => 50000000,
            'max_bantuan'  => 500000000,
            'bunga_persen' => 6.0,
            'max_tenor'    => 60,
        ]);

        // ==========================================
        // UMKM
        // ==========================================
        $warungSiti = Umkm::create([
            'id'             => Str::uuid(),
            'customer_id'    => $siti->id,
            'nama_usaha'     => 'Warung Makan Siti',
            'jenis_usaha'    => 'Kuliner',
            'omset_perbulan' => 8000000,
            'alamat_usaha'   => 'Jl. Merdeka No. 10, Yogyakarta',
            'status'         => 'aktif',
        ]);

        $bengkelJoko = Umkm::create([
            'id'             => Str::uuid(),
            'customer_id'    => $joko->id,
            'nama_usaha'     => 'Bengkel Joko Motor',
            'jenis_usaha'    => 'Otomotif',
            'omset_perbulan' => 12000000,
            'alamat_usaha'   => 'Jl. Kenanga No. 5, Sleman',
            'status'         => 'aktif',
        ]);

        // ==========================================
        // TICKETINGS
        // ==========================================
        Ticketing::create([
            'id'               => Str::uuid(),
            'umkm_id'          => $warungSiti->id,
            'bantuan_id'       => $kurMikro->id,
            'surveyor_id'      => $surveyor->id,
            'admin_id'         => $admin->id,
            'nominal_diajukan' => 10000000,
            'tenor_bulan'      => 12,
            'cicilan_perbulan' => 883333.33,
            'status'           => 'cair',
            'omset_aktual'     => 7500000,
            'tgl_survey'       => '2024-02-10',
            'tgl_pencairan'    => '2024-02-15',
        ]);

        Ticketing::create([
            'id'               => Str::uuid(),
            'umkm_id'          => $bengkelJoko->id,
            'bantuan_id'       => $kurKecil->id,
            'surveyor_id'      => $surveyor->id,
            'admin_id'         => $admin->id,
            'nominal_diajukan' => 75000000,
            'tenor_bulan'      => 24,
            'cicilan_perbulan' => 3312500,
            'status'           => 'survey',
            'omset_aktual'     => null,
            'tgl_survey'       => '2024-03-05',
            'tgl_pencairan'    => '2024-03-06',
        ]);

        Ticketing::create([
            'id'               => Str::uuid(),
            'umkm_id'          => $warungSiti->id,
            'bantuan_id'       => $kurMikro->id,
            'surveyor_id'      => null,
            'admin_id'         => null,
            'nominal_diajukan' => 5000000,
            'tenor_bulan'      => 6,
            'cicilan_perbulan' => 441666.67,
            'status'           => 'pending',
            'omset_aktual'     => null,
            'tgl_survey'       => null,
            'tgl_pencairan'    => null,
        ]);
    }
}