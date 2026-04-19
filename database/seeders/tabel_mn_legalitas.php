<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tabel_mn_legalitas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sys_table')->where(['gmenu' => 'manual', 'dmenu' => 'mnlgls'])->delete();

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnlgls',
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
            'dmenu' => 'mnlgls',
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
            'dmenu' => 'mnlgls',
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
            'dmenu' => 'mnlgls',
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
            'dmenu' => 'mnlgls',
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
            'dmenu' => 'mnlgls',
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
            'dmenu' => 'mnlgls',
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
            'dmenu' => 'mnlgls',
            'urut' => '8',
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
            'dmenu' => 'mnlgls',
            'urut' => '9',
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
            'dmenu' => 'mnlgls',
            'urut' => '10',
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
            'dmenu' => 'mnlgls',
            'urut' => '11',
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
