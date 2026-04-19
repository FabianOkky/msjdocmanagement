<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class data_mn_keahlian extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mn_keahlian')->insert(
            [
                'id' => "1",
                'id_kategori' => "18",
                'judul' => "AHLI K3 UMUM",
                'nama_karyawan' => "FRANSISKA",
                'jabatan' => "FOREMAN",
                'department' => "JISHUKEN",
                'no_dokumen' => "NO. 5/ 205/ AS.01.03/ II/ 2022REG. 64646",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2024-02-07",
                'tanggal_mulai' => "2024-02-07",
                'tanggal_expired' => "2025-02-07",
                'instansi_pengurus' => "",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:33:52",
                'user_create' => "msjit",
                'user_update' => "user1",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "2",
                'id_kategori' => "18",
                'judul' => "AHLI K3 UMUM",
                'nama_karyawan' => "MOHAMMAD ASARI",
                'jabatan' => "FOREMAN",
                'department' => "PM E",
                'no_dokumen' => "NO. 5/ 5881/AS.02.04/IX/ 2021
REG. 101531",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-06",
                'tanggal_mulai' => "2021-09-06",
                'tanggal_expired' => "2024-09-06",
                'instansi_pengurus' => "",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "3",
                'id_kategori' => "19",
                'judul' => "AHLI K3 UMUM",
                'nama_karyawan' => "RUSVIAN SULAKSONO",
                'jabatan' => "HEAD",
                'department' => "JISHUKEN",
                'no_dokumen' => "NO. 74321325700004252022",
                'penerbit' => "BNSP",
                'tanggal_terbit' => "2022-04-04",
                'tanggal_mulai' => "2022-04-04",
                'tanggal_expired' => "2025-04-04",
                'instansi_pengurus' => "",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "4",
                'id_kategori' => "19",
                'judul' => "AHLI K3 UMUM",
                'nama_karyawan' => "YOHANES BAYU DANANG KURNIAWAN",
                'jabatan' => "HEAD",
                'department' => "HRD & GA",
                'no_dokumen' => "NO. 74321325700004242022
KARTU. 002-0118-2022",
                'penerbit' => "BNSP",
                'tanggal_terbit' => "2022-04-04",
                'tanggal_mulai' => "2022-04-04",
                'tanggal_expired' => "2025-04-04",
                'instansi_pengurus' => "",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "5",
                'id_kategori' => "18",
                'judul' => "AUDITOR SMK3",
                'nama_karyawan' => "FRANSISKA",
                'jabatan' => "FOREMAN",
                'department' => "JISHUKEN",
                'no_dokumen' => "NO.. 5/1007/AS.02.04/ XII/2021",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2024-12-28",
                'tanggal_mulai' => "2024-12-28",
                'tanggal_expired' => "2024-12-28",
                'instansi_pengurus' => "",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "6",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "YOKI DWI AGUSTA",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "NO. 5/0107270324/AS.01.04/LLL/2024
REG. 0107270324",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2024-03-27",
                'tanggal_mulai' => "2024-03-27",
                'tanggal_expired' => "2029-03-27",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "7",
                'id_kategori' => "18",
                'judul' => "JURU LAS SERTIFIKAT KEMNAKER",
                'nama_karyawan' => "IMAM MUBIN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM E",
                'no_dokumen' => "NO. 5/0892210223/AS.01.04/II/2023",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2023-02-21",
                'tanggal_mulai' => "2023-02-21",
                'tanggal_expired' => "2028-02-21",
                'instansi_pengurus' => "SLV",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "8",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "MOCH KHOLID AMIRUDDIN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM B",
                'no_dokumen' => "NO. 5/20065/A.S.02.00/III/2020
REG. 171314",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2020-03-04",
                'tanggal_mulai' => "2020-03-04",
                'tanggal_expired' => "2025-03-04",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "9",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "CHOIRUL ANAS",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM B",
                'no_dokumen' => "NO. 5/0224140622/A-OFK2/35/V1/2022
REG. 0224140622",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2022-06-14",
                'tanggal_mulai' => "2022-06-14",
                'tanggal_expired' => "2027-06-14",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "10",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "ABSON FUAD",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/0146081022/AS.01.04/X/2022
0146081022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2022-10-08",
                'tanggal_mulai' => "2022-10-08",
                'tanggal_expired' => "2027-10-08",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "11",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "ADI APRIANTO ",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 1772/ AS.02.00/ II/ 2020
REG. 181334",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-02-09",
                'tanggal_mulai' => "2021-02-09",
                'tanggal_expired' => "2026-02-09",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "12",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "ADY PRASETYO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 1773/ AS.02.00/ II/ 2020
REG. 181335",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-02-09",
                'tanggal_mulai' => "2021-02-09",
                'tanggal_expired' => "2026-02-09",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "13",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "AGUNG SETIYAWAN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 6599/ AS.02.00/ III/ 2021
REG. 183958",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-02-09",
                'tanggal_mulai' => "2021-02-09",
                'tanggal_expired' => "2026-03-30",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "14",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "ALIS YUS AFI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 1774/ AS.02.00/ II/ 2020
REG. 181336",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-02-09",
                'tanggal_mulai' => "2021-02-09",
                'tanggal_expired' => "2026-02-09",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "15",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "AMRI MUHAMMAD",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/1895111022/AS.01.04/X/2022
REG. 1895111022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2022-10-11",
                'tanggal_mulai' => "2022-10-11",
                'tanggal_expired' => "2027-10-11",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "16",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "ANSORI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 6601/ AS.02.00/ III/ 2021
REG. 183960",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-03-30",
                'tanggal_mulai' => "2021-03-30",
                'tanggal_expired' => "2026-03-30",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "17",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "CHOIRUL UMURI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 1775/ AS.02.00/ II/ 2020
REG. 181337",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-02-09",
                'tanggal_mulai' => "2021-02-09",
                'tanggal_expired' => "2026-02-09",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "18",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "DEFRI ANDRI KURNIAWAN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 6602/ AS.02.00/ III/ 2021
REG. 183961",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-03-30",
                'tanggal_mulai' => "2021-03-30",
                'tanggal_expired' => "2026-03-30",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "19",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "EKA PRASETYO ",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. SER/ 8361/ OPK3/ PAA-TL/ V/ 2019
REG. 142094",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2019-05-06",
                'tanggal_mulai' => "2019-05-06",
                'tanggal_expired' => "2024-05-06",
                'instansi_pengurus' => "Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Timur",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "20",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "FARIT SETIAWAN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM B",
                'no_dokumen' => "NO. 5/1905111022/AS.01.04/X/2022
REG. 1905111022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2022-10-11",
                'tanggal_mulai' => "2022-10-11",
                'tanggal_expired' => "2027-10-11",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "21",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "JOHAN HUDA SULFIANTO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 1777/ AS.02.00/ II/ 2020
REG. 181339",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-02-09",
                'tanggal_mulai' => "2021-02-09",
                'tanggal_expired' => "2026-02-09",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "22",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "KISMAN ",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. SER/ 8364/ OPK3/ PAA-TL/ V/ 2019
REG. 142097",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2019-05-06",
                'tanggal_mulai' => "2019-05-06",
                'tanggal_expired' => "2024-05-06",
                'instansi_pengurus' => "Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Timur",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "23",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "MAKHFUD",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. SER/ 8363/ OPK3/ PAA-TL/ V/ 2019
REG. 142096",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2019-05-06",
                'tanggal_mulai' => "2019-05-06",
                'tanggal_expired' => "2024-05-06",
                'instansi_pengurus' => "Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Timur",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "24",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "MOCH IMRON SAFI'I",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/1902111022AS.01.04/X/2022
REG. 1902111022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2022-10-11",
                'tanggal_mulai' => "2022-10-11",
                'tanggal_expired' => "2027-10-11",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "25",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "MOCH KHOLID AMIRUDDIN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM B",
                'no_dokumen' => "NO. 5/20065/AS.02.00/III/2020
REG. 171314",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2020-03-04",
                'tanggal_mulai' => "2020-03-04",
                'tanggal_expired' => "2025-04-03",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "26",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "MOCHAMAD PURNOMO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/1903111022/AS.01.04/X/2022
REG. 1903111022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2022-10-11",
                'tanggal_mulai' => "2022-10-11",
                'tanggal_expired' => "2027-10-11",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "27",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "MOCHAMMAD MASUDIN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "NO. 5/0824150623/AS.01.04/VI2023
REG. 0824150623",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2023-06-15",
                'tanggal_mulai' => "2023-06-15",
                'tanggal_expired' => "2028-06-15",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "28",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "MOHAMAD ZAKARIA",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/1904111022/AS.01.04/X/2022
REG. 1904111022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2022-10-11",
                'tanggal_mulai' => "2022-10-11",
                'tanggal_expired' => "2027-10-11",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "29",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "ROCHMAN YULIANSYAH",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. SER/ 8362/ OPK3/ PAA-TL/ V/ 2019
REG. 142095",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2019-05-06",
                'tanggal_mulai' => "2019-05-06",
                'tanggal_expired' => "2024-05-06",
                'instansi_pengurus' => "Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Timur",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "30",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "SASMITO ADI CAHYONO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/21544/AS.02.00/V/2020
REG. 173198",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-07-15",
                'tanggal_mulai' => "2021-07-15",
                'tanggal_expired' => "2026-07-15",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "31",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "SIGIT AGUS CAHYONO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 6606/ AS.02.00/ III/ 2021
REG. 18395",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-03-30",
                'tanggal_mulai' => "2021-03-30",
                'tanggal_expired' => "2026-03-30",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "32",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "SUBIANTORO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 6607/ AS.02.00/ III/ 2021
REG. 183966",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-03-30",
                'tanggal_mulai' => "2021-03-30",
                'tanggal_expired' => "2026-03-30",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "33",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "SUGENG HIDAYAT",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM B",
                'no_dokumen' => "NO. 6789PK3/PAA-TL/IV/2009
REG. 70663",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2020-01-15",
                'tanggal_mulai' => "2020-01-15",
                'tanggal_expired' => "2025-01-15",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "34",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "SULIADIN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 6608/ AS.02.00/ III/ 2021
REG. 183967",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-03-30",
                'tanggal_mulai' => "2021-03-30",
                'tanggal_expired' => "2026-03-30",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "35",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "SUWANTO",
                'jabatan' => "FOREMAN",
                'department' => "PM B",
                'no_dokumen' => "NO. 5/ 1779/ AS.02.00/ II/ 2020
REG. 181341",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-02-09",
                'tanggal_mulai' => "2021-02-09",
                'tanggal_expired' => "2026-02-09",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "36",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "TUMAJI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 1780/ AS.02.00/ II/ 2020
REG. 181342",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-02-09",
                'tanggal_mulai' => "2021-02-09",
                'tanggal_expired' => "2026-02-09",
                'instansi_pengurus' => "PT. Fuji Bijak Prestasi",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "37",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "YUSKI AFIAN HABIBI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/21544/AS.02.00/V/2020
REG. 173033",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-02-18",
                'tanggal_mulai' => "2021-02-18",
                'tanggal_expired' => "2026-02-18",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "38",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "AHMAD FERI SUSANTO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO.5/2361241123/AA.01.04/XI/2023 
REG. 2361241123",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2023-11-24",
                'tanggal_mulai' => "2023-11-24",
                'tanggal_expired' => "2028-11-24",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "39",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "ANTON ISWAHYUDI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "NO. 5/ 8539/ AS.02.00/ IV/ 2021
REG. 106124",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "40",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "DAVID KUSDIANTORO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 8530/ AS.02.00/ IV/ 2021
REG. 106115",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "41",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "ERIC ARIANSYAH",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 8538/ AS.02.00/ IV/ 2021
REG. 106123",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "42",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "FAMUJI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "NO. 5/ 8540/ AS.02.00/ IV/ 2021
REG. 106125",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "43",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "HADI SAPUTRO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "NO. 5/ 8533/ AS.02.00/ IV/ 2021
REG. 106118",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "44",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "HERU SUGIANTO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 8534/ AS.02.00/ IV/ 2021
REG. 106119",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "45",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "MARTIN NAHA PUTRA BOTUTIHE",
                'jabatan' => "FOREMAN",
                'department' => "ENGINEERING",
                'no_dokumen' => "NO. 5/ 8527/ AS.02.00/ IV/ 2021
REG. 106112",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "46",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "MOHAMAD NURODI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 8531/ AS.02.00/ IV/ 2021
REG. 106116",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "47",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "MUCHAMAD RISFAN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "NO. 5/ 8536/ AS.02.00/ IV/ 2021
REG. 106121",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "48",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "NUR YAHYA",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "NO. 5/ 8535/ AS.02.00/ IV/ 2021
REG. 106120",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "49",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "OCKY RAMADHANA",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 8541/ AS.02.00/ IV/ 2021
REG. 106126",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "50",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "PURWANTO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 8542/ AS.02.00/ IV/ 2021
REG. 106127",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "51",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "RIKI DWI MARTIN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 8529/ AS.02.00/ IV/ 2021
REG. 106114",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "52",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "RISKY HARIYANTO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "NO. 5/ 8528/ AS.02.00/ IV/ 2021
REG. 106113",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "53",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "ROJIKIN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 8544/ AS.02.00/ IV/ 2021
REG. 106129",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "54",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "SUHARNO HADI SAPUTRO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "NO. 5/ 8543/ AS.02.00/ IV/ 2021
REG. 106128",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "55",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "TRIONO ANDARI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 8532/ AS.02.00/ IV/ 2021
REG. 106117",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "56",
                'id_kategori' => "18",
                'judul' => "OPERATOR K3 OVERHEAD CRANE KELAS III (TIGA)",
                'nama_karyawan' => "WAHYU ROMADHON",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 8537/ AS.02.00/ IV/ 2021
REG. 106122",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-04-08",
                'tanggal_mulai' => "2021-04-08",
                'tanggal_expired' => "2026-04-08",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "57",
                'id_kategori' => "18",
                'judul' => "OPERATOR SCISSOR LIFT",
                'nama_karyawan' => "EKO SUHARDIYAWAN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "NO. 5/0618110822/AS.01.04/VIII/2022
REG. 0618110822",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2022-08-11",
                'tanggal_mulai' => "2022-08-11",
                'tanggal_expired' => "2027-08-11",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "58",
                'id_kategori' => "18",
                'judul' => "OPERATOR FORKLIFT",
                'nama_karyawan' => "SASMITO ADI CAHYONO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 173198/OPK3-LT/PAA/VII/2021
REG. 173198",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-07-15",
                'tanggal_mulai' => "2021-07-15",
                'tanggal_expired' => "2026-07-15",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "59",
                'id_kategori' => "18",
                'judul' => "PENYELIA HALAL",
                'nama_karyawan' => "RUSVIAN SULAKSONO",
                'jabatan' => "HEAD",
                'department' => "JISHUKEN",
                'no_dokumen' => "NO. 749091321000026892022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2022-09-09",
                'tanggal_mulai' => "2022-09-09",
                'tanggal_expired' => "2025-09-09",
                'instansi_pengurus' => "IHATEC",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "60",
                'id_kategori' => "18",
                'judul' => "PESAWAT ANGKAT DAN PESAWAT ANGKUT",
                'nama_karyawan' => "CAHYO BUDI PRASETIYO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. -
REG. 1009131223",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2024-12-13",
                'tanggal_mulai' => "2024-12-13",
                'tanggal_expired' => "2028-12-13",
                'instansi_pengurus' => "OS",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "61",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "ACHMAD RIFAI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "SER. 07147/ PERANK3-KEB/ XII/ 2017
REG. 23934",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "62",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "ADI SISWANTO",
                'jabatan' => "SUPERVISOR",
                'department' => "PM A",
                'no_dokumen' => "SER. 07131/ PERANK3-KEB/ XII/ 2017
REG. 23918",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "63",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "ADY PRASETYO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "SER. 07144/ PERANK3-KEB/ XII/ 2017
REG. 23931",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "64",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "AGUNG DWI PANTORO",
                'jabatan' => "FOREMAN",
                'department' => "QAPD",
                'no_dokumen' => "SER. 07151/ PERANK3-KEB/ XII/ 2017
REG. 23938",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "65",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "AGUS BUDIHARTO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "SER. 07152/ PERANK3-KEB/ XII/ 2017
REG. 23939",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "66",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "AGUS SUBAGIYO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "SER. 07150/ PERANK3-KEB/ XII/ 2017
REG. 23937",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "67",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "AKHMAD NUR KHOLIQ",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "SER. 07143/ PERANK3-KEB/ XII/ 2017
REG. 23930",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "68",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "ANDY SUSANTO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "SER. 07157/ PERANK3-KEB/ XII/ 2017
REG. 23944",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "69",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "DEDDY EKO KURNIAWAN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "SER. 07153/ PERANK3-KEB/ XII/ 2017
REG. 23940",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "70",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "DEWO SAKARUM",
                'jabatan' => "FOREMAN",
                'department' => "PM E",
                'no_dokumen' => "NO. 5/ 28145/ AS.02.01/ XI/ 2021
REG. 52163",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-11-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "71",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "EKO SUHARDIYAWAN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "SER. 07145/ PERANK3-KEB/ XII/ 2017
REG. 23932",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "72",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "FAMUJI",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "SER. 07129/ PERANK3-KEB/ XII/ 2017
REG. 23916",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "73",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "FRANSISKA",
                'jabatan' => "FOREMAN",
                'department' => "JISHUKEN",
                'no_dokumen' => "NO. 5/ 28149/ AS.02.01/ XI/ 2021
REG. 52167",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-11-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "74",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "JOKO WIYONO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "SER. 07142/ PERANK3-KEB/ XII/ 2017
REG. 23929",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "75",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "LAMIJAN ANDIAN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "SER. 07146/ PERANK3-KEB/ XII/ 2017
REG. 23933",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-06-20",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "76",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "MARTIN NAHA PUTRA BOTUTIHE",
                'jabatan' => "FOREMAN",
                'department' => "ENGINEERING",
                'no_dokumen' => "NO. 5/ 28144/ AS.02.01/ XI/ 2021
REG. 52162",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-11-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "77",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "MOCH ZUEM ARIFI",
                'jabatan' => "FOREMAN",
                'department' => "HRD & GA",
                'no_dokumen' => "SER. 07149/ PERANK3-KEB/ XII/ 2017
REG. 23936",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "78",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "MOHAMMAD NASTAIN",
                'jabatan' => "FOREMAN",
                'department' => "PM A",
                'no_dokumen' => "SER. 07130/ PERANK3-KEB/ XII/ 2017
REG. 23917",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "79",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "NOVAN PRADANA FINANTO",
                'jabatan' => "SUPERVISOR",
                'department' => "PM B",
                'no_dokumen' => "SER. 07140/ PERANK3-KEB/ XII/ 2017
REG. 23927",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "80",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "RIKI DWI MARTIN",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM C",
                'no_dokumen' => "NO. 5/ 28148/ AS.02.01/ XI/ 2021
REG. 52166",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-11-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "81",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "SAFAAH MUHAMMAD",
                'jabatan' => "FOREMAN",
                'department' => "PM D/ TSI",
                'no_dokumen' => "NO. 5/ 28150/ AS.02.01/ XI/ 2021
REG. 52168",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-11-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "82",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "SALASA TAUFAN",
                'jabatan' => "FOREMAN",
                'department' => "QAPD",
                'no_dokumen' => "SER. 07132/ PERANK3-KEB/ XII/ 2017
REG. 23919",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "83",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "SIGIT AGUS CAHYONO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "SER. 07156/ PERANK3-KEB/ XII/ 2017
REG. 23943",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "84",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "SUTRISNO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM A",
                'no_dokumen' => "SER. 07148/ PERANK3-KEB/ XII/ 2017
REG. 23935",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "85",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "SYAIFUL FUADZ",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM B",
                'no_dokumen' => "NO. 5/ 28152/ AS.02.01/ XI/ 2021
REG. 52170",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-11-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "86",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "SYAMSU DHUHA SATRIYA",
                'jabatan' => "FOREMAN",
                'department' => "PM E",
                'no_dokumen' => "NO. 5/ 28147/ AS.02.01/ XI/ 2021
REG. 52165",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-11-30",
                'tanggal_mulai' => "2021-11-30",
                'tanggal_expired' => "2024-11-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "87",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERAN PEMADAM KEBAKARAN KELAS D",
                'nama_karyawan' => "YUDI ASMORO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "SER. 07136/ PERANK3-KEB/ XII/ 2017
REG. 23923",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-09-30",
                'tanggal_mulai' => "2021-09-30",
                'tanggal_expired' => "2024-09-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "88",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERTOLONGAN PERTAMA PADA KECELAKAAN (P3K) DI TEMPAT KERJA",
                'nama_karyawan' => "BUDIONO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PM B",
                'no_dokumen' => "REG. 566 / 1919-P3K / 108.5 / XII / 2022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2024-12-09",
                'tanggal_mulai' => "2024-12-09",
                'tanggal_expired' => "2025-12-09",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "89",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERTOLONGAN PERTAMA PADA KECELAKAAN (P3K) DI TEMPAT KERJA",
                'nama_karyawan' => "GEMBONG HARI PRAHARA RAMADHAN",
                'jabatan' => "SUPERVISOR",
                'department' => "PM A",
                'no_dokumen' => "REG. 566 / 1920-P3K / 108.5 / XII / 2022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2024-12-09",
                'tanggal_mulai' => "2024-12-09",
                'tanggal_expired' => "2025-12-09",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "90",
                'id_kategori' => "18",
                'judul' => "PETUGAS PERTOLONGAN PERTAMA PADA KECELAKAAN (P3K) DI TEMPAT KERJA",
                'nama_karyawan' => "IKA KRISTANTI",
                'jabatan' => "FOREMAN",
                'department' => "PM A",
                'no_dokumen' => "REG. 566 / 1918-P3K / 108.5 / XII / 2022",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2024-12-09",
                'tanggal_mulai' => "2024-12-09",
                'tanggal_expired' => "2025-12-09",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "91",
                'id_kategori' => "18",
                'judul' => "REGU PENANGGULANGAN KEBAKARAN KELAS C",
                'nama_karyawan' => "AGUS BUDIHARTO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "NO. 5/ 40175/ AS.02.01/ XII/ 2021
REG. 10617",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-12-30",
                'tanggal_mulai' => "2021-12-30",
                'tanggal_expired' => "2024-12-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "92",
                'id_kategori' => "18",
                'judul' => "REGU PENANGGULANGAN KEBAKARAN KELAS C",
                'nama_karyawan' => "DEWO SAKARUM",
                'jabatan' => "FOREMAN",
                'department' => "PM E",
                'no_dokumen' => "NO. 5/ 40174/ AS.02.01/ XII/ 2021
REG. 10616",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-12-30",
                'tanggal_mulai' => "2021-12-30",
                'tanggal_expired' => "2024-12-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "93",
                'id_kategori' => "18",
                'judul' => "REGU PENANGGULANGAN KEBAKARAN KELAS C",
                'nama_karyawan' => "MARTIN NAHA PUTRA BOTUTIHE",
                'jabatan' => "FOREMAN",
                'department' => "ENGINEERING",
                'no_dokumen' => "NO. 5/ 40176/ AS.02.01/ XII/ 2021
REG. 10618",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-12-30",
                'tanggal_mulai' => "2021-12-30",
                'tanggal_expired' => "2024-12-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "94",
                'id_kategori' => "18",
                'judul' => "REGU PENANGGULANGAN KEBAKARAN KELAS C",
                'nama_karyawan' => "SAFAAH MUHAMMAD",
                'jabatan' => "FOREMAN",
                'department' => "PM D/ TSI",
                'no_dokumen' => "NO. 5/ 40177/ AS.02.01/ XII/ 2021
REG. 10619",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-12-30",
                'tanggal_mulai' => "2021-12-30",
                'tanggal_expired' => "2024-12-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "95",
                'id_kategori' => "18",
                'judul' => "REGU PENANGGULANGAN KEBAKARAN KELAS C",
                'nama_karyawan' => "SIGIT AGUS CAHYONO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "PPIC",
                'no_dokumen' => "NO. 5/ 40180/ AS.02.01/ XII/ 2021
REG. 10622",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-12-30",
                'tanggal_mulai' => "2021-12-30",
                'tanggal_expired' => "2024-12-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "96",
                'id_kategori' => "18",
                'judul' => "REGU PENANGGULANGAN KEBAKARAN KELAS C",
                'nama_karyawan' => "YUDI ASMORO",
                'jabatan' => "DIRECT LABOUR",
                'department' => "HRD & GA",
                'no_dokumen' => "NO. 5/ 40178/ AS.02.01/ XII/ 2021
REG. 10620",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2021-12-30",
                'tanggal_mulai' => "2021-12-30",
                'tanggal_expired' => "2024-12-30",
                'instansi_pengurus' => "PT. Sinergi Solusi Indonesia",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "97",
                'id_kategori' => "18",
                'judul' => "TEKNISI K3 LISTRIK",
                'nama_karyawan' => "BAGUS OLIFIANTO",
                'jabatan' => "SUPERVISOR",
                'department' => "ENGINEERING",
                'no_dokumen' => "NO. 5/1359310123/AS.01.04/I/2023
REG. 1359310123",
                'penerbit' => "KEMNAKER",
                'tanggal_terbit' => "2023-01-31",
                'tanggal_mulai' => "2023-01-31",
                'tanggal_expired' => "2028-01-31",
                'instansi_pengurus' => "Midiatama",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        DB::table('mn_keahlian')->insert(
            [
                'id' => "98",
                'id_kategori' => "19",
                'judul' => "TRAINING OF TRAINER (TOT)",
                'nama_karyawan' => "FRANSISKA",
                'jabatan' => "FOREMAN",
                'department' => "JISHUKEN",
                'no_dokumen' => "85490743212359032562022",
                'penerbit' => "BNSP",
                'tanggal_terbit' => "2022-12-30",
                'tanggal_mulai' => "2022-12-30",
                'tanggal_expired' => "2025-12-30",
                'instansi_pengurus' => "HSP",
                'status' => "NOT DONE",
                'reminder' => "12",
                'extend' => null,
                'isactive' => "1",
                'created_at' => "2024-11-12 14:33:52",
                'updated_at' => "2024-11-12 14:36:45",
                'user_create' => "msjit",
                'user_update' => "msjit",
            ]
        );
        
    }
}
