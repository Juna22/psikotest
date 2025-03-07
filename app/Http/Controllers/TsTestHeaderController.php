<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Mail\UserMail;
use App\Models\User;
use App\Models\Ts_grouptest_header;
use App\Models\Ts_grouptest_detail;
use App\Models\Ts_leveljab;
use App\Models\Ts_test_header;
use App\Models\Ts_test_detail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use PhpOffice\PhpSpreadsheet\Reader\Xml\Style\Alignment;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use PDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TsTestHeaderController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {

            $date_from = isset($_REQUEST['date_from']) ? $_REQUEST['date_from'] . ' 00:00:00' : date('Y-m-01 00:00:00');
            $date_to = isset($_REQUEST['date_to']) ? $_REQUEST['date_to'] . ' 23:23:59' : date('Y-m-d 23:23:59');

            $datas = Ts_test_header::join('users', 'users.no_ktp', '=', 'ts_test_headers.no_ktp')
                ->where('ts_test_headers.tgl_mulai', '>=', $date_from)
                ->where('ts_test_headers.tgl_mulai', '<=', $date_to)
                ->whereNull('kode_batch')
                ->whereIn('users.plant', UserHelper::checkPlantAccess())
                ->orderBy('ts_test_headers.tgl_mulai', 'desc')
                ->orderBy('users.plant', 'asc')
                ->get(['ts_test_headers.*']);

            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('name', function ($row) {
                    return $row->user->name;
                })
                ->addColumn('plant', function ($row) {
                    return $row->user->plant;
                })
                ->addColumn('mulai', function ($row) {
                    return date('d-m-Y', strtotime($row->tgl_mulai));
                })
                ->addColumn('lvl_nama', function ($row) {
                    return $row->level_jabatan->lvl_nama;
                })
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/datatest') . '/' . $id . '/edit';
                    $par_show = URL::to('/admin/datatest') . '/' . $id;

                    $menu = '';
                    $menu .= "<td align='center'>";
                    $menu .= "	<div class='btn-group'>";
                    $menu .= "		<button type='button' class='btn btn-danger dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
                    $menu .= "				<i class='fas fa-cog'></i><span class='caret'></span>";
                    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
                    $menu .= '			</button>';
                    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
                    $menu .= '			<li>';
                    $menu .= "				<div class='row'>";
                    $menu .= "					<div class='btn-group-vertical'>";
                    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";

                    if ($access_user->edit == 't') {
                        $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
                    }
                    if ($access_user->delete == 't') {
                        $menu .= "						<button class='btn btn-default delete' type='button' data-id='$id'>Delete</button>";
                    }

                    $menu .= '					</div>';
                    $menu .= '				</div>';
                    $menu .= '			</li>';
                    $menu .= '		</ul>';
                    $menu .= '	</div>';
                    $menu .= ' </td>';
                    return $menu;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $data['head_title'] = 'List Data Test ( Individu )';
        return view('admin.datatest.index', $data, compact('access_user'));
    }

    public function create()
    {
        $data['head_title'] = 'Data Test ( Individu ) - Form Add';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/datatest');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-paper-plane"></i> Kirim
                                </button>';
        $data['tabletest'] = '';
        $data['arr_groups'] = Ts_grouptest_header::orderBy('gth_seq')->get();
        $data['arr_jabs'] = Ts_leveljab::orderBy('lvl_seq')->get();

        $data['fl_readonly_mulai'] = '';

        return view('admin.datatest.form', $data);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => 'required',
                'no_ktp' => 'required',
                'lvl_kode' => 'required',
                'group_kode' => 'required',
                'tgl_mulai' => 'required',
                'jam_mulai' => 'required',
                'tgl_selesai' => 'required',
                'jam_selesai' => 'required',
                'keterangan' => 'required',
            ]
        );

        $tgl_mulai = $request->tgl_mulai . ' ' . $request->jam_mulai . ':00';
        $tgl_selesai = $request->tgl_selesai . ' ' . $request->jam_selesai . ':00';

        if (strtotime($tgl_mulai) > strtotime($tgl_selesai)) {
            return redirect()->back()->with('error', 'Jam dan Tanggal Mulai Harus Lebih Kecil dari Jam dan Tanggal Selesai');
        } else {




            try {
                $head = Ts_test_header::create([
                    'no_ktp' => $request->no_ktp,
                    'lvl_kode' => $request->lvl_kode,
                    'group_kode' => $request->group_kode,
                    'tgl_mulai' => $tgl_mulai,
                    'tgl_selesai' => $tgl_selesai,
                    'keterangan' => $request->keterangan,
                    'finish' => 'N',
                ]);

                DB::statement(
                    "INSERT INTO ts_test_details (id_header,seq,kode_soal,waktu) 
                     (SELECT $head->id, gtd_seq, gtd_kat, gtd_times FROM ts_grouptest_details WHERE gtd_kode = '$request->group_kode' );"
                );

 		$start = date('d-m-Y', strtotime($request->tgl_mulai)) . ' ' . $request->jam_mulai;
                $end = date('d-m-Y', strtotime($request->tgl_selesai)) . ' ' . $request->jam_selesai;

                Mail::to($request->email)->send(new UserMail($request->subject, $request->body, $start, $end));

                return redirect(url('admin/datatest'))->with('success', 'Data Inserted Successfully');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Data Inserted Failed : ' . $e->getMessage());
            }
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);

        $check = $this->check_test_start($id);

        $data['data'] = Ts_test_header::find($id);

        if (!empty($data['data']['kode_batch'])) {
            return redirect()->back()->with('error', 'Data Not Found.');
        }

        $data['data']['jam_mulai'] = date('H:i', strtotime($data['data']->tgl_mulai));
        $data['data']['tgl_mulai'] = date('Y-m-d', strtotime($data['data']->tgl_mulai));
        $data['data']['jam_selesai'] = date('H:i', strtotime($data['data']->tgl_selesai));
        $data['data']['tgl_selesai'] = date('Y-m-d', strtotime($data['data']->tgl_selesai));


        $out = '<table class="table table-striped table-bordered table-sm" style="width:100%;">
                    <thead>
                        <tr nobr="true">
                            <th class="text-center" width="50px">#</th>
                            <th>Jenis Test</th>';
        if (empty($check)) {
            $out .= '<th class="text-right" width="150px">Durasi (m)</th>';
        } else {
            $out .= '<th class="text-right" width="100px">Durasi (m)</th>';
            $out .= '<th class="text-center" width="50px">Status</th>';
        }
        $out .= '</tr>
                    </thead>
                <tbody>';
        $dettest = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();
        if ($dettest) {
            $no = 0;
            foreach ($dettest as $dt) {
                $out .= '<tr nobr="true">';
                $out .= '<td class="text-center">' . ++$no . '
                            <input type="hidden" name="seq[]" class="form-control form-control-sm" value="' . $dt->seq . '" readonly>
                            <input type="hidden" name="kode_soal[]" class="form-control form-control-sm" value="' . $dt->soal_info->id . '" readonly>
                            <input type="hidden" name="waktu[]" class="form-control form-control-sm" value="' . $dt->waktu . '" readonly>
                        </td>';
                $out .= '<td class="text-left">' . $dt->soal_info->kat_nama . '</td>';
                $out .= '<td class="text-right">' . $dt->waktu . '</td>';
                if (!empty($check)) {
                    $status = !empty($dt->start_at) ? '<i class="fa fa-check text-success"></i>' : '';
                    $out .= '<td class="text-center">' . $status . '</td>';
                }
                $out .= '</tr>';
            }
        }

        if (!empty($check)) {
            $out .= '<tr nobr="true">';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">Jika salah satu Status Test sudah :: <i class="fa fa-check text-success"></i> maka :</span></td>';
            $out .= '</tr>';
            $out .= '<tr nobr="true">';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">- Group Test tidak bisa di ubah</span></td>';
            $out .= '</tr>';
            $out .= '<tr nobr="true">';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">- Tanggal Mulai Test tidak bisa di ubah</span></td>';
            $out .= '</tr>';
            $out .= '<tr nobr="true">';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">- Tgl dan jam selesai tidak bisa dikurangi</span></td>';
            $out .= '</tr>';
        }

        $out .= '</tbody></table>';

        $data['tabletest'] = $out;

        $data['head_title'] = 'Data Test ( Individu ) - Form Edit';
        $data['action'] = url('admin/datatest/' . encrypt($id));
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['fl_readonly'] = 'readonly';
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';


        $data['arr_jabs'] = Ts_leveljab::orderBy('lvl_seq')->get();

        if (empty($check)) {
            $data['fl_readonly_mulai'] = '';
            $data['arr_groups'] = Ts_grouptest_header::orderBy('gth_seq')->get();
        } else {
            $data['fl_readonly_mulai'] = 'readonly';
            $data['arr_groups'] = Ts_grouptest_header::where('gth_kode', $data['data']->group_kode)->orderBy('gth_seq')->get();
        }

        return view('admin.datatest.form', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $datas = Ts_test_header::find($id);

        if (!empty($datas['data']['kode_batch'])) {
            return redirect()->back()->with('error', 'Data Not Found.');
            exit();
        }

        $request->validate(
            [
                'name' => 'required',
                'no_ktp' => 'required',
                'lvl_kode' => 'required',
                'group_kode' => 'required',
                'tgl_mulai' => 'required',
                'jam_mulai' => 'required',
                'tgl_selesai' => 'required',
                'jam_selesai' => 'required',
                'keterangan' => 'required',
            ]
        );

        $tgl_mulai = $request->tgl_mulai . ' ' . $request->jam_mulai . ':00';
        $tgl_selesai = $request->tgl_selesai . ' ' . $request->jam_selesai . ':00';

        if (strtotime($tgl_mulai) > strtotime($tgl_selesai)) {
            return redirect()->back()->with('error', 'Jam dan Tanggal Mulai Harus Lebih Kecil dari Jam dan Tanggal Selesai');
        } else {

            try {

                if (empty($this->check_test_start($id))) {

                    Ts_test_detail::where('id_header', $id)->delete();
                    DB::statement(
                        "INSERT INTO ts_test_details (id_header,seq,kode_soal,waktu) 
                         (SELECT $id, gtd_seq, gtd_kat, gtd_times FROM ts_grouptest_details WHERE gtd_kode = '$request->group_kode' );"
                    );

                } else {
                    if (strtotime($tgl_selesai) < strtotime($datas->tgl_selesai)) {
                        return redirect()->back()->with('error', 'tanggal dan jam selesai harus >= Tanggal dan jam selesai sebelumnya, karena sudah ada tes yang dikerjakan.');
                        exit();
                    }

                }

                $datas->update([
                    'lvl_kode' => $request->lvl_kode,
                    'group_kode' => $request->group_kode,
                    'tgl_mulai' => $tgl_mulai,
                    'tgl_selesai' => $tgl_selesai,
                    'keterangan' => $request->keterangan,
                ]);

                return redirect(url('admin/datatest'))->with('success', 'Data Updated Successfully');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
            }
        }
    }

    public function show($id)
    {
        $id = decrypt($id);

        UserHelper::check_test_not_finish_by_admin($id);

        $data['data'] = Ts_test_header::find($id);
        $data['data']['tgl_mulai'] = date('Y-m-d H:i', strtotime($data['data']->tgl_mulai));
        $data['data']['tgl_selesai'] = date('Y-m-d H:i', strtotime($data['data']->tgl_selesai));

        $data['head_title'] = 'Data Test ( individu ) - Form Show';
        $data['action'] = '#';
        $data['method'] = '';
        $data['fl_readonly'] = 'readonly';
        $data['button_aksi'] = '';


        if (!empty($data['data']['kode_batch'])) {
            return redirect()->back()->with('error', 'Data Not Found.');
            exit();
        }


        $dettest = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();

        $access_user = UserHelper::checkMenuAccess(str_replace('/{datatest}', '', Route::current()->uri()));

        $data['detail_test'] = $dettest;

        $out = '';
        if ($dettest) {
            $no = 0;
            foreach ($dettest as $dt) {

                $tablejawab = $dt->soal_info->kat_tabel_jawab;

                $diff = strtotime($dt->finish_at) - strtotime($dt->start_at);
                $menit = floor($diff / 60);
                $detik = $diff % 60;

                $out .= '<div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="card card-warning card-outline">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            ' . ++$no . '. ' . $dt->soal_info->kat_nama . '
                                        </h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <table class="table table-bordered table-hover table-sm">
                                                    <tr nobr="true">
                                                        <td width="100px"><b>Durasi</b></td>
                                                        <td class="text-center" width="10px"><b>:</b></td>
                                                        <td class="text-right">' . $dt->waktu . ' Menit</td>
                                                    </tr>
                                                    <tr nobr="true">
                                                        <td><b>Mulai</b></td>
                                                        <td class="text-center"><b>:</b></td>
                                                        <td class="text-right">' . $dt->start_at . '</td>
                                                    </tr>
                                                    <tr nobr="true">
                                                        <td><b>Selesai</b></td>
                                                        <td class="text-center"><b>:</b></td>
                                                        <td class="text-right">' . $dt->finish_at . '</td>
                                                    </tr>
                                                    <tr nobr="true">
                                                        <td><b>Waktu</b></td>
                                                        <td class="text-center"><b>:</b></td>
                                                        <td class="text-right">' . $menit . ' Menit ' . $detik . ' Detik </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-9">
                                                <table class="table table-bordered table-hover table-sm">
                                                    <tr nobr="true">
                                                        <td><b>Resume :</b></td>
                                                        <td class="text-center" style="width:75px;">';
                if ($access_user->edit == 't') {
                    $out .= '<a class="btn btn-success btn-sm" type="button" href="javascript:void(0)" onClick="EditResume(\'' . $dt->id . '\',\'Resume\',\'\',\'\')">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>';
                }
                $out .= '</td>
                                                    </tr>
                                                    <tr nobr="true">
                                                        <td colspan="2" style="height:104px;"><span id="resume_det_' . $dt->id . '">' . $dt->resume . '</span></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                ' . $this->tableresult($dt->id, $dt->soal_info->kat_tabel_jawab) . '
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
            }
        }

        $data['hasiltest'] = $out;
        return view('admin.datatest.show', $data, compact('access_user'));
    }

    public function destroy($id)
    {
        $id = decrypt($id);

        $check = Ts_test_detail::where('id_header', $id)->whereNotNull('start_at')->first();

        if (!empty($check)) {
            return response()->json([
                'status' => 'error',
                'message' => 'User sudah melakukan tes. ',
            ]);
        } else {

            $data['data'] = Ts_test_header::find($id);
            if (!empty($data['data']['kode_batch'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data Not Found.'
                ]);
                exit();
            }

            try {
                Ts_test_detail::where('id_header', $id)->delete();
                Ts_test_header::findOrFail($id)->delete();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Data Deleted Successfully'
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data Deleted Failed :' . $e->getMessage()
                ]);
            }
        }
    }

    public function loadtabletest(Request $request)
    {
        $details = Ts_grouptest_detail::join('ts_kategori_tests', 'gtd_kat', '=', 'ts_kategori_tests.id')->where('ts_grouptest_details.gtd_kode', $request->kode)->orderBy('gtd_seq')->get(['ts_grouptest_details.*', 'ts_kategori_tests.kat_nama']);

        $out = '<table class="table table-striped table-bordered table-sm" style="width:100%;">
                    <thead>
                        <tr nobr="true">
                            <th class="text-center" width="50px">#</th>
                            <th>Jenis Test</th>
                            <th class="text-right" width="90px">Durasi (m)</th>
                        </tr>
                    </thead>
                <tbody>';

        if ($details) {
            $no = 0;
            foreach ($details as $dt) {
                $out .= '<tr nobr="true">';
                $out .= '<td class="text-center">' . ++$no . '</td>';
                $out .= '<td class="text-left">' . $dt->kat_nama . '</td>';
                $out .= '<td class="text-right">
                            ' . $dt->gtd_times . '
                            <input type="hidden" name="seq[]" class="form-control form-control-sm" value="' . $dt->gtd_seq . '" readonly>
                            <input type="hidden" name="kode_soal[]" class="form-control form-control-sm" value="' . $dt->gtd_kat . '" readonly>
                            <input type="hidden" name="waktu[]" class="form-control form-control-sm" value="' . $dt->gtd_times . '" readonly>
                        </td>';
                $out .= '</tr>';
            }
        }

        $out .= '</tbody></table>';

        return response()->json([
            'tablelist' => $out
        ]);
    }

    public function getpesertatest(Request $request)
    {
        $txtcari = strtolower($request->txtcari);

        $peserta = User::orderBy('name')
            ->where('status', 'Y')
            ->where('is_admin', false)
            ->where(function ($query) use ($txtcari) {
                $query->where('name', 'ILIKE', '%' . $txtcari . '%')
                    ->orWhere('no_ktp', 'ILIKE', '%' . $txtcari . '%')
                    ->orWhere('id_karyawan', 'ILIKE', '%' . $txtcari . '%')
                    ->orWhere('email', 'ILIKE', '%' . $txtcari . '%');
            })
            ->whereIn('plant', UserHelper::checkPlantAccess())
            ->get();

        $out = '<table class="table table-hover table-bordered table-sm" style="width:99%;">
                    <tr nobr="true">
                        <th class="text-center" width="50px">#</th>
                        <th>Nama</th>
                        <th class="text-center" width="200px">No. Ktp</th>
                        <th class="text-center" width="150px">ID Karyawan</th>
                        <th width="250px">Email</th>
                        <th class="text-center" width="80px">Plant</th>
                    </tr>';

        if ($peserta) {
            $no = 0;
            foreach ($peserta as $dt) {



                $out .= '<tr nobr="true">';
                $out .= '<td class="text-center text-success">
                            <span class="fas fa-check" onClick="setUser(\'' . $dt->name . '\',\'' . $dt->no_ktp . '\',\'' . $dt->id_karyawan . '\',\''.$dt->email . '\');" style="cursor:pointer;"></span>
                        </td>';
                $out .= '<td class="text-left">' . $dt->name . '</td>';
                $out .= '<td class="text-center">' . $dt->no_ktp . '</td>';
                $out .= '<td class="text-center">' . $dt->id_karyawan . '</td>';
                $out .= '<td>' . $dt->email . '</td>';
                $out .= '<td class="text-center">' . $dt->plant . '</td>';
                $out .= '</tr>';
            }
        }
        $out .= '</table>';

        return response()->json([
            'pesertalist' => $out
        ]);
    }

    function tableresult($id, $table, $viewpdf = false)
    {

        $access_user = UserHelper::checkMenuAccess(str_replace('/{datatest}', '', Route::current()->uri()));

        $out = '';
        $out .= '<style>td,th{padding-left:3px;padding-right:3px;}table.adaborder{border-collapse:collapse;}table.adaborder th,table.adaborder td{border:1px solid black;}.textformat{mso-number-format:"\@";/*force text*/}</style>';

        $arrtabel_1 = array(
            'ts_jawab_soal1s',
            'ts_jawab_soal2s',
            'ts_jawab_soal4s',
            'ts_jawab_soal5s',
            'ts_jawab_soal8s',
            'ts_jawab_soal9s',
            'ts_jawab_soal10s',
            'ts_jawab_soal11s',
            'ts_jawab_soal14s',
            'ts_jawab_soal15s',
            'ts_jawab_soal16s',
            'ts_jawab_soal18s',
            'ts_jawab_soal19s',
            'ts_jawab_soal20s',
            'ts_jawab_soal21s',
            'ts_jawab_soal22s',
        );
        $arrtabel_3 = array('ts_jawab_soal3s');
        $arrtabel_6 = array('ts_jawab_soal6s');
        $arrtabel_7 = array('ts_jawab_soal7s');
        $arrtabel_12 = array('ts_jawab_soal12s');
        $arrtabel_13 = array('ts_jawab_soal13s');
        $arrtabel_17 = array('ts_jawab_soal17s');


        if (in_array($table, $arrtabel_1)) {

            $hasillist = DB::table($table)->where('id_detail', '=', $id)->orderBy('id')->get();
            $benar = DB::table($table)->where('id_detail', '=', $id)->whereColumn('kunci_jawaban', '=', 'jawaban')->get();

            $out .= '<table style="width:100%;">
                        <tr nobr="true">
                            <td style="width:7%;"><b>Benar</b></td>
                            <td colspan="3" style="width:93%;"><b>: ' . count($benar) . '</b></td>
                        </tr>
                        <tr nobr="true">
                            <td><b>Salah</b></td>
                            <td colspan="3"><b>: ' . (count($hasillist) - count($benar)) . '</b></td>
                        </tr>
                    </table>';

            $out .= '<br>';

            $out .= '<table class="adaborder" style="width:100%;">
                        <tr nobr="true" style="background-color:#ffbf00;">
                            <td style="width:7%;" align="center"><b>#</b></td>
                            <td style="width:43%;"><b>Jawaban</b></td>
                            <td style="width:43%;"><b>Kunci Jawaban</b></td>
                            <td style="width:7%;" align="center"><b>Hasil</b></td>
                        </tr>';
            $no = 0;
            foreach ($hasillist as $f) {

                $corect = $f->jawaban == $f->kunci_jawaban ? 'TRUE' : '<font style="color:red">FALSE</font>';
                $out .= '<tr nobr="true">
                            <td align="center">' . ++$no . '</td>
                            <td>' . $f->jawaban . '</td>
                            <td>' . $f->kunci_jawaban . '</td>
                            <td align="center">' . $corect . '</td>
                         </tr>';
            }

            $out .= '</table>';
        } else if (in_array($table, $arrtabel_3)) {

            $hasillist = DB::table($table)->where('id_detail', '=', $id)->orderBy('id')->get();
            $benar = DB::table($table)->where('id_detail', '=', $id)->whereColumn('kunci_jawaban1', '=', 'jawaban1')->whereColumn('kunci_jawaban2', '=', 'jawaban2')->get();


            $out .= '<table style="width:100%;">
                        <tr nobr="true">
                            <td style="width:7%;"><b>Benar</b></td>
                            <td colspan="3" style="width:93%;"><b>: ' . count($benar) . '</b></td>
                        </tr>
                        <tr nobr="true">
                            <td><b>Salah</b></td>
                            <td colspan="3"><b>: ' . (count($hasillist) - count($benar)) . '</b></td>
                        </tr>
                    </table>';

            $out .= '<br>';

            $out .= '<table class="adaborder" style="width:100%;">
                        <tr nobr="true" style="background-color:#ffbf00;">
                            <td style="width:8%;" align="center"><b>#</b></td>
                            <td style="width:21%;"><b>Jawaban 1</b></td>
                            <td style="width:21%;"><b>Jawaban 2</b></td>
                            <td style="width:21%;"><b>Kunci Jawaban 1</b></td>
                            <td style="width:21%;"><b>Kunci Jawaban 2</b></td>
                            <td style="width:8%;" align="center"><b>Hasil</b></td>
                        </tr>';

            $no = 0;
            foreach ($hasillist as $f) {

                $corect = ($f->jawaban1 == $f->kunci_jawaban1 && $f->jawaban2 == $f->kunci_jawaban2) ? 'TRUE' : '<font style="color:red">FALSE</font>';
                $out .= '<tr nobr="true">
                            <td align="center"><b>' . ++$no . '</b></td>
                            <td>' . $f->jawaban1 . '</td>
                            <td>' . $f->jawaban2 . '</td>
                            <td>' . $f->kunci_jawaban1 . '</td>
                            <td>' . $f->kunci_jawaban2 . '</td>
                            <td align="center">' . $corect . '</td>
                         </tr>';
            }

            $out .= '</table>';
        } else if (in_array($table, $arrtabel_6)) {

            $hasillist = DB::table($table)->where('id_detail', '=', $id)->orderBy('id_soal')->get();

            $out .= '<table class="adaborder" style="width:100%;">
                            <tr nobr="true" style="background-color:#ffbf00;">
                                <td style="width:8%;" align="center"><b>#</b></td>
                                <td style="width:4%;" align="center"><b>[P]</b></td>
                                <td style="width:42%;"><b>Jawaban [P]</b></td>
                                <td style="width:4%;" align="center"><b>[K]</b></td>
                                <td style="width:42%;"><b>Jawaban [K]</b></td>
                            </tr>';

            $no = 0;
            foreach ($hasillist as $f) {
                $out .= '<tr nobr="true">
                                <td align="center"><b>' . ++$no . '</b></td>
                                <td align="center">' . $f->seq_p . '</td>
                                <td>' . $f->jawaban_p . '</td>
                                <td align="center">' . $f->seq_k . '</td>
                                <td>' . $f->jawaban_k . '</td>
                             </tr>';
            }

            $out .= '</table>';
        } else if (in_array($table, $arrtabel_7)) {

            $no = 1;
            $arr_jawabs = array();
            $hasillist = DB::table($table)->where('id_detail', '=', $id)->orderBy('id')->get();
            foreach ($hasillist as $f) {
                $arr_jawabs[$no] = $f->opsi;
                $no++;
            }

            $category = DB::table('ts_soal7s_cats_subs')
                ->join('ts_soal7s_cats', 'ts_soal7s_cats_subs.s_group', '=', 'ts_soal7s_cats.c_kode')
                ->orderBy('ts_soal7s_cats_subs.s_group')
                ->orderBy('ts_soal7s_cats_subs.s_kode')
                ->get();

            $arr_groups = array();
            $arr_group_sub = array();
            foreach ($category as $g) {
                $arr_groups[$g->c_kode] = $g->c_nama;
                $arr_group_sub[$g->c_kode][$g->s_kode] = $g->s_nama;
            }



            $match = DB::table('ts_soal7s_matchs')
                ->orderBy('m_group')
                ->orderBy('m_child')
                ->orderBy('m_number')
                ->get();

            $arr_matchs = array();
            foreach ($match as $m) {
                $arr_matchs[$m->m_group][$m->m_child][$m->m_number] = $m->m_value;
            }


            $arr_scores = array();
            foreach ($arr_group_sub as $g => $a_sub) {
                foreach ($a_sub as $sgk => $sgn) {

                    $n2 = 1;
                    foreach ($arr_matchs[$g][$sgk] as $number => $val) {

                        if (!empty($arr_jawabs[$number]) && $arr_jawabs[$number] == $val) {
                            $arr_scores[$g][$sgk][$number] = 1;
                        }
                    }
                }
            }


            $out .= '<table class="adaborder" style="width:100%;">
                        <tr nobr="true" style="background-color:#ffb5b5;">
                            <td style="width:13%;"><b>CATEGORY</b></td>
                            <td style="width:22%;"><b>SUB CATEGORIES</b></td>
                            <td style="width:7%;" align="center"><b>SCORE</b></td>
                            <td style="width:58%;"><b>RESULT</b></td>
                        </tr>';

            if (!empty($arr_jawabs)) {
                foreach ($arr_group_sub as $gkode => $a_gsub) {


                    $out .= '<tr nobr="true">
                            <td colspan="4" style="background-color:#ffb5b5;" align="left">' . $arr_groups[$gkode] . '</td>
                         </tr>';


                    foreach ($a_gsub as $subkode => $subnama) {

                        if (!empty($arr_scores[$gkode][$subkode])) {
                            $ncore = count($arr_scores[$gkode][$subkode]);
                            $norma = DB::table('ts_soal7s_normas')
                                ->where('n_group', '=', $gkode)
                                ->where('n_child', '=', $subkode)
                                ->whereRaw('? BETWEEN n_range1 AND n_range2', [$ncore])
                                ->first();

                            if ($norma) {
                                $n_result = $norma->n_result;
                            } else {
                                $n_result = '??';
                            }

                        } else {
                            $ncore = 0;
                            $n_result = '??';
                        }


                        $out .= '<tr nobr="true">
                                    <td align="center">' . $subkode . '</td>
                                    <td>' . $subnama . '</td>
                                    <td align="center">' . $ncore . '</td>
                                    <td>' . $n_result . '</td>
                                </tr>';

                    }

                }
            } else {
                $out .= '<tr>
                            <td colspan="3">tidak ada data...</td> 
                        </tr>';
            }

            $out .= '</table>';
            $out .= '<br>';
            $out .= '<br>';


        } else if (in_array($table, $arrtabel_12)) {


            $getVal = UserHelper::ScoreMSDT($table, $id);
            $answer = $getVal['answer'];
            $MSDT = $getVal['MSDT'];
            $const = $getVal['const'];

            $out .= '<table class="adaborder" style="width:100%;">
                        <tr nobr="true" style="background-color:#fffd65;">
                            <td colspan="8"><b>Tabel Jawaban : </b></td>
                        </tr>';

            for ($nomor = 1; $nomor <= 64; $nomor++) {
                $pilihan = !empty($answer[$nomor]) ? $answer[$nomor] : '';
                if ((($nomor) % 8) == 1) {
                    $out .= '<tr nobr="true">';
                }
                $out .= '<td>
                            ' . $nomor . '. ' . $pilihan . '
                        </td>';
                if ((($nomor) % 8) == 0) {
                    $out .= '</tr>';
                }
            }

            // A
            $out .= '<tr nobr="true" style="background-color:#fffd65;">
                        <td colspan="8"><b>Jawaban [A] :</b></td>
                    </tr>';

            $out .= '<tr nobr="true" style="background-color:#fcd6b4">';
            for ($j = 1; $j <= 8; $j++):
                $out .= '<td>Baris ' . $j . ' = ' . $MSDT['A'][$j] . '</td>';
            endfor;
            $out .= '</tr>';

            // B
            $out .= '<tr nobr="true" style="background-color:#fffd65;">
                        <td colspan="8"><b>Jawaban [B] :</b></td>
                    </tr>';

            $out .= '<tr nobr="true" style="background-color:#c4d79b">';
            for ($j = 1; $j <= 8; $j++):
                $out .= '<td>Baris ' . $j . ' = ' . $MSDT['B'][$j] . '</td>';
            endfor;
            $out .= '</tr>';

            // Koreksi
            $out .= '<tr nobr="true" style="background-color:#fffd65;">
                        <td colspan="8"><b>Koreksi :</b></td>
                    </tr>';

            $out .= '<tr nobr="true" style="background-color:#b8cce4">';
            for ($j = 1; $j <= 8; $j++):
                $out .= '<td>Baris ' . $const[$j] . '</td>';
            endfor;
            $out .= '</tr>';



            // Jumlah
            $out .= '<tr nobr="true" style="background-color:#fffd65;">
                        <td colspan="8"><b>Jumlah :</b></td>
                    </tr>';

            $out .= '<tr nobr="true" style="background-color:#77def8">';
            for ($j = 1; $j <= 8; $j++):
                $out .= '<td>' . $MSDT['totalAB'][$j] . '</td>';
            endfor;
            $out .= '</tr>';



            for ($i = 1; $i <= 11; $i++):
                $out .= '<tr nobr="true">';
                for ($j = 1; $j <= 8; $j++):
                    if ($i == 1 && $j == 2):
                        $out .= '<td style="font-weight:bold;">TO</td>';
                    elseif ($i == 1 && $j == 4):
                        $out .= '<td style="font-weight:bold;">RO</td>';
                    elseif ($i == 1 && $j == 6):
                        $out .= '<td style="font-weight:bold;">E</td>';
                    elseif ($i == 1 && $j == 8):
                        $out .= '<td style="font-weight:bold;">O</td>';
                    elseif ($i == 2 && $j == 1):
                        $out .= '<td style="font-weight:bold;">Ds</td>';
                    elseif ($i == 3 && $j == 1):
                        $out .= '<td style="font-weight:bold;">Mi</td>';
                    elseif ($i == 4 && $j == 1):
                        $out .= '<td style="font-weight:bold;">Au</td>';
                    elseif ($i == 5 && $j == 1):
                        $out .= '<td style="font-weight:bold;">Co</td>';
                    elseif ($i == 6 && $j == 1):
                        $out .= '<td style="font-weight:bold;">Bu</td>';
                    elseif ($i == 7 && $j == 1):
                        $out .= '<td style="font-weight:bold;">Dv</td>';
                    elseif ($i == 8 && $j == 1):
                        $out .= '<td style="font-weight:bold;">Ba</td>';
                    elseif ($i == 9 && $j == 1):
                        $out .= '<td style="font-weight:bold;">E</td>';
                    elseif ($i == 2 && $j == 8):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['Ds'] . '</td>';
                    elseif ($i == 3 && $j == 4):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['Mi'] . '</td>';
                    elseif ($i == 4 && $j == 2):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['Au'] . '</td>';
                    elseif (($i == 5 && $j == 2) || ($i == 5) && ($j == 4)):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['Co'] . '</td>';
                    elseif (($i == 6) && ($j == 6)):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['Bu'] . '</td>';
                    elseif (($i == 7) && ($j == 4) || ($i == 7) && ($j == 6)):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['Dv'] . '</td>';
                    elseif (($i == 8) && ($j == 2) || ($i == 8) && ($j == 6)):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['Ba'] . '</td>';
                    elseif (($i == 9) && ($j == 2) || ($i == 9) && ($j == 4) || ($i == 9 && $j == 6)):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['EH'] . '</td>';
                    elseif (($i == 11) && ($j == 2)):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['TO'] . '</td>';
                    elseif (($i == 11) && ($j == 4)):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['RO'] . '</td>';
                    elseif (($i == 11) && ($j == 6)):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['E'] . '</td>';
                    elseif (($i == 11) && ($j == 8)):
                        $out .= '<td style="background-color:#dae1e0;font-weight:bold;">' . $MSDT['O'] . '</td>';
                    else:
                        $out .= '<td>&nbsp;</td>';
                    endif;
                endfor;
                $out .= "</tr>";
            endfor;

            $out .= '</table>';
        } else if (in_array($table, $arrtabel_13)) {

            $getVal = UserHelper::ScoreEPPS($table, $id);
            $out .= $getVal['arr_table'];

        } else if (in_array($table, $arrtabel_17)) {

            $hasillist = DB::table($table)->where('id_detail', '=', $id)->orderBy('id')->get();
            $score = DB::table($table)->where('id_detail', '=', $id)->sum('score');
            $out .= '<table style="width:100%;">
                        <tr nobr="true">
                            <td style="width:7%;"><b>Score</b></td>
                            <td colspan="3" style="width:93%;"><b>: <span id="lbl_score_ttl_atas_' . $id . '">' . $score . '</span></b></td>
                        </tr>
                    </table>';

            $out .= '<br>';

            if (!$viewpdf) {
                $widthsoal = '27%';
                $widthbutton = '7%';
            } else {
                $widthsoal = '34%';
            }

            $out .= '<table class="adaborder" style="width:100%;">
                        <tr nobr="true" style="background-color:#ffbf00;">
                            <td style="width:7%;" align="center"><b>#</b></td>
                            <td style="width:' . $widthsoal . ';"><b>Soal</b></td>
                            <td style="width:26%;"><b>Jawaban</b></td>
                            <td style="width:23%;"><b>Kunci Jawaban</b></td>
                            <td style="width:10%;" align="right"><b>Score</b></td>';

            if (!$viewpdf) {
                $out .= '<td style="width:' . $widthbutton . '%;" align="center"><b>Hasil</b></td>';
            }

            $out .= '</tr>';
            $no = 0;
            foreach ($hasillist as $f) {

                $out .= '<tr nobr="true">
                            <td align="center">' . ++$no . '</td>
                            <td>' . $f->soal . '</td>
                            <td>' . $f->jawaban . '</td>
                            <td>' . $f->kunci_jawaban . '</td>
                            <td align="right"><span id="' . $id . '_lbl_score_row_' . $f->id . '">' . $f->score . '</span></td>';
                if (!$viewpdf) {

                    if ($access_user->edit == 't') {
                        $out .= '<td align="center">
                                    <a class="btn btn-success btn-xs" type="button" href="javascript:void(0)" onClick="EditResume(\'' . $id . '\',\'Score\',\'' . $f->id . '\',\'' . $no . '\')">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                </td>';
                    }
                }

                $out .= '</tr>';
            }

            $out .= '<tr nobr="true" style="background-color:#ffbf00;">
                        <td colspan="4" align="right"><b>Total Score</b></td>
                        <td align="right"><b><span id="lbl_score_ttl_bawah_' . $id . '">' . $score . '</span></b></td>';
            if (!$viewpdf) {
                $out .= '<td align="center"></td>';
            }
            $out .= '</tr>';


            $out .= '</table>';
        } else {


            $out .= '<table class="table table-bordered table-hover table-sm">
                    <tr nobr="true" class="bg-warning">
                        <td style="width:50px;" class="text-center">Data tidak ditemukan.</td>
                    </tr>';
            $out .= '</table>';
        }

        return $out;
    }

    public function getresume(Request $request)
    {

        $detid = $request->detid;
        $jenis = $request->jenis;
        $urut = $request->urut;

        $res = Ts_test_detail::find($request->id);

        if ($jenis == 'Resume') {
            return response()->json([
                'id' => encrypt($res->id),
                'detid' => '',
                'resume' => $res->resume,
                'title' => $res->soal_info->kat_nama . ' #' . $jenis,
            ]);
        } else {

            $sc = DB::table($res->soal_info->kat_tabel_jawab)->where('id', '=', $detid)->first();
            return response()->json([
                'id' => encrypt($request->id),
                'detid' => encrypt($detid),
                'resume' => $sc->score,
                'title' => $res->soal_info->kat_nama . ' #' . $urut,
            ]);
        }

    }

    public function saveresume(Request $request)
    {
        $resume_id = decrypt($request->resume_id);
        $resume_detid = decrypt($request->resume_detid);
        $resume_type = $request->resume_type;
        $resume_txt = $request->resume_txt;


        $datas = Ts_test_detail::find($resume_id);

        if ($resume_type == 'Resume') {
            try {

                $datas->update([
                    'resume' => $resume_txt,
                ]);

                return response()->json([
                    'status' => 'success',
                    'id' => $resume_id,
                    'detid' => $resume_detid,
                    'type' => $resume_type,
                    'resume' => $resume_txt,
                    'message' => 'Resume telah di update.'
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan.'
                ]);
            }
        } else {

            try {

                $table_jawab = $datas->soal_info->kat_tabel_jawab;


                if (is_numeric($resume_txt)) {

                    DB::statement(
                        "UPDATE $table_jawab SET score=$resume_txt WHERE id=$resume_detid"
                    );
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Score yang di input tidak valid.'
                    ]);
                }


                $ttl_score = DB::table($table_jawab)->where('id_detail', '=', $resume_id)->sum('score');

                return response()->json([
                    'status' => 'success',
                    'id' => $resume_id,
                    'detid' => $resume_detid,
                    'type' => $resume_type,
                    'score' => $resume_txt,
                    'ttl_score' => $ttl_score,
                    'message' => 'Score telah di update.'
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan.'
                ]);
            }
        }
    }

    public function resettest(Request $request)
    {

        $id = decrypt($request->id);

        $datas = Ts_test_detail::find($id);
        $heads = Ts_test_header::find($datas->id_header);

        $ses_timer = date('Y-m-d H:i:s', strtotime("-" . $datas->waktu . " minutes", strtotime($heads->tgl_selesai)));

        if (strtotime(date('Y-m-d H:i:s')) > strtotime($ses_timer)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tanggal selesai sudah melebihi <br>Waktu saat ini + Durasi ( ' . $datas->waktu . 'm ) <br> ' . $ses_timer
            ]);
        } else {
            $table_jawab = $datas->soal_info->kat_tabel_jawab;
            DB::statement("DELETE FROM $table_jawab WHERE id_detail = $id;");
            try {

                $datas->update([
                    'start_at' => null,
                    'finish_at' => null,
                ]);

                return response()->json([
                    'id' => $id,
                    'status' => 'success',
                    'message' => 'Test Sudah direset.'
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan.'
                ]);
            }
        }
    }

    function check_test_start($id)
    {
        return Ts_test_detail::where('id_header', $id)->whereNotNull('start_at')->first();
    }

    public function cetakpdf($id)
    {

        $id = decrypt($id);
        $head = Ts_test_header::find($id);

        PDF::SetMargins(10, 10, 10);
        PDF::SetAutoPageBreak(TRUE, 8);
        PDF::SetFont('helvetica', '', 10);



        PDF::AddPage('L', 'A4');


        $out = '<table border="0" width="100%"  cellspacing="0" cellpadding="0" align="center" style="font-size:12px;">
                    <tr nobr="true" nobr="true">
                        <td align="center"><b>HASIL TEST</b></td>
                    </tr>
                    <tr nobr="true" nobr="true">
                        <td align="center"><hr></td>
                    </tr>';
        $out .= '</table>';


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


        $out .= '<table border="1" width="100%"  cellspacing="0" cellpadding="3">
                    <tr nobr="true"  nobr="true">
                        <td width="5%" align="center"><b>#</b></td>
                        <td width="25%" align="left"><b>Nama Test</b></td>
                        <td width="10%" align="center"><b>Durasi</b></td>
                        <td width="10%" align="center"><b>Selesai</b></td>
                        <td width="12%" align="center"><b>Jawaban Benar</b></td>
                        <td width="10%" align="right"><b>Score</b></td>
                        <td width="28%" align="left"><b>Resume</b></td>
                    </tr>';

        $dettest = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();
        if ($dettest) {

            $no = 0;
            foreach ($dettest as $det) {

                $benarsalah = '-';
                $score = '-';

                if ($det->soal_info->kat_scoring_type == 'MSDT') {
                    $gethelp = UserHelper::ScoreMSDT($det->soal_info->kat_tabel_jawab, $det->id);
                    $score = $gethelp['score'];
                } elseif ($det->soal_info->kat_scoring_type == 'BENARSALAH') {
                    $gethelp = UserHelper::ScoreBenarSalah($det->soal_info->kat_tabel_jawab, $det->id, 1);
                    $benarsalah = $gethelp['benarsalah'];
                    $score = $gethelp['score'];
                } elseif ($det->soal_info->kat_scoring_type == 'BENARSALAH2') {
                    $gethelp = UserHelper::ScoreBenarSalah($det->soal_info->kat_tabel_jawab, $det->id, 2);
                    $benarsalah = $gethelp['benarsalah'];
                    $score = $gethelp['score'];
                } elseif ($det->soal_info->kat_scoring_type == 'SUMSCORE') {
                    $gethelp = UserHelper::ScoreSummary($det->soal_info->kat_tabel_jawab, $det->id);
                    $score = $gethelp['score'];
                }

                $selesai = UserHelper::checkDurasi($det->start_at, $det->finish_at);

                $out .= '<tr nobr="true" nobr="true">';
                $out .= '<td align="center">' . ++$no . '</td>';
                $out .= '<td>' . $det->soal_info->kat_nama . '</td>';
                $out .= '<td align="center">' . $det->waktu . 'm</td>';
                $out .= '<td align="center">' . $selesai . '</td>';
                $out .= '<td align="center">' . $benarsalah . '</td>';
                $out .= '<td align="right">' . $score . '</td>';
                $out .= '<td>' . $det->resume . '</td>';

                $out .= '</tr>';
            }
        }
        $out .= '</table>';
        PDF::writeHTML($out, true, false, true, false, '');


        if ($dettest) {

            $no = 0;
            foreach ($dettest as $det2) {

                PDF::AddPage('L', 'A4');

                $selesai = UserHelper::checkDurasi($det2->start_at, $det2->finish_at);

                $start_at = !empty($det2->start_at) ? date('d-m-Y H:i', strtotime($det2->start_at)) : '';
                $finish_at = !empty($det2->finish_at) ? date('d-m-Y H:i', strtotime($det2->finish_at)) : '';

                $out = '<table border="0" width="100%"  cellspacing="0" cellpadding="0" align="center" style="font-size:12px;">
                            <tr nobr="true" nobr="true">
                                <td align="left"><b>' . ++$no . '. ' . $det2->soal_info->kat_nama . '</b></td>
                            </tr>
                            <tr nobr="true" nobr="true">
                                <td align="center"><hr></td>
                            </tr>';
                $out .= '</table>';

                $out .= '<table border="0" width="100%"  cellspacing="0" cellpadding="3">
                            <tr nobr="true" nobr="true">
                                <td width="10%" align="left"><b>Mulai</b></td>
                                <td width="70%" align="left"><b>:</b> ' . $start_at . '</td>
                                <td width="10%" align="left"><b>Waktu</b></td>
                                <td width="10%" align="left"><b>:</b> ' . $det2->waktu . 'm</td>
                            </tr>

                            <tr nobr="true" nobr="true">
                                <td align="left"><b>Selesai</b></td>
                                <td align="left"><b>:</b> ' . $finish_at . '</td>
                                <td align="left"><b>Durasi</b></td>
                                <td align="left"><b>:</b> ' . $selesai . '</td>
                            </tr>

                            <tr nobr="true" nobr="true">
                                <td align="left"><b>Resume</b></td>
                                <td align="left" colspan="3"><b>:</b> ' . $det2->resume . '</td>
                            </tr>
                        </table>';

                $out .= '<br>';
                $out .= '<br>';

                $out .= $this->tableresult($det2->id, $det2->soal_info->kat_tabel_jawab, true);


                PDF::writeHTML($out, true, false, true, false, '');


            }
        }




        PDF::Output('Report Test - ' . $head->user->name . '.pdf', 'I');
    }

    
    function exportExcel($id){


         $head = Ts_test_header::find($id);

        header("Content-type: application/x-msexcel"); 
	    header('Content-Disposition: attachment; filename="'.$head->user->name.'.xls"');



        $out = '<table border="0" width="100%"  cellspacing="0" cellpadding="0" align="center" style="font-size:12px;">
                    <tr nobr="true" nobr="true">
                        <td align="center"><b>HASIL TEST</b></td>
                    </tr>
                    <tr nobr="true" nobr="true">
                        <td align="center"><hr></td>
                    </tr>';
        $out .= '</table>';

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


        $out .= '<table border="1" width="100%"  cellspacing="0" cellpadding="3">
                    <tr nobr="true"  nobr="true">
                        <td width="5%" align="center"><b>#</b></td>
                        <td width="25%" align="left"><b>Nama Test</b></td>
                        <td width="10%" align="center"><b>Durasi</b></td>
                        <td width="10%" align="center"><b>Selesai</b></td>
                        <td width="12%" align="center"><b>Jawaban Benar</b></td>
                        <td width="10%" align="right"><b>Score</b></td>
                        <td width="28%" align="left"><b>Resume</b></td>
                    </tr>';

        $dettest = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();
        if ($dettest) {

            $no = 0;
            foreach ($dettest as $det) {

                $benarsalah = '-';
                $score = '-';

                if ($det->soal_info->kat_scoring_type == 'MSDT') {
                    $gethelp = UserHelper::ScoreMSDT($det->soal_info->kat_tabel_jawab, $det->id);
                    $score = $gethelp['score'];
                } elseif ($det->soal_info->kat_scoring_type == 'BENARSALAH') {
                    $gethelp = UserHelper::ScoreBenarSalah($det->soal_info->kat_tabel_jawab, $det->id, 1);
                    $benarsalah = $gethelp['benarsalah'];
                    $score = $gethelp['score'];
                } elseif ($det->soal_info->kat_scoring_type == 'BENARSALAH2') {
                    $gethelp = UserHelper::ScoreBenarSalah($det->soal_info->kat_tabel_jawab, $det->id, 2);
                    $benarsalah = $gethelp['benarsalah'];
                    $score = $gethelp['score'];
                } elseif ($det->soal_info->kat_scoring_type == 'SUMSCORE') {
                    $gethelp = UserHelper::ScoreSummary($det->soal_info->kat_tabel_jawab, $det->id);
                    $score = $gethelp['score'];
                }

                $selesai = UserHelper::checkDurasi($det->start_at, $det->finish_at);

                $out .= '<tr nobr="true" nobr="true">';
                $out .= '<td align="center">' . ++$no . '</td>';
                $out .= '<td>' . $det->soal_info->kat_nama . '</td>';
                $out .= '<td align="center">' . $det->waktu . 'm</td>';
                $out .= '<td align="center">' . $selesai . '</td>';
                $out .= '<td align="center" class="str">' . $benarsalah . '</td>';
                $out .= '<td align="right">' . $score . '</td>';
                $out .= '<td>' . $det->resume . '</td>';

                $out .= '</tr>';
            }
        }
        $out .= '</table>';


        if ($dettest) {

            $no = 0;
            foreach ($dettest as $det2) {

                $selesai = UserHelper::checkDurasi($det2->start_at, $det2->finish_at);

                $start_at = !empty($det2->start_at) ? date('d-m-Y H:i', strtotime($det2->start_at)) : '';
                $finish_at = !empty($det2->finish_at) ? date('d-m-Y H:i', strtotime($det2->finish_at)) : '';

                $out .= '<table border="0" width="100%"  cellspacing="0" cellpadding="0" align="center" style="font-size:12px;">
                            <tr nobr="true" nobr="true">
                                <td align="left"><b>' . ++$no . '. ' . $det2->soal_info->kat_nama . '</b></td>
                            </tr>
                            <tr nobr="true" nobr="true">
                                <td align="center"><hr></td>
                            </tr>';
                $out .= '</table>';

                $out .= '<table border="0" width="100%"  cellspacing="0" cellpadding="3">
                            <tr nobr="true" nobr="true">
                                <td width="10%" align="left"><b>Mulai</b></td>
                                <td width="70%" align="left"><b>:</b> ' . $start_at . '</td>
                                <td width="10%" align="left"><b>Waktu</b></td>
                                <td width="10%" align="left"><b>:</b> ' . $det2->waktu . 'm</td>
                            </tr>

                            <tr nobr="true" nobr="true">
                                <td align="left"><b>Selesai</b></td>
                                <td align="left"><b>:</b> ' . $finish_at . '</td>
                                <td align="left"><b>Durasi</b></td>
                                <td align="left"><b>:</b> ' . $selesai . '</td>
                            </tr>

                            <tr nobr="true" nobr="true">
                                <td align="left"><b>Resume</b></td>
                                <td align="left" colspan="3"><b>:</b> ' . $det2->resume . '</td>
                            </tr>
                        </table>';

                $out .= '<br>';
                $out .= '<br>';

                $out .= $this->tableresult($det2->id, $det2->soal_info->kat_tabel_jawab, true);
            }
        }

        echo $out;
    }

    public function exportExcelOld($id){

        $head = Ts_test_header::find($id);

        $spreadsheet = new Spreadsheet();
        $activeWorksheet = $spreadsheet->getActiveSheet();

        $activeWorksheet->getColumnDimension('A')->setWidth("5");
        $activeWorksheet->getColumnDimension('B')->setWidth("15");
        $activeWorksheet->getColumnDimension('C')->setWidth("10");
        $activeWorksheet->getColumnDimension('D')->setWidth("20");
        $activeWorksheet->getColumnDimension('E')->setWidth("20");
        $activeWorksheet->getColumnDimension('F')->setWidth("20");
        $activeWorksheet->getColumnDimension('G')->setWidth("10");
        $activeWorksheet->getColumnDimension('H')->setWidth("20");
        $activeWorksheet->getColumnDimension('I')->setWidth("20");
        
        $styleArrayFirstRow = [
            'font' => [
                'bold' => true,
            ]
        ];

        $borderStyleHead = [
            'font' => [
                'bold' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' =>  \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                ]
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ]

        ];

        $borderStyle = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' =>  \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                    ]
                ]

        ];

        $activeWorksheet->mergeCells('A1:I1');
        $activeWorksheet->mergeCells('A2:B2');
        $activeWorksheet->mergeCells('A3:B3');
        $activeWorksheet->mergeCells('A4:B4');
        $activeWorksheet->mergeCells('A5:B5');
        $activeWorksheet->getStyle('A1')->getAlignment()->setHorizontal('center');        
        $activeWorksheet->setCellValue('A1', 'Hasil test');

        $activeWorksheet->getStyle('A1:A5')->applyFromArray($styleArrayFirstRow);
        $activeWorksheet->getStyle('B1:B5')->applyFromArray($styleArrayFirstRow);
        $activeWorksheet->getStyle('C1:C5')->applyFromArray($styleArrayFirstRow);
        $activeWorksheet->getStyle('E1:E5')->applyFromArray($styleArrayFirstRow);
        $activeWorksheet->getStyle('F1:F6')->applyFromArray($styleArrayFirstRow);
        $activeWorksheet->getStyle('G1:G6')->applyFromArray($styleArrayFirstRow);

        $activeWorksheet->setCellValue('A2', 'Nama Lengkap');
        $activeWorksheet->setCellValue('A3', 'No KTP');
        $activeWorksheet->setCellValue('A4', 'ID Karyawan');
        $activeWorksheet->setCellValue('A5', 'Jenis Kelamin');

        $activeWorksheet->setCellValue('C2', ' : ');
        $activeWorksheet->setCellValue('C3', ' : ');
        $activeWorksheet->setCellValue('C4', ' : ');
        $activeWorksheet->setCellValue('C5', ' : ');

        $activeWorksheet->setCellValue('D2', $head->user->name);
        $activeWorksheet->getCell('D3')->setValueExplicit($head->user->no_ktp, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
        $activeWorksheet->getCell('D4')->setValueExplicit($head->user->id_karyawan, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING2);
        $activeWorksheet->setCellValue('D5', $head->user->jns_kelamin == 'L' ? 'Laki-laki' : 'Perempuan');

        $activeWorksheet->setCellValue('F2', 'Level Jabatan');
        $activeWorksheet->setCellValue('F3', 'Group Test');
        $activeWorksheet->setCellValue('F4', 'Tgl Mulai');
        $activeWorksheet->setCellValue('F5', 'Tgl Selesai');
        $activeWorksheet->setCellValue('F6', 'Keterangan');

        $activeWorksheet->setCellValue('G2', ' : ');
        $activeWorksheet->setCellValue('G3', ' : ');
        $activeWorksheet->setCellValue('G4', ' : ');
        $activeWorksheet->setCellValue('G5', ' : ');
        $activeWorksheet->setCellValue('G6', ' : ');

        $activeWorksheet->setCellValue('H2', $head->level_jabatan->lvl_nama);
        $activeWorksheet->setCellValue('H3', $head->group_test->gth_nama);
        $activeWorksheet->setCellValue('H4', $head->tgl_mulai);
        $activeWorksheet->setCellValue('H5', $head->tgl_selesai);
        $activeWorksheet->setCellValue('H6', $head->keterangan);

        $activeWorksheet->getStyle('A8')->getAlignment()->setHorizontal('center');
        $activeWorksheet->mergeCells('B8:C8');
        $activeWorksheet->mergeCells('F8:G8');
        $activeWorksheet->setCellValue('A8', 'No');
        $activeWorksheet->setCellValue('B8', 'Nama Test');
        $activeWorksheet->setCellValue('D8', 'Durasi');
        $activeWorksheet->setCellValue('E8', 'Selesai');
        $activeWorksheet->setCellValue('F8', 'Jawaban Benar');
        $activeWorksheet->setCellValue('H8', 'Score');
        $activeWorksheet->setCellValue('I8', 'Resume');
        
        foreach(range('A','I') as $v){
            $activeWorksheet->getStyle($v.'8')->applyFromArray($borderStyleHead);
        }
        
        $dettest = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();
        $arrtabel_1 = array(
            'ts_jawab_soal1s',
            'ts_jawab_soal2s',
            'ts_jawab_soal4s',
            'ts_jawab_soal5s',
            'ts_jawab_soal8s',
            'ts_jawab_soal9s',
            'ts_jawab_soal10s',
            'ts_jawab_soal11s',
            'ts_jawab_soal14s',
            'ts_jawab_soal15s',
            'ts_jawab_soal16s',
            'ts_jawab_soal18s',
            'ts_jawab_soal19s',
            'ts_jawab_soal20s',
            'ts_jawab_soal21s',
            'ts_jawab_soal22s',
        );
        $arrtabel_3 = array('ts_jawab_soal3s');
        $arrtabel_6 = array('ts_jawab_soal6s');
        $arrtabel_7 = array('ts_jawab_soal7s');
        $arrtabel_12 = array('ts_jawab_soal12s');
        $arrtabel_13 = array('ts_jawab_soal13s');
        $arrtabel_17 = array('ts_jawab_soal17s');

        $cellTest = 9;
        $no =1;
        foreach ($dettest as $key) {
            $activeWorksheet->mergeCells('B'.$cellTest.':C'.$cellTest);
            $activeWorksheet->mergeCells('F'.$cellTest.':G'.$cellTest);

            $benarsalah = '-';
            $score = '-';

            if ($key->soal_info->kat_scoring_type == 'MSDT') {
                $gethelp = UserHelper::ScoreMSDT($key->soal_info->kat_tabel_jawab, $key->id);
                $score = $gethelp['score'];
            } elseif ($key->soal_info->kat_scoring_type == 'BENARSALAH') {
                $gethelp = UserHelper::ScoreBenarSalah($key->soal_info->kat_tabel_jawab, $key->id, 1);
                $benarsalah = $gethelp['benarsalah'];
                $score = $gethelp['score'];
            } elseif ($key->soal_info->kat_scoring_type == 'BENARSALAH2') {
                $gethelp = UserHelper::ScoreBenarSalah($key->soal_info->kat_tabel_jawab, $key->id, 2);
                $benarsalah = $gethelp['benarsalah'];
                $score = $gethelp['score'];
            } elseif ($key->soal_info->kat_scoring_type == 'SUMSCORE') {
                $gethelp = UserHelper::ScoreSummary($key->soal_info->kat_tabel_jawab, $key->id);
                $score = $gethelp['score'];
            }

            $selesai = UserHelper::checkDurasi($key->start_at, $key->finish_at);

            $activeWorksheet->setCellValue('A'.$cellTest, $no++);
            $activeWorksheet->setCellValue('B'.$cellTest, $key->soal_info->kat_nama);
            $activeWorksheet->setCellValue('D'.$cellTest, $key->waktu);
            $activeWorksheet->setCellValue('E'.$cellTest, $selesai);
            $activeWorksheet->setCellValue('F'.$cellTest, $benarsalah);
            $activeWorksheet->setCellValue('H'.$cellTest, $score);
            $activeWorksheet->setCellValue('I'.$cellTest, $key->resume);

            foreach(range('A','I') as $v){
                $activeWorksheet->getStyle($v.$cellTest)->applyFromArray($borderStyle);
            }
            
            $cellTest++;
        }
        $table = null;
        foreach ($dettest as $key) {
            $activeWorksheet->getStyle('A1:A5')->applyFromArray($styleArrayFirstRow);
            $activeWorksheet->mergeCells('A'.$cellTest + 2 .':I'.$cellTest + 2 );
            $activeWorksheet->getStyle('A'.$cellTest + 2)->getAlignment()->setHorizontal('center');        
            $activeWorksheet->getStyle('A'.$cellTest + 2 .':A'.$cellTest + 2)->applyFromArray($styleArrayFirstRow);
            $activeWorksheet->setCellValue('A'.$cellTest + 2, $key->soal_info->kat_nama);
            $activeWorksheet->getStyle('A'.$cellTest + 2)->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);

            $table = $key->soal_info->kat_tabel_jawab;
            if (in_array($table, $arrtabel_1)) {
    
                $hasillist = DB::table($table)->where('id_detail', $key->id)->orderBy('id')->get();
                $benar = DB::table($table)->where('id_detail', $key->id)->whereColumn('kunci_jawaban', '=', 'jawaban')->get();
                
                $activeWorksheet->setCellValue('B'.$cellTest+3, 'Benar');
                $activeWorksheet->setCellValue('C'.$cellTest+3, count($benar));
                $activeWorksheet->setCellValue('B'.$cellTest+4, 'Salah');
                $activeWorksheet->setCellValue('C'.$cellTest+4, count($hasillist) - count($benar));

                $activeWorksheet->setCellValue('A'.$cellTest+5, 'No');                
                $activeWorksheet->mergeCells('B'.$cellTest + 5 .':E'.$cellTest + 5 );
                $activeWorksheet->setCellValue('B'.$cellTest+5, 'Jawaban');
                $activeWorksheet->mergeCells('F'.$cellTest + 5 .':H'.$cellTest + 5 );
                $activeWorksheet->setCellValue('F'.$cellTest+5, 'Kunci Jawaban');
                $activeWorksheet->setCellValue('I'.$cellTest+5, 'Hasil');
                
                foreach(range('A','I') as $v){
                    $activeWorksheet->getStyle($v.$cellTest+5)->applyFromArray($borderStyle);
                }

                $no = 0;
                foreach ($hasillist as $f) {

                    $activeWorksheet->mergeCells('B'.$cellTest + 6 .':E'.$cellTest + 6 );
                    $activeWorksheet->mergeCells('F'.$cellTest + 6 .':H'.$cellTest + 6 );
                    $corect = $f->jawaban == $f->kunci_jawaban ? 'TRUE' : 'FALSE';
                    $activeWorksheet->setCellValue('A'.$cellTest+6, ++$no);
                    $activeWorksheet->setCellValue('B'.$cellTest+6, $f->jawaban);
                    $activeWorksheet->setCellValue('F'.$cellTest+6, $f->kunci_jawaban);
                    $activeWorksheet->setCellValue('I'.$cellTest+6, $corect);
                    foreach(range('A','I') as $v){
                        $activeWorksheet->getStyle($v.$cellTest+6)->applyFromArray($borderStyle);
                    }
                    $cellTest++;
                }

                $cellTest++;
            } 
            else if (in_array($table, $arrtabel_3)) {
    
                $hasillist = DB::table($table)->where('id_detail', '=', $key->id)->orderBy('id')->get();
                $benar = DB::table($table)->where('id_detail', '=', $key->id)->whereColumn('kunci_jawaban1', '=', 'jawaban1')->whereColumn('kunci_jawaban2', '=', 'jawaban2')->get();
    
                $activeWorksheet->setCellValue('B'.$cellTest+3, 'Benar');
                $activeWorksheet->setCellValue('C'.$cellTest+3, count($benar));
                $activeWorksheet->setCellValue('B'.$cellTest+4, 'Salah');
                $activeWorksheet->setCellValue('C'.$cellTest+4, count($hasillist) - count($benar));

                $activeWorksheet->setCellValue('A'.$cellTest+5, 'No');                
                $activeWorksheet->mergeCells('B'.$cellTest + 5 .':D'.$cellTest + 5 );
                $activeWorksheet->setCellValue('B'.$cellTest+5, 'Jawaban 1');
                $activeWorksheet->setCellValue('E'.$cellTest+5, 'Jawaban 2');
                $activeWorksheet->mergeCells('F'.$cellTest + 5 .':G'.$cellTest + 5 );
                $activeWorksheet->setCellValue('F'.$cellTest+5, 'Kunci Jawaban 1');
                $activeWorksheet->setCellValue('H'.$cellTest+5, 'Kunci Jawaban 2');
                $activeWorksheet->setCellValue('I'.$cellTest+5, 'Hasil');
                foreach(range('A','I') as $v){
                    $activeWorksheet->getStyle($v.$cellTest+5)->applyFromArray($borderStyle);
                }
    
                $no = 0;
                foreach ($hasillist as $f) {
    
                    $corect = ($f->jawaban1 == $f->kunci_jawaban1 && $f->jawaban2 == $f->kunci_jawaban2) ? 'TRUE' : 'FALSE';

                    
                    $activeWorksheet->setCellValue('A'.$cellTest+6, ++$no);                
                    $activeWorksheet->mergeCells('B'.$cellTest + 6 .':D'.$cellTest + 6 );
                    $activeWorksheet->setCellValue('B'.$cellTest+6, $f->jawaban1);
                    $activeWorksheet->setCellValue('E'.$cellTest+6, $f->jawaban2);
                    $activeWorksheet->mergeCells('F'.$cellTest + 6 .':G'.$cellTest + 6 );
                    $activeWorksheet->setCellValue('F'.$cellTest+6, $f->kunci_jawaban1);
                    $activeWorksheet->setCellValue('H'.$cellTest+6, $f->kunci_jawaban2);
                    $activeWorksheet->setCellValue('I'.$cellTest+6, $corect);
                    foreach(range('A','I') as $v){
                        $activeWorksheet->getStyle($v.$cellTest+6)->applyFromArray($borderStyle);
                    }
                    $cellTest++;
                }
                $cellTest++;
    
            } 
            else if (in_array($table, $arrtabel_6)) {
    
                $cellTest = $cellTest - 2;
                $hasillist = DB::table($table)->where('id_detail', '=', $key->id)->orderBy('id_soal')->get();

                
                $activeWorksheet->setCellValue('A'.$cellTest+5, 'No');                
                $activeWorksheet->mergeCells('B'.$cellTest + 5 .':C'.$cellTest + 5 );
                $activeWorksheet->setCellValue('B'.$cellTest+5, '[P]');
                $activeWorksheet->mergeCells('D'.$cellTest + 5 .':E'.$cellTest + 5 );
                $activeWorksheet->setCellValue('D'.$cellTest+5, 'Jawaban [P]');
                $activeWorksheet->mergeCells('F'.$cellTest + 5 .':G'.$cellTest + 5 );
                $activeWorksheet->setCellValue('F'.$cellTest+5, '[K]');
                $activeWorksheet->mergeCells('H'.$cellTest + 5 .':I'.$cellTest + 5 );
                $activeWorksheet->setCellValue('H'.$cellTest+5, 'Jawaban [K]');
                foreach(range('A','I') as $v){
                    $activeWorksheet->getStyle($v.$cellTest+5)->applyFromArray($borderStyle);
                }
    
                $no = 0;
                foreach ($hasillist as $f) {
                    
                    foreach(range('A','I') as $v){
                        $activeWorksheet->getStyle($v.$cellTest+6)->applyFromArray($borderStyle);
                    }
                    $activeWorksheet->setCellValue('A'.$cellTest+6, ++$no);                
                    $activeWorksheet->mergeCells('B'.$cellTest + 6 .':C'.$cellTest + 6 );
                    $activeWorksheet->setCellValue('B'.$cellTest+6, $f->seq_p);
                    $activeWorksheet->mergeCells('D'.$cellTest + 6 .':E'.$cellTest + 6 );
                    $activeWorksheet->setCellValue('D'.$cellTest+6, $f->jawaban_p);
                    $activeWorksheet->mergeCells('F'.$cellTest + 6 .':G'.$cellTest + 6 );
                    $activeWorksheet->setCellValue('F'.$cellTest+6, $f->seq_k);
                    $activeWorksheet->mergeCells('H'.$cellTest + 6 .':I'.$cellTest + 6 );
                    $activeWorksheet->setCellValue('H'.$cellTest+6, $f->jawaban_k);
                    $cellTest++;
                }
                $cellTest++;
            } 
            else if (in_array($table, $arrtabel_12)) {
    
                $cellTest = $cellTest - 2;
    
                $getVal = UserHelper::ScoreMSDT($table, $key->id);
                
                $answer = $getVal['answer'];
                $MSDT = $getVal['MSDT'];
                $const = $getVal['const'];
                 
                $activeWorksheet->setCellValue('B'.$cellTest+5, 'Tabel Jawaban :');
                $activeWorksheet->mergeCells('B'.$cellTest + 5 .':I'.$cellTest + 5 );
                foreach(range('B','I') as $v){
                    $activeWorksheet->getStyle($v.$cellTest+5)->applyFromArray($borderStyle);
                }
    
                $chr = 66;
                for ($nomor = 1; $nomor <= 64; $nomor++) {
                    $pilihan = !empty($answer[$nomor]) ? $answer[$nomor] : '';
                    $activeWorksheet->getStyle(chr($chr).$cellTest + 6)->applyFromArray($borderStyle);
                    $activeWorksheet->setCellValue(chr($chr).$cellTest+6, $nomor . '. ' . $pilihan); 
                    $chr++;
                    if ((($nomor) % 8) == 0) {
                        $chr = 66;
                        $cellTest++;
                    }
                }


                //A
                $activeWorksheet->setCellValue('B'.$cellTest + 6, 'Jawaban [A] :');
                $activeWorksheet->mergeCells('B'.$cellTest + 6 .':I'.$cellTest + 6 );
                foreach(range('B','I') as $v){
                    $activeWorksheet->getStyle($v.$cellTest+6)->applyFromArray($borderStyle);
                }
                
                $chr = 66;
                for ($j = 1; $j <= 8; $j++):
                    $activeWorksheet->getStyle(chr($chr).$cellTest + 7)->applyFromArray($borderStyle);
                    $activeWorksheet->setCellValue(chr($chr).$cellTest + 7, 'Baris ' . $j . ' = ' . $MSDT['A'][$j] );
                    $chr++;
                endfor;
    
                // B
                $activeWorksheet->setCellValue('B'.$cellTest + 8, 'Jawaban [B] :');
                $activeWorksheet->mergeCells('B'.$cellTest + 8 .':I'.$cellTest + 8 );
                foreach(range('B','I') as $v){
                    $activeWorksheet->getStyle($v.$cellTest+8)->applyFromArray($borderStyle);
                }
                
                $chr = 66;
                for ($j = 1; $j <= 8; $j++):
                    $activeWorksheet->getStyle(chr($chr).$cellTest + 9)->applyFromArray($borderStyle);
                    $activeWorksheet->setCellValue(chr($chr).$cellTest + 9, 'Baris ' . $j . ' = ' . $MSDT['B'][$j] );
                    $chr++;
                endfor;
    
                // Koreksi
                $activeWorksheet->setCellValue('B'.$cellTest + 10, 'Koreksi :');
                $activeWorksheet->mergeCells('B'.$cellTest + 10 .':I'.$cellTest + 10 );
                foreach(range('B','I') as $v){
                    $activeWorksheet->getStyle($v.$cellTest+10)->applyFromArray($borderStyle);
                }
                $chr = 66;
                for ($j = 1; $j <= 8; $j++):
                    $activeWorksheet->getStyle(chr($chr).$cellTest + 11)->applyFromArray($borderStyle);
                    $activeWorksheet->setCellValue(chr($chr).$cellTest + 11, 'Baris ' . $const[$j] );
                    $chr++;
                endfor;    
    
                // Jumlah
                $activeWorksheet->setCellValue('B'.$cellTest + 12, 'Jumlah :');
                $activeWorksheet->mergeCells('B'.$cellTest + 12 .':I'.$cellTest + 12 );
                foreach(range('B','I') as $v){
                    $activeWorksheet->getStyle($v.$cellTest+12)->applyFromArray($borderStyle);
                }
                $chr = 66;
                for ($j = 1; $j <= 8; $j++):
                    $activeWorksheet->getStyle(chr($chr).$cellTest + 13)->applyFromArray($borderStyle);
                    $activeWorksheet->setCellValue(chr($chr).$cellTest + 13, $MSDT['totalAB'][$j] );
                    $chr++;
                endfor;
        
        
        
                for ($i = 1; $i <= 11; $i++):
                    $chr = 66;
                    for ($j = 1; $j <= 8; $j++):
                        $activeWorksheet->getStyle(chr($chr).$cellTest + 14)->applyFromArray($borderStyle);
                        if ($i == 1 && $j == 2):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'TO' );
                        elseif ($i == 1 && $j == 4):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'RO' );
                        elseif ($i == 1 && $j == 6):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'E' );
                        elseif ($i == 1 && $j == 8):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'O' );
                        elseif ($i == 2 && $j == 1):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'DS' );
                        elseif ($i == 3 && $j == 1):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'Mi' );
                        elseif ($i == 4 && $j == 1):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'Au' );
                        elseif ($i == 5 && $j == 1):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'Co' );
                        elseif ($i == 6 && $j == 1):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'Bu' );
                        elseif ($i == 7 && $j == 1):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'Dv' );
                        elseif ($i == 8 && $j == 1):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'Ba' );
                        elseif ($i == 9 && $j == 1):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, 'E' );
                        elseif ($i == 2 && $j == 8):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['Ds'] );
                        elseif ($i == 3 && $j == 4):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['Mi'] );
                        elseif ($i == 4 && $j == 2):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['Au'] );
                        elseif (($i == 5 && $j == 2) || ($i == 5) && ($j == 4)):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['Co'] );
                        elseif (($i == 6) && ($j == 6)):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['Bu'] );
                        elseif (($i == 7) && ($j == 4) || ($i == 7) && ($j == 6)):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['Dv'] );
                        elseif (($i == 8) && ($j == 2) || ($i == 8) && ($j == 6)):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['Ba'] );
                        elseif (($i == 9) && ($j == 2) || ($i == 9) && ($j == 4) || ($i == 9 && $j == 6)):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['EH'] );
                        elseif (($i == 11) && ($j == 2)):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['TO'] );
                        elseif (($i == 11) && ($j == 4)):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['RO'] );
                        elseif (($i == 11) && ($j == 6)):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['E'] );
                        elseif (($i == 11) && ($j == 8)):
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, $MSDT['O'] );
                        else:
                            $activeWorksheet->setCellValue(chr($chr).$cellTest + 14, '' );
                        endif;
                        $chr++;
                    endfor;
                    $cellTest++;
                endfor;
        
                $cellTest = $cellTest + 8;
                $cellTest++;
            } 
            else if (in_array($table, $arrtabel_13)) {
    
                $data = UserHelper::get_data_EPPS($table, $key->id);
                
                $users = DB::table('ts_test_details')
                ->select('users.jns_kelamin')
                ->leftJoin('ts_test_headers', 'ts_test_details.id_header', 'ts_test_headers.id')
                ->leftJoin('users', 'ts_test_headers.no_ktp', 'users.no_ktp')
                ->where('ts_test_details.id', $key->id)
                ->first();

                $chr = 66;
                foreach ($data['arr_table'] as $key => $a) {
                    $activeWorksheet->setCellValue(chr($chr).$cellTest+5, $key);
                    $chr++;
                }
                foreach ($data['arr_res'] as $res) {
                    $activeWorksheet->setCellValue(chr($chr).$cellTest+5, $res);
                    $chr++;
                }
                
                $notr = 1;
                foreach ($data['arr_table'] as $baris => $a_kolom) {
                    $chr = 66;
                    $row = $cellTest;
                    foreach ($a_kolom as $kolom => $a_isi) {
                        $activeWorksheet->setCellValue(chr($chr).$row+6, $a_isi['no'] . '. ' . $a_isi['jawaban']);
                        $row++;
                        $notr++;
                        if ($notr % 6 == 0) {
                            $notr = 1;
                            $row = $cellTest;
                            $chr++;
                        }
                    }
                    
                }
                
                // $out .= $getVal['arr_table'];
    
            } 
            // else if (in_array($table, $arrtabel_17)) {
    
            //     $hasillist = DB::table($table)->where('id_detail', '=', $id)->orderBy('id')->get();
            //     $score = DB::table($table)->where('id_detail', '=', $id)->sum('score');
            //     $out .= '<table style="width:100%;">
            //                 <tr nobr="true">
            //                     <td style="width:7%;"><b>Score</b></td>
            //                     <td colspan="3" style="width:93%;"><b>: <span id="lbl_score_ttl_atas_' . $id . '">' . $score . '</span></b></td>
            //                 </tr>
            //             </table>';
    
            //     $out .= '<br>';
    
            //     $out .= '<table class="adaborder" style="width:100%;">
            //                 <tr nobr="true" style="background-color:#ffbf00;">
            //                     <td style="width:7%;" align="center"><b>#</b></td>
            //                     <td style="width:3%;"><b>Soal</b></td>
            //                     <td style="width:26%;"><b>Jawaban</b></td>
            //                     <td style="width:23%;"><b>Kunci Jawaban</b></td>
            //                     <td style="width:10%;" align="right"><b>Score</b></td>';
    
               
    
            //     $out .= '</tr>';
            //     $no = 0;
            //     foreach ($hasillist as $f) {
    
            //         $out .= '<tr nobr="true">
            //                     <td align="center">' . ++$no . '</td>
            //                     <td>' . $f->soal . '</td>
            //                     <td>' . $f->jawaban . '</td>
            //                     <td>' . $f->kunci_jawaban . '</td>
            //                     <td align="right"><span id="' . $id . '_lbl_score_row_' . $f->id . '">' . $f->score . '</span></td>';
    
            //         $out .= '</tr>';
            //     }
    
            //     $out .= '<tr nobr="true" style="background-color:#ffbf00;">
            //                 <td colspan="4" align="right"><b>Total Score</b></td>
            //                 <td align="right"><b><span id="lbl_score_ttl_bawah_' . $id . '">' . $score . '</span></b></td>';
            //     // if (!$viewpdf) {
            //     //     $out .= '<td align="center"></td>';
            //     // }
            //     $out .= '</tr>';
    
    
            //     $out .= '</table>';
            // } 
            //else {
    
    
            //     $out .= '<table class="table table-bordered table-hover table-sm">
            //             <tr nobr="true" class="bg-warning">
            //                 <td style="width:50px;" class="text-center">Data tidak ditemukan.</td>
            //             </tr>';
            //     $out .= '</table>';
            // }
            $cellTest = $cellTest + 4;
            $cellTest++;

        }

        

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'. urlencode('export.xlsx').'"');
        $writer->save('php://output');
    }

}