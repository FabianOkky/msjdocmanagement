<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\MsjEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
class EmailController extends Controller
{
    public function sendEmail()
    {
        // $toemail = 'gb.christ29@gmail.com';
        $toemail = 'okkyfabian@gmail.com';
        $message = "Test";
        $subject = "Reminder Dokumen Expired";

        $listlegalitas = DB::table('mn_legalitas')
        ->join('mst_kategori', 'mn_legalitas.id_kategori', '=', 'mst_kategori.id')
        ->select(
            'mn_legalitas.*',
            'mst_kategori.nama',
            // 'mn_legalitas.user_create', // Add the user_create field here
            DB::raw('IFNULL(mn_legalitas.extend, 0) AS extend'), // Treat NULL as 0 for extend
            DB::raw('IFNULL(mn_legalitas.reminder - CASE WHEN mn_legalitas.extend > 0 THEN mn_legalitas.extend ELSE 0 END, mn_legalitas.reminder) AS adjusted_reminder'), // Adjusted reminder
            DB::raw("'Dokumen Perijinan Umum' AS type") // Add a new column 'type' with the value 'legalitas'
            )
        ->where('tanggal_expired', '<=', \Carbon\Carbon::now()->toDateString())
        ->orWhereRaw(
            'DATE_SUB(tanggal_expired, INTERVAL CASE WHEN mn_legalitas.extend > 0 THEN mn_legalitas.reminder - mn_legalitas.extend ELSE mn_legalitas.reminder END WEEK) <= ?',
            [\Carbon\Carbon::now()->toDateString()]
        )
        ->where('status', '!=', 'Done')
        ->orderBy('tanggal_expired')
        ->get();

        $listkeahlian = DB::table('mn_keahlian')
        ->join('mst_kategori', 'mn_keahlian.id_kategori', '=', 'mst_kategori.id')
        ->select(
            'mn_keahlian.*',
            'mst_kategori.nama',
            // 'mn_keahlian.user_create', // Add the user_create field here
            DB::raw('IFNULL(mn_keahlian.extend, 0) AS extend'), // Treat NULL as 0 for extend
            DB::raw('IFNULL(mn_keahlian.reminder - CASE WHEN mn_keahlian.extend > 0 THEN mn_keahlian.extend ELSE 0 END, mn_keahlian.reminder) AS adjusted_reminder'), // Adjusted reminder
            DB::raw("'Sertifikasi Keahlian' AS type") // Add a new column 'type' with the value 'keahlian'
            )
        ->where('tanggal_expired', '<=', \Carbon\Carbon::now()->toDateString())
        ->orWhereRaw(
            'DATE_SUB(tanggal_expired, INTERVAL CASE WHEN mn_keahlian.extend > 0 THEN mn_keahlian.reminder - mn_keahlian.extend ELSE mn_keahlian.reminder END WEEK) <= ?',
            [\Carbon\Carbon::now()->toDateString()]
        )
        ->where('status', '!=', 'Done')
        ->orderBy('tanggal_expired')
        ->get();

        $listalat = DB::table('mn_alat')
        ->join('mst_kategori', 'mn_alat.id_kategori', '=', 'mst_kategori.id')
        ->select(
            'mn_alat.*',
            'mst_kategori.nama',
            // 'mn_alat.user_create', // Add the user_create field here
            DB::raw('IFNULL(mn_alat.extend, 0) AS extend'), // Treat NULL as 0 for extend
            DB::raw('IFNULL(mn_alat.reminder - CASE WHEN mn_alat.extend > 0 THEN mn_alat.extend ELSE 0 END, mn_alat.reminder) AS adjusted_reminder'), // Adjusted reminder
            DB::raw("'Perijinan Alat' AS type") // Add a new column 'type' with the value 'alat'
            )
        ->where('tanggal_expired', '<=', \Carbon\Carbon::now()->toDateString())
        ->orWhereRaw(
            'DATE_SUB(tanggal_expired, INTERVAL CASE WHEN mn_alat.extend > 0 THEN mn_alat.reminder - mn_alat.extend ELSE mn_alat.reminder END WEEK) <= ?',
            [\Carbon\Carbon::now()->toDateString()]
        )
        ->where('status', '!=', 'Done')
        ->orderBy('tanggal_expired')
        ->get();

        $list = $listlegalitas->merge($listkeahlian)->merge($listalat);

        $users = DB::table('users')->get();

        if($list->count() > 0){
            foreach ($users as $user) {
                if($user->username!='msjit'){
                    
                    $data=[];

                    foreach($list as $i){
                        if($i->user_create == $user->username){
                            $data[]=$i;
                        }
                    }
                    dd($data);
                    Mail::to($user->email)->send(new MsjEmail($data, $subject));
                }
            }
        }

        // $response = Mail::to($toemail)->send(new MsjEmail($list, $subject));

        
        // $users = DB::table('users')
        // ->join('sys_auth', 'users.idroles', '=', 'sys_auth.idroles') // join with sys_auth table based on matching idroles
        // ->select('users.*', 'sys_auth.*') // Select columns from both tables (adjust as needed)
        // ->get();

        // foreach ($users as $user) {
        //     dd($user->email);
        // }
        
    }
}
