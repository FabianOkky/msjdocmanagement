<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index($data)
    {
        $data['mnlgls'] = DB::table('mn_legalitas')->where('tanggal_expired', '<', now())->where('status', '!=', 'DONE')->count();
        $data['mnkeah'] = DB::table('mn_keahlian')->where('tanggal_expired', '<', now())->where('status', '!=', 'DONE')->count();
        $data['mnalat'] = DB::table('mn_alat')->where('tanggal_expired', '<', now())->where('status', '!=', 'DONE')->count();

        return view($data['url'], $data);
    }
}
