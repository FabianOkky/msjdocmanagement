<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tabel_mn_alat extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sys_table')->where(['gmenu' => 'manual', 'dmenu' => 'mnalat'])->delete();

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '1',
            'field' => 'id',
            'alias' => 'ID',
            'type' => 'hidden',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '1',
            'filter' => '1',
            'list' => '0',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '2',
            'field' => 'id_kategori',
            'alias' => 'Kategori',
            'type' => 'enum',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '3',
            'field' => 'judul',
            'alias' => 'Judul Dokumen',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '4',
            'field' => 'no_dokumen',
            'alias' => 'Nomor Dokumen',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '5',
            'field' => 'penerbit',
            'alias' => 'Penerbit',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '6',
            'field' => 'tanggal_terbit',
            'alias' => 'Tanggal Terbit',
            'type' => 'date',
            // 'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '7',
            'field' => 'tanggal_mulai',
            'alias' => 'Tanggal Mulai',
            'type' => 'date',
            // 'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '8',
            'field' => 'tanggal_riksa_terakhir',
            'alias' => 'Tanggal Riksa Terakhir',
            'type' => 'date',
            // 'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '9',
            'field' => 'tanggal_expired',
            'alias' => 'Tanggal Expired',
            'type' => 'date',
            // 'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '10',
            'field' => 'instansi_pengurus',
            'alias' => 'Instansi Pengurus',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '11',
            'field' => 'no_alat',
            'alias' => 'Nomor Alat',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '12',
            'field' => 'nama_alat',
            'alias' => 'Nama Alat',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '13',
            'field' => 'merk',
            'alias' => 'Merk',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '14',
            'field' => 'diproduksi_oleh',
            'alias' => 'Diproduksi Oleh',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '15',
            'field' => 'nomor_seri',
            'alias' => 'Nomor Seri',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '16',
            'field' => 'tahun_pembuatan',
            'alias' => 'Tahun Pembuatan',
            'type' => 'number',
            'length' => '4',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '17',
            'field' => 'lokasi_penempatan',
            'alias' => 'Lokasi Penempatan',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '18',
            'field' => 'status',
            'alias' => 'Status',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '19',
            'field' => 'reminder',
            'alias' => 'Reminder',
            'type' => 'number',
            'length' => '10',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);
        
        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnalat',
            'urut' => '20',
            'field' => 'extend',
            'alias' => 'Extend Time',
            'type' => 'number',
            'length' => '10',
            'decimals' => '0',
            'default' => '',
            'validate' => 'nullable',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => ''
        ]);

    }
}
