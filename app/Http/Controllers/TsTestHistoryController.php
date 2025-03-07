<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\User;
use App\Models\Ts_test_header;
use App\Models\Ts_test_detail;
use PDF;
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

    public function exportPdf($ktp){
        
        $datas = Ts_test_header::where('no_ktp', $ktp)->orderBy('tgl_mulai', 'desc')->get();
        $head = Ts_test_header::where('no_ktp', $ktp)->first();

        Pdf::SetMargins(10, 10, 10);
        PDF::SetAutoPageBreak(TRUE, 8);
        PDF::SetFont('helvetica', '', 10);

        PDF::AddPage('P', 'A4');
        $out = '';

        $out .= '<div style="keep-together: always;">
                <table border="0" width="100%"  cellspacing="0" cellpadding="0" align="center" style="font-size:12px;">
                    <tr nobr="true" nobr="true">
                        <td align="center"><b>History Test</b></td>
                    </tr>';
        $out .= '</table><br><br>';

        $out .= '<table border="0" width="100%"  cellspacing="0" cellpadding="3">
                    <tr nobr="true" nobr="true">
                        <td width="15%" align="left"><b>Nama</b></td>
                        <td width="45%" align="left"><b>: ' . $head->user->name . '</b></td>
                        <td width="15%" align="left"><b>Level Jabatan</b></td>
                        <td width="25%" align="left"><b>: ' . $head->level_jabatan->lvl_nama . '</b></td>
                    </tr>

                    <tr nobr="true" nobr="true">
                        <td align="left"><b>ID Karyawan</b></td>
                        <td align="left"><b>: ' . $head->user->id_karyawan . '</b></td>
                        <td align="left"><b>Tgl Mulai</b></td>
                        <td align="left"><b>: ' . date('d-m-Y H:i', strtotime($head->tgl_mulai)) . '</b></td>
                    </tr>

                    <tr nobr="true" nobr="true">
                        <td align="left"><b>No. KTP</b></td>
                        <td align="left"><b>: ' . $head->user->no_ktp . '</b></td>
                        <td align="left"><b>Tgl Selesai</b></td>
                        <td align="left"><b>: ' . date('d-m-Y H:i', strtotime($head->tgl_selesai)) . '</b></td>
                    </tr>';
        $out .= '</table>';

        $out .= '<br>';
        $out .= '<br>';
        foreach ($datas as $f) {

            $out .= '<div style="keep-together: always;">
                    <table border="0" width="100%"  cellspacing="0" cellpadding="0" align="center" style="font-size:12px;">
                        <tr nobr="true" nobr="true">
                            <td align="center"><b>' . date('d-m-Y H:i:s', strtotime($f->tgl_mulai)) . ' s.d ' . date('d-m-Y H:i:s', strtotime($f->tgl_selesai)) . '</b></td>
                        </tr>
                        <tr nobr="true" nobr="true">
                            <td align="center"><hr></td>
                        </tr>';
            $out .= '</table>';

            $out .= '<table class="table table-bordered table-hover table-sm">
                        <tr>
                            <td width="120px"><b>LEVEL</b></td>
                            <td>: ' . $f->level_jabatan->lvl_nama . '</td>
                        </tr>
                        <tr>
                            <td><b>KETERANGAN</b></td>
                            <td>: ' . $f->keterangan . '</td>
                        </tr>
                    </table><br><br>
                

                    <table class="table table-sm table-bordered table-hover" border="1" style="width: 100%">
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
                $out .= '   <td class="text-center">' . ++$no . '</td>';
                $out .= '   <td>' . $det->soal_info->kat_nama . '</td>';
                $out .= '   <td class="text-center">' . $det->waktu . 'm</td>';
                $out .= '   <td class="text-center">' . $selesai . '</td>';
                $out .= '   <td>' . $det->resume . '</td>';
                $out .= '</tr>';
            }
            $out .= '</table>
                    </div>';
        }
        PDF::writeHTML($out, true, false, true, false, '');
        PDF::Output('Report Test.pdf', 'I');
    }
}