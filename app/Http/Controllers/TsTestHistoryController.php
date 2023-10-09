<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\User;
use App\Models\Ts_test_header;
use App\Models\Ts_test_detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class TsTestHistoryController extends Controller
{
    public function index()
    {
        return view('admin.testhistory.index');
    }

    public function gethistory(Request $request)
    {
        $datas = Ts_test_header::where('no_ktp', $request->no_ktp)->orderBy('tgl_mulai', 'desc')->get();

        if ($datas) {

            $out = '<div class="row">
                    <div class="col-md-12">
                        <div class="timeline">';

            foreach ($datas as $f) {


                $out .= '<div>
                        <i class="fas fa-user-edit bg-red"></i>
                        <div class="timeline-item">
                            <h3 class="timeline-header">
                            <span>' . date('d-m-Y H:i:s', strtotime($f->tgl_mulai)) . ' s.d ' . date('d-m-Y H:i:s', strtotime($f->tgl_selesai)) . '</span>
                            </h3>
                            <div class="timeline-body">
                                <table class="table table-bordered table-hover table-sm">
                                    <tr>
                                        <td width="120px"><b>LEVEL</b></td>
                                        <td>: ' . $f->level_jabatan->lvl_nama . '</td>
                                    </tr>
                                    <tr>
                                        <td><b>KETERANGAN</b></td>
                                        <td>: ' . $f->keterangan . '</td>
                                    </tr>
                                </table>
                              

                                <table class="table table-sm table-bordered table-hover" style="width: 100%">
                                    <tr class="bg-danger">
                                        <td class="text-center" style="width:50px"><b>#</b></td>
                                        <td style="width:180px"><b>Nama Test</b></td>
                                        <td class="text-center" style="width:100px"><b>Durasi</b></td>
                                        <td class="text-center" style="width:100px"><b>Selesai</b></td>
                                        <td><b>Resume</b></td>
                                    </tr>';


                $detail_test = Ts_test_detail::orderBy('seq')->where('id_header', '=', $f->id)->get();
                $no = 0;
                foreach ($detail_test as $det) {

                    $selesai = UserHelper::checkDurasi($det->start_at, $det->finish_at);

                    $out .= '<tr>';
                    $out .= '<td class="text-center">' . ++$no . '</td>';
                    $out .= '<td>' . $det->soal_info->kat_nama . '</td>';
                    $out .= '<td class="text-center">' . $det->waktu . 'm</td>';
                    $out .= '<td class="text-center">' . $selesai . '</td>';
                    $out .= '<td>' . $det->resume . '</td>';
                    $out .= '</tr>';
                }
                $out .= '</table>
                            </div>
                            <div class="timeline-footer">
                            </div>
                        </div>
                        </div>';

            }



            $out .= '       </div>
                    </div>
                </div>';

        } else {
            $out .= 'Hasil Test tidak ditemukan.';
        }

        return response()->json([
            'testhistory' => $out
        ]);
    }

}