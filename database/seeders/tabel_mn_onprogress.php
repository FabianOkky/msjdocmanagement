<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tabel_mn_onprogress extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sys_table')->where(['gmenu' => 'manual', 'dmenu' => 'mnopgs'])->delete();

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnopgs',
            'urut' => '1',
            'field' => 'id',
            'alias' => 'ID On Progress',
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
            'dmenu' => 'mnopgs',
            'urut' => '2',
            'field' => 'id_user',
            'alias' => 'ID User',
            'type' => 'enum',
            'length' => '100',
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
            'dmenu' => 'mnopgs',
            'urut' => '3',
            'field' => 'id_kategori',
            'alias' => 'Kategori',
            'type' => 'enum',
            'length' => '10',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => 'select id, nama from mst_kategori where isactive = "1"',
            'class' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnopgs',
            'urut' => '4',
            'field' => 'judul',
            'alias' => 'Judul',
            'type' => 'string',
            'length' => '255',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => '',
            'class' => ''
        ]);

        DB::table('sys_table')->insert([
            'gmenu' => 'manual',
            'dmenu' => 'mnopgs',
            'urut' => '5',
            'field' => 'tipe',
            'alias' => 'Tipe',
            'type' => 'enum',
            'length' => '1',
            'decimals' => '0',
            'default' => '',
            'validate' => 'required',
            'primary' => '0',
            'filter' => '1',
            'list' => '1',
            'show' => '1',
            'query' => '',
            'class' => ''
        ]);
    }
}