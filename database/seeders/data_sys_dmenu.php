<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class data_sys_dmenu extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sys_dmenu')->insert(
            [
                'dmenu' => "mnalat",
                'gmenu' => "manual",
                'urut' => "3",
                'name' => "Perijinan Alat",
                'icon' => "fa fa-file",
                'url' => "mnalat",
                'tabel' => "mn_alat",
                'where' => "",
                'layout' => "manual",
                'sub' => "",
                'show' => "1",
                'js' => "0",
                'notif' => "",
                'isactive' => "1",
                'created_at' => "2024-10-15 06:10:23",
                'updated_at' => "2024-10-15 08:51:46",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('sys_dmenu')->insert(
            [
                'dmenu' => "mnkeah",
                'gmenu' => "manual",
                'urut' => "2",
                'name' => "Sertifikasi Keahlian",
                'icon' => "fa fa-file",
                'url' => "mnkeah",
                'tabel' => "mn_keahlian",
                'where' => "",
                'layout' => "manual",
                'sub' => "",
                'show' => "1",
                'js' => "0",
                'notif' => "",
                'isactive' => "1",
                'created_at' => "2024-10-15 06:09:42",
                'updated_at' => "2024-10-15 08:51:59",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('sys_dmenu')->insert(
            [
                'dmenu' => "mnlgls",
                'gmenu' => "manual",
                'urut' => "1",
                'name' => "Doc Perijinan Umum",
                'icon' => "fa fa-file",
                'url' => "mnlgls",
                'tabel' => "mn_legalitas",
                'where' => "",
                'layout' => "manual",
                'sub' => "",
                'show' => "1",
                'js' => "0",
                'notif' => "",
                'isactive' => "1",
                'created_at' => "2024-09-03 11:31:37",
                'updated_at' => "2024-09-03 12:03:24",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('sys_dmenu')->insert(
            [
                'dmenu' => "mnopgs",
                'gmenu' => "manual",
                'urut' => "4",
                'name' => "On Progress Document",
                'icon' => "fa fa-file",
                'url' => "mnopgs",
                'tabel' => "mn_onprogress",
                'where' => "",
                'layout' => "manual",
                'sub' => "",
                'show' => "1",
                'js' => "0",
                'notif' => "",
                'isactive' => "1",
                'created_at' => "2024-10-22 16:26:11",
                'updated_at' => "2024-10-22 16:26:11",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        
        DB::table('sys_dmenu')->insert(
            [
                'dmenu' => "msktgr",
                'gmenu' => "master",
                'urut' => "1",
                'name' => "kategori",
                'icon' => "fas fa-ellipsis-v",
                'url' => "msktg",
                'tabel' => "mst_kategori",
                'where' => "",
                'layout' => "master",
                'sub' => "",
                'show' => "1",
                'js' => "0",
                'notif' => "",
                'isactive' => "1",
                'created_at' => "2024-08-27 09:04:54",
                'updated_at' => "2024-08-27 09:04:54",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
    }
}
