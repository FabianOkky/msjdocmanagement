<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class data_mn_legalitas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mn_legalitas')->insert(
            [
                'id' => "1",
                'id_kategori' => "15",
                'judul' => "AKTA PENDIRIAN",
                'no_dokumen' => "102",
                'penerbit' => "NOTARIS WAHYUDI SUYANTO SH",
                'tanggal_terbit' => "1997-07-03",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 13:41:48",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "2",
                'id_kategori' => "15",
                'judul' => "SK KEHAKIMAN - AKTE PENDIRIAN",
                'no_dokumen' => "C2-8548 HT.01.01.Th.97",
                'penerbit' => "MENTERI KEHAKIMAN",
                'tanggal_terbit' => "1997-12-06",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "3",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "4",
                'penerbit' => "NOTARIS WAHYUDI SUYANTO SH",
                'tanggal_terbit' => "1997-01-07",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "4",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "24",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "1998-12-23",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "5",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "25",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "1997-12-10",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "6",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "63",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2001-12-28",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "7",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN PENAMBAHAN MODAL",
                'no_dokumen' => "41",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2002-01-21",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "8",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "23",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2003-11-14",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "9",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "47",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2005-11-28",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "10",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "19",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2007-07-07",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 15:23:47",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "11",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "10",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2008-04-08",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "12",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN MODAL DI SETOR",
                'no_dokumen' => "7",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2009-05-02",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "13",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN STATUS PMDN MENJADI PMA",
                'no_dokumen' => "29",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2010-09-24",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "14",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "11",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2010-08-10",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "15",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN MODAL DI SETOR",
                'no_dokumen' => "58",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2012-12-17",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "16",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN",
                'no_dokumen' => "6",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2015-06-10",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "17",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN KEPEMILIKAN SAHAM",
                'no_dokumen' => "88",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2016-08-12",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        
        DB::table('mn_legalitas')->insert(
            [
                'id' => "18",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN MODAL DI SETOR",
                'no_dokumen' => "17",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2018-06-12",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );

        DB::table('mn_legalitas')->insert(
            [
                'id' => "19",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN ANGGARAN DASAR",
                'no_dokumen' => "9",
                'penerbit' => "NOTARIS SRIWATI SH",
                'tanggal_terbit' => "2021-03-12",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "20",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN ANGGARAN DASAR",
                'no_dokumen' => "81",
                'penerbit' => "NOTARIS MARIA TJANDRA SH",
                'tanggal_terbit' => "2023-06-20",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "21",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN -  IPO",
                'no_dokumen' => "188",
                'penerbit' => "NOTARIS CHRISTINA DWI UTAMI",
                'tanggal_terbit' => "2023-09-18",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "22",
                'id_kategori' => "15",
                'judul' => "AKTA PERUBAHAN - PT. MSJ TBK",
                'no_dokumen' => "210",
                'penerbit' => "NOTARIS CHRISTINA DWI UTAMI",
                'tanggal_terbit' => "2023-09-21",
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "23",
                'id_kategori' => "16",
                'judul' => "SERTIFIKAT TKDN  -PET  GREY, WHITE  HS 5603.11",
                'no_dokumen' => "7433/SJ-IND.8/E-TKDN/9/2024",
                'penerbit' => "KEMENTERIAN PERINDUSTRIAN",
                'tanggal_terbit' => "2024-02-09",
                'tanggal_mulai' => "2024-02-09",
                'tanggal_expired' => "2027-02-09",
                'status' => "NOT DONE",
                'reminder' => "30",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "24",
                'id_kategori' => "16",
                'judul' => "SERTIFIKAT TKDN  -PET  GREY, WHITE  HS 5603.12",
                'no_dokumen' => "7436/SJ-IND.8/E-TKDN/9/2024",
                'penerbit' => "KEMENTERIAN PERINDUSTRIAN",
                'tanggal_terbit' => "2024-02-09",
                'tanggal_mulai' => "2024-02-09",
                'tanggal_expired' => "2027-02-09",
                'status' => "NOT DONE",
                'reminder' => "30",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "25",
                'id_kategori' => "16",
                'judul' => "SERTIFIKAT TKDN  -PET  GREY, WHITE  HS 5603.13",
                'no_dokumen' => "7439/SJ-IND.8/E-TKDN/9/2024",
                'penerbit' => "KEMENTERIAN PERINDUSTRIAN",
                'tanggal_terbit' => "2024-02-09",
                'tanggal_mulai' => "2024-02-09",
                'tanggal_expired' => "2027-02-09",
                'status' => "NOT DONE",
                'reminder' => "30",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "26",
                'id_kategori' => "16",
                'judul' => "SERTIFIKAT TKDN  -PET GREY  HS 5603.14",
                'no_dokumen' => "7440/SJ-IND.8/E-TKDN/9/2024",
                'penerbit' => "KEMENTERIAN PERINDUSTRIAN",
                'tanggal_terbit' => "2024-02-09",
                'tanggal_mulai' => "2024-02-09",
                'tanggal_expired' => "2027-02-09",
                'status' => "NOT DONE",
                'reminder' => "30",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "27",
                'id_kategori' => "16",
                'judul' => "SERTIFIKAT TKDN  -PP GREEN, BLUE HS 5603.11",
                'no_dokumen' => "7441/SJ-IND.8/E-TKDN/9/2024",
                'penerbit' => "KEMENTERIAN PERINDUSTRIAN",
                'tanggal_terbit' => "2024-02-09",
                'tanggal_mulai' => "2024-02-09",
                'tanggal_expired' => "2027-02-09",
                'status' => "NOT DONE",
                'reminder' => "30",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "28",
                'id_kategori' => "1",
                'judul' => "NOMOR INDUK BERUSAHA (NIB) BERBASIS RESIKO (PERTAMA)",
                'no_dokumen' => "8120005712137",
                'penerbit' => "OSS",
                'tanggal_terbit' => "2018-07-23",
                'tanggal_mulai' => "2018-07-23",
                'tanggal_expired' => "2023-10-18",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "29",
                'id_kategori' => "1",
                'judul' => "NOMOR INDUK BERUSAHA (NIB) BERBASIS RESIKO (REVISI 7)",
                'no_dokumen' => "8120005712137",
                'penerbit' => "OSS",
                'tanggal_terbit' => "2023-10-19",
                'tanggal_mulai' => "2023-10-19",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "30",
                'id_kategori' => "1",
                'judul' => "IZIN USAHA (IZIN USAHA INDUSTRI)",
                'no_dokumen' => "541/1/IU/I/PMA/INDUSTRI/2010",
                'penerbit' => "KEPALA BKPM",
                'tanggal_terbit' => "2010-11-01",
                'tanggal_mulai' => "2010-11-01",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "31",
                'id_kategori' => "1",
                'judul' => "IZIN PRINSIP PMDN",
                'no_dokumen' => "131/1/IP/PMDN/2017",
                'penerbit' => "BKPM",
                'tanggal_terbit' => "2017-03-07",
                'tanggal_mulai' => "2017-03-07",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "32",
                'id_kategori' => "1",
                'judul' => "IZIN USAHA (IZIN USAHA INDUSTRI)",
                'no_dokumen' => "LAMPIRAN USAHA TELAH MEMENUHI KOMITMEN DAN BERLAKU EFEKTIF: 201912-2914-4034-6922-565",
                'penerbit' => "OSS",
                'tanggal_terbit' => "2017-03-07",
                'tanggal_mulai' => "2017-03-07",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "33",
                'id_kategori' => "1",
                'judul' => "IZIN USAHA (IZIN USAHA INDUSTRI)",
                'no_dokumen' => "LAMPIRAN IZIN USAHA YANG BELUM MEMENUHI KOMITMEN/ TIDAK EFEKTIF : 202009-0323-0008-5486-485; 202006-1111-5648-8459-027",
                'penerbit' => "OSS",
                'tanggal_terbit' => "2019-12-03",
                'tanggal_mulai' => "2019-12-03",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "34",
                'id_kategori' => "1",
                'judul' => "SURAT KETERANGAN DOMISILI",
                'no_dokumen' => "DOMISILI DARI DESA JABARAN NO 000/128/438.7.11.06/2023",
                'penerbit' => "PEMDES JABARAN",
                'tanggal_terbit' => "2023-11-06",
                'tanggal_mulai' => "2023-11-06",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => "4",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "35",
                'id_kategori' => "1",
                'judul' => "NPWP PT. MSJ TBK",
                'no_dokumen' => "1.743.740.1-603",
                'penerbit' => "KPP MADYA SIDOARJO",
                'tanggal_terbit' => "1997-03-15",
                'tanggal_mulai' => "1997-03-15",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "36",
                'id_kategori' => "1",
                'judul' => "SURAT KETERANGAN TERDAFTAR (SKT)",
                'no_dokumen' => "S-68KT/WPJ.24/KP.0803/2017 KPP MADYA SIDOARJO (TERDAFTAR 15 MARET 1997)",
                'penerbit' => "KPP MADYA SIDOARJO",
                'tanggal_terbit' => "1997-03-15",
                'tanggal_mulai' => "1997-03-15",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "37",
                'id_kategori' => "1",
                'judul' => "PENGUSAHA KENA PAJAK (PKP)",
                'no_dokumen' => "S-62PKP/WPJ.24/KP.0803/2017 KPP MADYA SIDOARJO",
                'penerbit' => "KPP MADYA SIDOARJO",
                'tanggal_terbit' => "1997-03-15",
                'tanggal_mulai' => "1997-03-15",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "38",
                'id_kategori' => "1",
                'judul' => "TANDA DAFTAR PERUSAHAAN (TDP)",
                'no_dokumen' => "NO.. 13.17.1.13.01004",
                'penerbit' => "DINAS P2T SIDOARJO",
                'tanggal_terbit' => "2017-08-10",
                'tanggal_mulai' => "2017-08-10",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "39",
                'id_kategori' => "1",
                'judul' => "TANDA DAFTAR GUDANG (TDG) ECOPARK",
                'no_dokumen' => "",
                'penerbit' => "",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "40",
                'id_kategori' => "1",
                'judul' => "SLO INSTALASI LISTRIK MSJ",
                'no_dokumen' => "LO2.P.15.428.3515.JQ22.19",
                'penerbit' => "PT. LINTAS PRIMA ENERGI",
                'tanggal_terbit' => "2019-10-11",
                'tanggal_mulai' => "2019-10-11",
                'tanggal_expired' => "2019-10-11",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "41",
                'id_kategori' => "1",
                'judul' => "IZIN OPERASI PEMBANGKITAN TENAGA LISTRIK (SOLAR PANEL) MSJ",
                'no_dokumen' => "13/15.02.6/01/III/2023",
                'penerbit' => "DPMPTSP PEMPROV JATIM",
                'tanggal_terbit' => "2023-03-08",
                'tanggal_mulai' => "2023-03-08",
                'tanggal_expired' => "2028-03-07",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "42",
                'id_kategori' => "1",
                'judul' => "SLO PLTS ATAP MSJ",
                'no_dokumen' => "34X.0.8.38.318.3515.23",
                'penerbit' => "PT. IZZA ELEKTRIKA INSPEKSI SOLUSINDO",
                'tanggal_terbit' => "2023-04-03",
                'tanggal_mulai' => "2023-04-03",
                'tanggal_expired' => "2028-04-03",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "43",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 23 LUAS 21.244 M2 GEDUNG A DAN B",
                'no_dokumen' => "23",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "1998-04-29",
                'tanggal_mulai' => "1998-04-29",
                'tanggal_expired' => "2027-09-24",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "44",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 26 LUAS 27.781 M2 GEDUNG C",
                'no_dokumen' => "26",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "1998-04-29",
                'tanggal_mulai' => "1998-04-29",
                'tanggal_expired' => "2027-09-24",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "45",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 45 LUAS 27.781 M2 GEDUNG C",
                'no_dokumen' => "45",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2009-12-09",
                'tanggal_mulai' => "2009-12-09",
                'tanggal_expired' => "2039-09-24",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "46",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 46 LUAS 2.145 M2 SISI UTARA",
                'no_dokumen' => "46",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2009-12-09",
                'tanggal_mulai' => "2009-12-09",
                'tanggal_expired' => "2039-09-24",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "47",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 88 LUAS 2.135 M2 SISI UTARA",
                'no_dokumen' => "88",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2020-10-23",
                'tanggal_mulai' => "2020-10-23",
                'tanggal_expired' => "2050-09-24",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "48",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 89 LUAS 2.145 M2 SISI UTARA",
                'no_dokumen' => "89",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2020-10-23",
                'tanggal_mulai' => "2020-10-23",
                'tanggal_expired' => "2050-09-24",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "49",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 91 LUAS 2.145 M2 SISI UTARA",
                'no_dokumen' => "91",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2020-10-23",
                'tanggal_mulai' => "2020-10-23",
                'tanggal_expired' => "2050-09-24",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "50",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 92 LUAS 2.145 M2 SISI UTARA",
                'no_dokumen' => "92",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2020-10-23",
                'tanggal_mulai' => "2020-10-23",
                'tanggal_expired' => "2050-09-24",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "51",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 90 LUAS 2.145 M2 SISI UTARA",
                'no_dokumen' => "90",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2020-10-23",
                'tanggal_mulai' => "2020-10-23",
                'tanggal_expired' => "2050-09-24",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "52",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 33 LUAS 2.145 M2 SISI UTARA",
                'no_dokumen' => "33",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2020-10-23",
                'tanggal_mulai' => "2020-10-23",
                'tanggal_expired' => "2034-10-04",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "53",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 99 LUAS 629 M2",
                'no_dokumen' => "99",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "54",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 100 LUAS 1.094 M2",
                'no_dokumen' => "100",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "55",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 101 LUAS 2.146 M2",
                'no_dokumen' => "101",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "56",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 102 LUAS 1.095 M2",
                'no_dokumen' => "102",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "57",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 103 LUAS 1.034 M2",
                'no_dokumen' => "103",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "58",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 104 LUAS 1.099 M2",
                'no_dokumen' => "104",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "59",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 105 LUAS 1.917 M2",
                'no_dokumen' => "105",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "60",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 106 LUAS 2.194 M2",
                'no_dokumen' => "106",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "61",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 107 LUAS 323 M2",
                'no_dokumen' => "107",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "62",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 108 LUAS 1.096 M2",
                'no_dokumen' => "108",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "63",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 109 LUAS 1.138 M2",
                'no_dokumen' => "109",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "64",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 110 LUAS 1.079 M2",
                'no_dokumen' => "110",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "65",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 111 LUAS 1.036 M2",
                'no_dokumen' => "111",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "66",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 112 LUAS 2.183 M2",
                'no_dokumen' => "112",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "67",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 113 LUAS 1.097 M2",
                'no_dokumen' => "113",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "68",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 114 LUAS 1.095 M2",
                'no_dokumen' => "114",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "69",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 115 LUAS 1.033 M2",
                'no_dokumen' => "115",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "70",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 116 LUAS 1.094 M2",
                'no_dokumen' => "116",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "71",
                'id_kategori' => "2",
                'judul' => "SERTIFIKAT HGB NO. 117 LUAS 1.035 M2",
                'no_dokumen' => "117",
                'penerbit' => "BADAN PERTANAHAN NASIONAL",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2054-02-28",
                'status' => "NOT DONE",
                'reminder' => "108",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "72",
                'id_kategori' => "3",
                'judul' => "IJIN GANGGUAN HO/ SITU",
                'no_dokumen' => "HO LAMA : 03/06/2015",
                'penerbit' => "",
                'tanggal_terbit' => "2018-05-16",
                'tanggal_mulai' => "2018-05-16",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "73",
                'id_kategori' => "3",
                'judul' => "REKOMENDASI BATAS SEMPADAN SALURAN",
                'no_dokumen' => "610/762/404.5.3/2017",
                'penerbit' => "DINAS PUPR PEMKAB SIDOARJO",
                'tanggal_terbit' => "2017-04-05",
                'tanggal_mulai' => "2017-04-05",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "74",
                'id_kategori' => "3",
                'judul' => "REKOMENDASI BATAS SEMPADAN SALURAN SELATAN",
                'no_dokumen' => "610/0182/438.5.3/2021",
                'penerbit' => "DINAS PERKIMCKTR PEMKAB SIDOARJO",
                'tanggal_terbit' => "2021-03-19",
                'tanggal_mulai' => "2021-03-19",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "75",
                'id_kategori' => "3",
                'judul' => "INFORMASI DATA PEIL BANJIR GEDUNG A-B-C",
                'no_dokumen' => "610/765/404.5.3/2017",
                'penerbit' => "DINAS PUPR PEMKAB SIDOARJO",
                'tanggal_terbit' => "2017-04-05",
                'tanggal_mulai' => "2017-04-05",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "76",
                'id_kategori' => "3",
                'judul' => "INFORMASI DATA PEIL BANJIR GEDUNG E DAN SELATAN",
                'no_dokumen' => "610/0181/438.5.3/2021",
                'penerbit' => "DINAS PERKIMCKTR PEMKAB SIDOARJO",
                'tanggal_terbit' => "2021-03-19",
                'tanggal_mulai' => "2021-03-19",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "77",
                'id_kategori' => "3",
                'judul' => "REKOMENTASI TEKNIS SISTEM DRAINASE (53.000)",
                'no_dokumen' => "188/1683/404.5.32017",
                'penerbit' => "DINAS PUPR PEMKAB SIDOARJO",
                'tanggal_terbit' => "2017-08-25",
                'tanggal_mulai' => "2017-08-25",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "78",
                'id_kategori' => "3",
                'judul' => "REKOMENTASI TEKNIS SISTEM DRAINASE (LAHAN SELATAN DAN UTARA)",
                'no_dokumen' => "188/1032/438.5.4/2021",
                'penerbit' => "DINAS PERKIMCKTR PEMKAB SIDOARJO",
                'tanggal_terbit' => "2021-06-28",
                'tanggal_mulai' => "2021-06-28",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "79",
                'id_kategori' => "3",
                'judul' => "IJIN PEMAKAIAN KEKAYAAN DAERAH",
                'no_dokumen' => "610/766/404.5.3/2017",
                'penerbit' => "DINAS PUPR PEMKAB SIDOARJO",
                'tanggal_terbit' => "2019-12-03",
                'tanggal_mulai' => "2019-12-03",
                'tanggal_expired' => "2020-05-03",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "80",
                'id_kategori' => "3",
                'judul' => "IJIN PEMAKAIAN KEKAYAAN DAERAH",
                'no_dokumen' => "610/0351/438.5.3/2020",
                'penerbit' => "DINAS PU BINAMARGA DAN SUMBER DAYA AIR",
                'tanggal_terbit' => "2020-03-12",
                'tanggal_mulai' => "2020-03-12",
                'tanggal_expired' => "2023-05-03",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "81",
                'id_kategori' => "3",
                'judul' => "IJIN PEMAKAIAN KEKAYAAN DAERAH",
                'no_dokumen' => "593/14554/438.5.3/2022",
                'penerbit' => "PEMKAB SIDOARJO",
                'tanggal_terbit' => "2022-10-26",
                'tanggal_mulai' => "2022-10-26",
                'tanggal_expired' => "2023-10-26",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "82",
                'id_kategori' => "3",
                'judul' => "IJIN PEMAKAIAN KEKAYAAN DAERAH",
                'no_dokumen' => "593/14549/438.5.3/2023",
                'penerbit' => "PEMKAB SIDOARJO",
                'tanggal_terbit' => "2023-12-11",
                'tanggal_mulai' => "2023-12-11",
                'tanggal_expired' => "2024-10-26",
                'status' => "NOT DONE",
                'reminder' => "20",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "83",
                'id_kategori' => "3",
                'judul' => "IZIN LOKASI 50.000 M2",
                'no_dokumen' => "460.135.10-04.FD.1.1-1998",
                'penerbit' => "BPN SIDOARJO",
                'tanggal_terbit' => "1998-01-20",
                'tanggal_mulai' => "1998-01-20",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "84",
                'id_kategori' => "3",
                'judul' => "PERSETUJUAN PEMANFAATAN RUANG PEMBANGUNAN PERLUASAN PABRIK",
                'no_dokumen' => "591/5504/404.6.2/2011",
                'penerbit' => "BUPATI SIDOARJO",
                'tanggal_terbit' => "2011-12-30",
                'tanggal_mulai' => "2011-12-30",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "85",
                'id_kategori' => "3",
                'judul' => "PERTIMBANGAN TEKNIS BPN (L 10.715 – 1.275 = 9.440)",
                'no_dokumen' => "176/9/-35.15/X/2020",
                'penerbit' => "BPN PEMPROV. JATIM",
                'tanggal_terbit' => "2020-10-07",
                'tanggal_mulai' => "2020-10-07",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "86",
                'id_kategori' => "3",
                'judul' => "PERSETUJUAN IZIN LOKASI LAHAN 42.620 M2",
                'no_dokumen' => "503-L/453/438.5.16/2020",
                'penerbit' => "DPMPTSP PEMKAB SIDOARJO",
                'tanggal_terbit' => "2020-11-25",
                'tanggal_mulai' => "2020-11-25",
                'tanggal_expired' => "2023-11-25",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "87",
                'id_kategori' => "3",
                'judul' => "PERSETUJUAN IZIN LOKASI LAHAN 9.440 M2",
                'no_dokumen' => "503-L/513/438.5.16/2020",
                'penerbit' => "DPMPTSP PEMKAB SIDOARJO",
                'tanggal_terbit' => "2020-12-22",
                'tanggal_mulai' => "2020-12-22",
                'tanggal_expired' => "2023-11-25",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "88",
                'id_kategori' => "3",
                'judul' => "PERSETUJUAN PERUBAHAN RENCANA TAPAK (SITE PLAN) PEMBANGUNAN INDUSTRI TEKSTIL NON WOVEN",
                'no_dokumen' => "188/642/404.1.1.3/2017",
                'penerbit' => "BUPATI SIDOARJO",
                'tanggal_terbit' => "2017-11-14",
                'tanggal_mulai' => "2017-11-14",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "89",
                'id_kategori' => "3",
                'judul' => "INFORMASI TATA RUANG",
                'no_dokumen' => "650/644/438.5.4/2021",
                'penerbit' => "DINAS PERKIMCKTR PEMKAB SIDOARJO",
                'tanggal_terbit' => "2021-11-09",
                'tanggal_mulai' => "2021-11-09",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "90",
                'id_kategori' => "3",
                'judul' => "IMB LOS KERJA, KANTOR (GD A)",
                'no_dokumen' => "92 TAHUN 1998",
                'penerbit' => "DINAS PU CIPTA KARYA KAB SIDOARJO",
                'tanggal_terbit' => "1998-07-17",
                'tanggal_mulai' => "1998-07-17",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "91",
                'id_kategori' => "3",
                'judul' => "IMB GEDUNG C",
                'no_dokumen' => "961 TAHUN 2005",
                'penerbit' => "DINAS PERIJINAN DAN PENANAMAN MODAL KAB SIDOARJO",
                'tanggal_terbit' => "2015-09-21",
                'tanggal_mulai' => "2015-09-21",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "92",
                'id_kategori' => "3",
                'judul' => "IMB GEDUNG B",
                'no_dokumen' => "742 TAHUN 2009",
                'penerbit' => "BADAN PELAYANAN PERIJINAN TERPADU PEMKAB SIDOARJO",
                'tanggal_terbit' => "2009-10-10",
                'tanggal_mulai' => "2009-10-10",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "93",
                'id_kategori' => "3",
                'judul' => "IMB LOS KERJA (WORKSHOP CENTRAL)",
                'no_dokumen' => "421 TAHUN 2019",
                'penerbit' => "DPMPTSP PEMKAB SIDOARJO",
                'tanggal_terbit' => "2019-07-22",
                'tanggal_mulai' => "2019-07-23",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "94",
                'id_kategori' => "3",
                'judul' => "IMB GD AVALAN",
                'no_dokumen' => "422 TAHUN 2019",
                'penerbit' => "DPMPTSP PEMKAB SIDOARJO",
                'tanggal_terbit' => "2019-07-23",
                'tanggal_mulai' => "2019-07-24",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "95",
                'id_kategori' => "3",
                'judul' => "IMB TPS LB3",
                'no_dokumen' => "423 TAHUN 2019",
                'penerbit' => "DPMPTSP PEMKAB SIDOARJO",
                'tanggal_terbit' => "2019-07-24",
                'tanggal_mulai' => "2019-07-25",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "96",
                'id_kategori' => "3",
                'judul' => "IMB PARKIR LT 3",
                'no_dokumen' => "424 TAHUN 2019",
                'penerbit' => "DPMPTSP PEMKAB SIDOARJO",
                'tanggal_terbit' => "2019-07-25",
                'tanggal_mulai' => "2019-07-26",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "97",
                'id_kategori' => "3",
                'judul' => "PBG GD E",
                'no_dokumen' => "SK-PBG-351512-28122023-00",
                'penerbit' => "DPMPTSP PEMKAB SIDOARJO",
                'tanggal_terbit' => "2023-12-28",
                'tanggal_mulai' => "2023-12-28",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "98",
                'id_kategori' => "3",
                'judul' => "SKRK",
                'no_dokumen' => "",
                'penerbit' => "",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "99",
                'id_kategori' => "3",
                'judul' => "PBG GD F",
                'no_dokumen' => "",
                'penerbit' => "",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "100",
                'id_kategori' => "3",
                'judul' => "SLF GD F",
                'no_dokumen' => "",
                'penerbit' => "",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "101",
                'id_kategori' => "3",
                'judul' => "SLF MSJ",
                'no_dokumen' => "",
                'penerbit' => "",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "102",
                'id_kategori' => "3",
                'judul' => "SLF ECOPARK",
                'no_dokumen' => "",
                'penerbit' => "",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "103",
                'id_kategori' => "4",
                'judul' => "SURAT IJIN PENGAMBILAN AIR BAWAH TANAH (SIPA PENGUSAHAAN) PERPANJANGAN SUMUR BOR KE-I (LORONG A)",
                'no_dokumen' => "P2T/436/15.09/02/X/2018",
                'penerbit' => "P2T PEMPROV JATIM",
                'tanggal_terbit' => "2018-10-18",
                'tanggal_mulai' => "2018-10-18",
                'tanggal_expired' => "2021-10-18",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "104",
                'id_kategori' => "4",
                'judul' => "IZIN PENGGUNAAN SUMBER DAYA AIR SUMUR BOR LAMA (LORONG C)",
                'no_dokumen' => "15.09/573/01/IX/2020",
                'penerbit' => "DPMPTSP PEMPROV JATIM",
                'tanggal_terbit' => "2020-09-30",
                'tanggal_mulai' => "2020-09-30",
                'tanggal_expired' => "2023-09-30",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "105",
                'id_kategori' => "4",
                'judul' => "SURAT IJIN PENGAMBILAN AIR BAWAH TANAH (SIPA) (LORONG A)",
                'no_dokumen' => "NO. 119/15.01.6/02/III/2022",
                'penerbit' => "DPMPTSP PEMPROV JATIM",
                'tanggal_terbit' => "2022-03-11",
                'tanggal_mulai' => "2022-03-11",
                'tanggal_expired' => "2025-11-03",
                'status' => "NOT DONE",
                'reminder' => "35",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "106",
                'id_kategori' => "4",
                'judul' => "IZIN PENGUSAHAAN AIR TANAH (LORONG C)",
                'no_dokumen' => "PB-UMKU: 812000571213700010008",
                'penerbit' => "OSS",
                'tanggal_terbit' => "2024-09-09",
                'tanggal_mulai' => "2024-09-09",
                'tanggal_expired' => "2027-09-08",
                'status' => "NOT DONE",
                'reminder' => "35",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "107",
                'id_kategori' => "4",
                'judul' => "SK PENETAPAN POTENSI BAHAYA PERUSAHAAN",
                'no_dokumen' => "566/015/POT-BHY/108.5-SDA/VII/2023",
                'penerbit' => "DISNAKERTRANS PEMPROV JATIM",
                'tanggal_terbit' => "2023-07-31",
                'tanggal_mulai' => "2023-07-31",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "108",
                'id_kategori' => "4",
                'judul' => "REKOM UKL UPL 2012",
                'no_dokumen' => "660/1380/404.6.3/2012",
                'penerbit' => "DINAS LINGKUNGAN HIDUP DAN KEBERSIHAN KAB. SIDOARJO",
                'tanggal_terbit' => "2012-08-01",
                'tanggal_mulai' => "2012-08-01",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "109",
                'id_kategori' => "4",
                'judul' => "REKOM UKL UPL 2017",
                'no_dokumen' => "660/3426/404.5.10/2017",
                'penerbit' => "DINAS LINGKUNGAN HIDUP DAN KEBERSIHAN KAB. SIDOARJO",
                'tanggal_terbit' => "2017-12-11",
                'tanggal_mulai' => "2017-12-11",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "110",
                'id_kategori' => "4",
                'judul' => "REKOM REVISI UKL UPL 2020",
                'no_dokumen' => "660/0968/438.5.11/2020",
                'penerbit' => "DINAS LINGKUNGAN HIDUP DAN KEBERSIHAN KAB. SIDOARJO",
                'tanggal_terbit' => "2020-07-04",
                'tanggal_mulai' => "2020-07-04",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "111",
                'id_kategori' => "4",
                'judul' => "AMDAL – BA RAPAT",
                'no_dokumen' => "BA RAPAT KA 600.4/419/111.2/2023",
                'penerbit' => "DLHK PEMPROV JATIM",
                'tanggal_terbit' => "2023-08-08",
                'tanggal_mulai' => "2023-08-08",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "112",
                'id_kategori' => "4",
                'judul' => "REKOMENDASI KELAYAKAN LINGKUNGAN HIDUP DOK ANDAL, RKL-RPL PT MSJ TBK DI KEC. BALONGBENDO KAB. SIDOARJO",
                'no_dokumen' => "600.4/258/111.2/2024",
                'penerbit' => "DLHK PEMPROV JATIM",
                'tanggal_terbit' => "2024-05-28",
                'tanggal_mulai' => "2024-05-28",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "113",
                'id_kategori' => "4",
                'judul' => "PERSETUJUAN LINGKUNGAN (SKKLH)",
                'no_dokumen' => "8/02.01.01/01/VII/2024",
                'penerbit' => "DPMPTSP PEMPROV JATIM",
                'tanggal_terbit' => "2024-07-08",
                'tanggal_mulai' => "2024-07-08",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "114",
                'id_kategori' => "4",
                'judul' => "IJIN LINGKUNGAN",
                'no_dokumen' => "660/281/IL/404.5.15/2017",
                'penerbit' => "DINAS PENANANMAN MODAL DAN PELAYANAN TERPADU SATU PINTU",
                'tanggal_terbit' => "2017-12-29",
                'tanggal_mulai' => "2017-12-29",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "115",
                'id_kategori' => "4",
                'judul' => "REKOMENDASI PERSETUJUAN TEKNIS PEMANFAATAN AIR LIMBAH UNTUK APLIKASI KE TANAH",
                'no_dokumen' => "660/5283/111.4/2023",
                'penerbit' => "DLH PEMPROV JATIM",
                'tanggal_terbit' => "2023-04-11",
                'tanggal_mulai' => "2023-04-11",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "116",
                'id_kategori' => "4",
                'judul' => "PERTEK PEMANFAATAN AIR LIMBAH UNTUK APLIKASI KE TANAH",
                'no_dokumen' => "18/02.07.04.IV/2023",
                'penerbit' => "DPMPTSP PEMPROV JATIM",
                'tanggal_terbit' => "2023-04-14",
                'tanggal_mulai' => "2023-04-14",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "117",
                'id_kategori' => "4",
                'judul' => "PERTEK EMISI",
                'no_dokumen' => "TIDAK DIPERLUKAN",
                'penerbit' => "",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "118",
                'id_kategori' => "4",
                'judul' => "IZIN TEMPAT PENYIMPANAN SEMENTARA LIMBAH B3",
                'no_dokumen' => "660/30/438.5.16/2020",
                'penerbit' => "DPMPTSP SIDOARJO",
                'tanggal_terbit' => "2020-05-28",
                'tanggal_mulai' => "2020-05-28",
                'tanggal_expired' => "2025-05-28",
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "119",
                'id_kategori' => "4",
                'judul' => "ARAHAN RINCIAN TEKNIS LB3",
                'no_dokumen' => "660/19136/111.3/2021",
                'penerbit' => "DLH PEMPROV JATIM",
                'tanggal_terbit' => "2021-12-31",
                'tanggal_mulai' => "2021-12-31",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "120",
                'id_kategori' => "4",
                'judul' => "ANDALALIN",
                'no_dokumen' => "188/479/438/1.1.3/2021",
                'penerbit' => "BUPATI SIDOARJO",
                'tanggal_terbit' => "2021-07-09",
                'tanggal_mulai' => "2021-07-09",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "121",
                'id_kategori' => "5",
                'judul' => "WAJIB LAPOR KETENAGAKERJAAN",
                'no_dokumen' => "DIUNGGAH VIA WEBSITE DISNAKER PROPINSI",
                'penerbit' => "ONLINE UPDATE TIAP BULAN MELALUI APLIKASI SIPP ONLINE",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "122",
                'id_kategori' => "5",
                'judul' => "PERJANJIAN KERJA BERSAMA",
                'no_dokumen' => "188/000/438.5.7/IX/2022 TGL 1 SEPTEMBER 2022",
                'penerbit' => "",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => "2024-08-31",
                'status' => "NOT DONE",
                'reminder' => "24",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "123",
                'id_kategori' => "5",
                'judul' => "IJIN PENGESAHAN SPTP",
                'no_dokumen' => "169/SP PT MSJ/SDA/IX/2001",
                'penerbit' => "",
                'tanggal_terbit' => "2001-09-12",
                'tanggal_mulai' => "2001-09-12",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "124",
                'id_kategori' => "5",
                'judul' => "KEPESERTAAN BPJS KESEHATAN",
                'no_dokumen' => "",
                'penerbit' => "ONLINE UPDATE TIAP BULAN MELALUI APLIKASI NEW EDABU",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "125",
                'id_kategori' => "5",
                'judul' => "SERTIFIKAT KEPESERTAAN BP JAMSOSTEK",
                'no_dokumen' => "NN110551",
                'penerbit' => "",
                'tanggal_terbit' => null,
                'tanggal_mulai' => null,
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "126",
                'id_kategori' => "5",
                'judul' => "P2K3",
                'no_dokumen' => "566/726/P2K3/108.5-SDA/VI/2021",
                'penerbit' => "DINSOSNAKER SIDOARJO",
                'tanggal_terbit' => "2021-06-30",
                'tanggal_mulai' => "2021-06-30",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => null,
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "127",
                'id_kategori' => "5",
                'judul' => "NOMOR PENCATATATAN LKS BIPARTIT",
                'no_dokumen' => "560/2973/438.5.7/2023",
                'penerbit' => "DISNAKER SIDOARJO",
                'tanggal_terbit' => "2023-09-12",
                'tanggal_mulai' => "2023-09-12",
                'tanggal_expired' => "2026-09-01",
                'status' => "NOT DONE",
                'reminder' => "24",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "128",
                'id_kategori' => "5",
                'judul' => "PENGESAHAN PENYELENGGARAAN PELAYANAN KESEHATAN KERJA DI PERUSAHAAN",
                'no_dokumen' => "566/36/KPTS/108.5/2021",
                'penerbit' => "DISNAKERTRANS PEMPROV JATIM",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-11-29",
                'status' => "NOT DONE",
                'reminder' => "24",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "129",
                'id_kategori' => "5",
                'judul' => "SK PENUNJUKAN DOKTER PEMERIKSA KESEHATAN TK",
                'no_dokumen' => "5/5326/AS.02.02/VIII/2021",
                'penerbit' => "DIRJEN BINWASNAKER KEMENAKER",
                'tanggal_terbit' => "2021-08-31",
                'tanggal_mulai' => "2021-08-31",
                'tanggal_expired' => "2024-08-31",
                'status' => "NOT DONE",
                'reminder' => "16",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "130",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PEMELIHARAAN KEBERSIHAN",
                'no_dokumen' => "019/PKS/MSJ-MJL/XII/2023",
                'penerbit' => "PT. MULTICLEAN JAYALESTARI",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "24",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "131",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENYEDIAAN CATERING",
                'no_dokumen' => "009/PKS/MSJ-BDC/XII/2023",
                'penerbit' => "CV. BUDI JAYA",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-06-30",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "132",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENYEDIAAN CATERING",
                'no_dokumen' => "010/PKS/MSJ-BNC/XII/2023",
                'penerbit' => "DAPUR BUNDA",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-06-30",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "133",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENYEDIAAN CATERING",
                'no_dokumen' => "011/PKS/MSJ-CSS/XII/2023",
                'penerbit' => "SUSIANI",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-06-30",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "134",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENYEDIAAN CATERING",
                'no_dokumen' => "012/PKS/MSJ-YNC/XII/2023",
                'penerbit' => "DAPUR YUNI",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-06-30",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "135",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN ANTAR JEMPUT KARYAWAN",
                'no_dokumen' => "013/PKS/MSJ-FTR/XII/2022",
                'penerbit' => "FITRIE SYALAS",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "136",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN ANTAR JEMPUT KARYAWAN",
                'no_dokumen' => "014/PKS/MSJ-NUR/XII/2022",
                'penerbit' => "NUR SALIM",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "137",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN ANTAR JEMPUT KARYAWAN",
                'no_dokumen' => "015/PKS/MSJ-LELI/XII/2023",
                'penerbit' => "LELI PURWATI",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "138",
                'id_kategori' => "6",
                'judul' => "SERVICE MOTOR",
                'no_dokumen' => "016/PKS/MSJ-LELI/XII/2023",
                'penerbit' => "PT. TIRTO AGUNG MOTOR 1 KRIAN",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "139",
                'id_kategori' => "6",
                'judul' => "SERVICE MOBIL DAIHATSU",
                'no_dokumen' => "AI-DSO/JATIM/D455/006/I/2023",
                'penerbit' => "PT. ASTRA INTERNATIONAL TBK – HR. MUHAMMAD",
                'tanggal_terbit' => "2023-01-02",
                'tanggal_mulai' => "2023-01-02",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "24",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "140",
                'id_kategori' => "6",
                'judul' => "SERVICE MOBIL TOYOTA",
                'no_dokumen' => "017/PKS/MSJ-LELI/XII/2023",
                'penerbit' => "PT. ASRI MITRA JAYA",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "16",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "141",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENGANGKUTAN SAMPAH",
                'no_dokumen' => "018/PKS/MSJ-POR/XII/2023",
                'penerbit' => "PORYADI",
                'tanggal_terbit' => "2024-01-01",
                'tanggal_mulai' => "2024-01-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "142",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN TELKOMSEL CORPORATE",
                'no_dokumen' => "",
                'penerbit' => "PT. TELKOMSEL",
                'tanggal_terbit' => "2022-12-01",
                'tanggal_mulai' => "2022-12-01",
                'tanggal_expired' => "2025-12-01",
                'status' => "NOT DONE",
                'reminder' => "24",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "143",
                'id_kategori' => "6",
                'judul' => "PENGELOLAAN LIMBAH B3",
                'no_dokumen' => "005/PKS/MSJ-LHE/XI/2023",
                'penerbit' => "PT. LARASHATIKU ENVIRONMENTAL",
                'tanggal_terbit' => "2023-11-20",
                'tanggal_mulai' => "2023-11-20",
                'tanggal_expired' => "2024-11-11",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "144",
                'id_kategori' => "6",
                'judul' => "PENYEDIAAN AIR MINUM DALAM KEMASAN",
                'no_dokumen' => "001/PKS/MSJ-EM/I/2024",
                'penerbit' => "PT. ERINDO MANDIRI",
                'tanggal_terbit' => "2024-02-01",
                'tanggal_mulai' => "2024-02-01",
                'tanggal_expired' => "2025-01-31",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "145",
                'id_kategori' => "6",
                'judul' => "JASA PENGURUSAN SERTIFIKAT LAIK FUNGSI (SLF) GEDUNG A,B,C,E PT. MSJ",
                'no_dokumen' => "GNS/KONT-2023/C/0037",
                'penerbit' => "PT. GLOBAL NAROTAMA SAKTI",
                'tanggal_terbit' => "2023-11-06",
                'tanggal_mulai' => "2023-11-06",
                'tanggal_expired' => "2024-03-05",
                'status' => "NOT DONE",
                'reminder' => "4",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "146",
                'id_kategori' => "6",
                'judul' => "ADDENDUM PERJANJIAN KERJA SAMA JASA PENGURUSAN SLF PT. MULTI SPUNINDO JAYA",
                'no_dokumen' => "001/SPKJ-ADD/MSJ-GNS/III/2024",
                'penerbit' => "PT. GLOBAL NAROTAMA SAKTI",
                'tanggal_terbit' => "2024-03-01",
                'tanggal_mulai' => "2024-03-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "147",
                'id_kategori' => "6",
                'judul' => "JASA PENGURUSAN SERTIFIKAT LAIK FUNGSI (SLF) GUDANG ECOPARK E8,9,20,21",
                'no_dokumen' => "GNS/KONT-2023/C/0046",
                'penerbit' => "PT. GLOBAL NAROTAMA SAKTI",
                'tanggal_terbit' => "2024-03-01",
                'tanggal_mulai' => "2024-03-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "148",
                'id_kategori' => "6",
                'judul' => "PENGENDALIAN HAMA DENGAN PROGRAM GENERAL PEST PLUS (GP+) – STATION",
                'no_dokumen' => "14034/PTRI/IJENSBY/50141650/V/2024",
                'penerbit' => "PT. RENTOKIL INDONESIA",
                'tanggal_terbit' => "2024-06-27",
                'tanggal_mulai' => "2024-06-27",
                'tanggal_expired' => "2025-06-27",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "149",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENYEDIAAN CATERING",
                'no_dokumen' => "002/PKS/MSJ-BDC/VI/2024",
                'penerbit' => "CV. BUDI JAYA",
                'tanggal_terbit' => "2024-07-01",
                'tanggal_mulai' => "2024-07-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "150",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENYEDIAAN CATERING",
                'no_dokumen' => "003/PKS/MSJ-BNC/VI/2024",
                'penerbit' => "DAPUR BUNDA",
                'tanggal_terbit' => "2024-07-01",
                'tanggal_mulai' => "2024-07-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "151",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENYEDIAAN CATERING",
                'no_dokumen' => "004/PKS/MSJ-CSS/VI/2024",
                'penerbit' => "SUSIANI",
                'tanggal_terbit' => "2024-07-01",
                'tanggal_mulai' => "2024-07-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "152",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENYEDIAAN CATERING",
                'no_dokumen' => "005/PKS/MSJ-YNC/VI/2024",
                'penerbit' => "DAPUR YUNI",
                'tanggal_terbit' => "2024-07-01",
                'tanggal_mulai' => "2024-07-01",
                'tanggal_expired' => "2024-12-31",
                'status' => "NOT DONE",
                'reminder' => "8",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "153",
                'id_kategori' => "6",
                'judul' => "NOTA KESEPAHAMAN",
                'no_dokumen' => "006/MOU/MSJ-UBY/VII/2024",
                'penerbit' => "UNIVERSITAS SURABAYA",
                'tanggal_terbit' => "2024-06-19",
                'tanggal_mulai' => "2024-06-19",
                'tanggal_expired' => "2029-06-30",
                'status' => "NOT DONE",
                'reminder' => "16",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "154",
                'id_kategori' => "6",
                'judul' => "PENYELENGGARAAN KERJA SAMA PRAKTIK PKL, REKRUITMEN PEGAWAI DAN PENELITIAN BERSAMA",
                'no_dokumen' => "006/PKS/MSJ-UBY/VII/2024",
                'penerbit' => "UNIVERSITAS SURABAYA",
                'tanggal_terbit' => "2024-07-20",
                'tanggal_mulai' => "2024-07-20",
                'tanggal_expired' => "2029-06-30",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "155",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN KERJASAMA PENYEDIAAN AIR MINUM DALAM KEMASAN",
                'no_dokumen' => "007/PKS/MSJ-IDP/VII/2024",
                'penerbit' => "PT. INDOMARCO ADI PRIMA TBK",
                'tanggal_terbit' => "2024-03-01",
                'tanggal_mulai' => "2024-03-01",
                'tanggal_expired' => "2025-02-28",
                'status' => "NOT DONE",
                'reminder' => "16",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "156",
                'id_kategori' => "6",
                'judul' => "KONTRAK BERLANGGANAN (TELKOM SIP TRUNK)",
                'no_dokumen' => "K.TEL.1943/YN000/DR5-1A100000/2024",
                'penerbit' => "PT. TELKOM INDONESIA (PERSERO) TBK",
                'tanggal_terbit' => "2024-05-01",
                'tanggal_mulai' => "2024-05-01",
                'tanggal_expired' => "2025-05-01",
                'status' => "NOT DONE",
                'reminder' => "16",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "157",
                'id_kategori' => "6",
                'judul' => "SURAT PERJANJIAN JUAL BELI TENAGA LISTRIK PASCABAYAR DI BINTANG DIPONGGO 838",
                'no_dokumen' => "PJBTL-511410522310272176",
                'penerbit' => "PT. PLN (PERSERO)",
                'tanggal_terbit' => "2023-11-02",
                'tanggal_mulai' => "2023-11-02",
                'tanggal_expired' => null,
                'status' => "NOT DONE",
                'reminder' => "0",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "158",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PENYEDIAAN JASA TENAGA KERJA",
                'no_dokumen' => "049/PJTK/HRGA-MSJ/VIII/2019",
                'penerbit' => "PT. TRIAS SPUNINDO INDUSTRI",
                'tanggal_terbit' => "2019-08-01",
                'tanggal_mulai' => "2019-08-01",
                'tanggal_expired' => "2025-07-31",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "159",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PINJAM PAKAI GUDANG BESERTA SARANA PRASARAN DAN FASILITASNYA",
                'no_dokumen' => "050/SP3G/HRGA/MSJ/X/2023",
                'penerbit' => "PT. TRIAS SPUNINDO INDUSTRI",
                'tanggal_terbit' => "2023-10-02",
                'tanggal_mulai' => "2023-10-02",
                'tanggal_expired' => "2027-09-29",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "160",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN KERJASAMA PENYELENGGARAAN PRAKTIK KERJA LAPANGAN",
                'no_dokumen' => "002/SPK/MSJ-PTR/II/2023",
                'penerbit' => "UNIVERSITAS KRISTEN PETRA",
                'tanggal_terbit' => "2023-04-01",
                'tanggal_mulai' => "2023-04-01",
                'tanggal_expired' => "2026-03-31",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "161",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN PEMBERIAN JASA KONSULTAN PBG GD F MSJ",
                'no_dokumen' => "008/SPK/MSJ-IKN/X/2024",
                'penerbit' => "CV. IDEA KARYA NUSA",
                'tanggal_terbit' => "2024-09-25",
                'tanggal_mulai' => "2024-09-25",
                'tanggal_expired' => "2025-12-31",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_legalitas')->insert(
            [
                'id' => "162",
                'id_kategori' => "6",
                'judul' => "PERJANJIAN KERJASAMA PELAYANAN KESEHATAN PERUSAHAAN",
                'no_dokumen' => "009/SPK/MSJ-AAS/X/2024",
                'penerbit' => "DR ANAM AGUS SULITYO",
                'tanggal_terbit' => "2024-10-10",
                'tanggal_mulai' => "2024-10-10",
                'tanggal_expired' => "2025-10-31",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:23",
                'updated_at' => "2024-11-12 14:35:06",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
    }
}
