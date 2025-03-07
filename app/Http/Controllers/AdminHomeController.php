<?php

namespace App\Http\Controllers;
use App\Helpers\UserHelper;
use App\Models\Ts_test_batch;
use App\Models\Ts_test_header;
use Illuminate\Support\Facades\URL;

class AdminHomeController extends Controller
{
    public function index()
    {
        $data['head_title'] = 'Home';
        if (request()->ajax()) {
            $tgl_mulai = $_REQUEST['opt'] == 'fore' ? ">= '" . date('Y-m-d') ."'" : "<= '". date('Y-m-d')."'";
            $tgl_selesai = $_REQUEST['opt'] == 'fore' ? "<= '" . date('Y-m-d', strtotime('+30 days'))."'" : ">= '". date('Y-m-d', strtotime('-30 days'))."'";
            $datas = Ts_test_header::join('users', 'users.no_ktp', '=', 'ts_test_headers.no_ktp')
                                    // ->whereRaw('EXTRACT(MONTH FROM ts_test_headers.tgl_mulai) ='. date('m'))
                                    // ->whereRaw('EXTRACT(MONTH FROM ts_test_headers.tgl_mulai) =09' )
                                    ->whereRaw("tgl_mulai " .$tgl_mulai)
                                    ->whereRaw("tgl_mulai ". $tgl_selesai)
                                    ->whereNull('kode_batch')
                                    ->whereIn('users.plant', UserHelper::checkPlantAccess())
                                    ->orderBy('ts_test_headers.tgl_mulai', 'desc')
                                    ->orderBy('users.plant', 'asc')
                                    ->get(['ts_test_headers.*']);
            $datasG = Ts_test_batch::join('ts_grouptest_headers', 'ts_test_batches.group_kode', '=', 'ts_grouptest_headers.gth_kode')
                    // ->whereRaw("tgl_mulai >= '". $_REQUEST['opt']."'")
                    ->whereRaw("tgl_mulai " .$tgl_mulai)
                    ->whereRaw("tgl_mulai ". $tgl_selesai)
                    ->orderBy('tgl_mulai', 'desc')
                    ->get(['ts_test_batches.*']);
            $individu ='';
            foreach ($datas as $key) {
                $par_show = URL::to('/admin/datatest') . '/' . encrypt($key->id);;
                $individu .= "
                    <tr>
                        <td>".date('d-m-Y', strtotime($key->tgl_mulai))."</td>
                        <td>".$key->user->plant."</td>
                        <td>".$key->user->name."</td>
                        <td>$key->no_ktp</span></td>
                        <td>". $key->level_jabatan->lvl_nama ."</td>
                        <td>$key->keterangan</td>
                        <td><button class='btn btn-default btn-sm' type='button' onClick=window.location='$par_show'>View</button></td>
                    </tr>";
            }
            $group ='';
            foreach ($datasG as $key) {
                $par_show = URL::to('/admin/datatestgroup') . '/' . encrypt($key->id);;
                $group .= "
                        <tr>
                            <td>$key->kode_batch</td>
                            <td>".date('d-m-Y', strtotime($key->tgl_mulai))."</td>
                            <td>".date('d-m-Y', strtotime($key->tgl_selesai))."</td>
                            <td>". $key->group_test->gth_nama."</td>
                            <td>$key->keterangan</td>
                            <td><button class='btn btn-default btn-sm' type='button' onClick=window.location='$par_show'>View</button></td>
                        </tr>";
            }
                
            if ($_REQUEST['data'] == 'individu') {
                return response()->json($individu);
            }else{
                return response()->json($group);
            }
        }
        return view('admin_home', $data);
    }

    public function resetpassword()
    {
        $data['head_title'] = 'Reset Password';
        return view('admin_reset_password', $data);
    }
}