<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class data_sys_auth extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sys_auth')->insert(
            [
                'idroles' => "admins",
                'dmenu' => "mnalat",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:33:09",
                'updated_at' => "2024-11-12 09:33:09",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );

        DB::table('sys_auth')->insert(
            [
                'idroles' => "admins",
                'dmenu' => "mnkeah",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:33:09",
                'updated_at' => "2024-11-12 09:33:09",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );

        DB::table('sys_auth')->insert(
            [
                'idroles' => "admins",
                'dmenu' => "mnlgls",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:33:09",
                'updated_at' => "2024-11-12 09:33:09",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "admins",
                'dmenu' => "msktgr",
                'gmenu' => "master",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:33:09",
                'updated_at' => "2024-11-12 09:33:09",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "admins",
                'dmenu' => "mnopgs",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:33:09",
                'updated_at' => "2024-11-12 09:33:09",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );

        DB::table('sys_auth')->insert(
            [
                'idroles' => "feat01",
                'dmenu' => "dashbr",
                'gmenu' => "blankx",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "1",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:39:25",
                'updated_at' => "2024-11-19 01:39:25",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "hrga01",
                'dmenu' => "dashbr",
                'gmenu' => "blankx",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "1",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:31:36",
                'updated_at' => "2024-11-12 09:31:36",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "hrga02",
                'dmenu' => "dashbr",
                'gmenu' => "blankx",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "1",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:35:08",
                'updated_at' => "2024-11-19 01:35:28",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "viewer",
                'dmenu' => "dashbr",
                'gmenu' => "blankx",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "1",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:41:03",
                'updated_at' => "2024-11-19 01:41:03",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "hrga01",
                'dmenu' => "mnalat",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:33:09",
                'updated_at' => "2024-11-12 09:33:09",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "viewer",
                'dmenu' => "mnalat",
                'gmenu' => "manual",
                'add' => "0",
                'edit' => "0",
                'delete' => "0",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:41:43",
                'updated_at' => "2024-11-19 01:41:43",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "hrga02",
                'dmenu' => "mnkeah",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "0",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:37:02",
                'updated_at' => "2024-11-19 01:37:02",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "viewer",
                'dmenu' => "mnkeah",
                'gmenu' => "manual",
                'add' => "0",
                'edit' => "0",
                'delete' => "0",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:42:13",
                'updated_at' => "2024-11-19 01:42:13",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "feat01",
                'dmenu' => "mnlgls",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:40:04",
                'updated_at' => "2024-11-19 01:40:04",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "hrga01",
                'dmenu' => "mnlgls",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:32:42",
                'updated_at' => "2024-11-12 09:32:42",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "viewer",
                'dmenu' => "mnlgls",
                'gmenu' => "manual",
                'add' => "0",
                'edit' => "0",
                'delete' => "0",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:42:33",
                'updated_at' => "2024-11-19 01:42:33",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "feat01",
                'dmenu' => "mnopgs",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:40:39",
                'updated_at' => "2024-11-19 01:40:39",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "hrga01",
                'dmenu' => "mnopgs",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:33:36",
                'updated_at' => "2024-11-12 09:33:36",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "hrga02",
                'dmenu' => "mnopgs",
                'gmenu' => "manual",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:38:12",
                'updated_at' => "2024-11-19 01:38:12",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "feat01",
                'dmenu' => "msktgr",
                'gmenu' => "master",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:40:19",
                'updated_at' => "2024-11-19 01:40:19",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "hrga01",
                'dmenu' => "msktgr",
                'gmenu' => "master",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-12 09:32:10",
                'updated_at' => "2024-11-12 09:32:10",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
        DB::table('sys_auth')->insert(
            [
                'idroles' => "hrga02",
                'dmenu' => "msktgr",
                'gmenu' => "master",
                'add' => "1",
                'edit' => "1",
                'delete' => "1",
                'approval' => "0",
                'value' => "1",
                'print' => "1",
                'excel' => "1",
                'pdf' => "1",
                'rules' => "0",
                'isactive' => "1",
                'created_at' => "2024-11-19 01:38:51",
                'updated_at' => "2024-11-19 01:38:51",
                'user_create' => "msjit",
                'user_update' => "",
            ]
        );
    }
}
