<?php

namespace App\Http\Controllers;
use App\Helpers\UserHelper;
use App\Models\Ts_test_batch;
use App\Models\Ts_test_header;

class AdminHomeController extends Controller
{
    public function index()
    {
        $data['head_title'] = 'Home';
        $datas = Ts_test_header::join('users', 'users.no_ktp', '=', 'ts_test_headers.no_ktp')
        // ->whereRaw('EXTRACT(MONTH FROM ts_test_headers.tgl_mulai) ='. date('m'))
        ->whereRaw('EXTRACT(MONTH FROM ts_test_headers.tgl_mulai) =09' )
        ->whereNull('kode_batch')
        ->whereIn('users.plant', UserHelper::checkPlantAccess())
        ->orderBy('ts_test_headers.tgl_mulai', 'desc')
        ->orderBy('users.plant', 'asc')
        ->get(['ts_test_headers.*']);
        $datasG = Ts_test_batch::join('ts_grouptest_headers', 'ts_test_batches.group_kode', '=', 'ts_grouptest_headers.gth_kode')
                ->whereRaw('EXTRACT(MONTH FROM tgl_mulai) = 10')
                ->orderBy('tgl_mulai', 'desc')
                ->get(['ts_test_batches.*']);

        $data['list_individu'] = $datas;
        $data['list_group'] = $datasG;
        return view('admin_home', $data);
    }

    public function resetpassword()
    {
        $data['head_title'] = 'Reset Password';
        return view('admin_reset_password', $data);
    }
}