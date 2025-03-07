<?php

namespace App\Http\Controllers;

use App\Exports\ListIndividuExport;
use App\Helpers\UserHelper;
use App\Models\Plant;
use App\Models\User;
use App\Models\Ts_grouptest_header;
use App\Models\Ts_grouptest_detail;
use App\Models\Ts_test_batch;
use App\Models\Ts_leveljab;
use App\Models\Ts_test_header;
use App\Models\Ts_test_detail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TsTestHeaderGroupController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {

            $date_from = isset($_REQUEST['date_from']) ? $_REQUEST['date_from'] . ' 00:00:00' : date('Y-m-01 00:00:00');
            $date_to = isset($_REQUEST['date_to']) ? $_REQUEST['date_to'] . ' 23:23:59' : date('Y-m-d 23:23:59');

            $datas = Ts_test_batch::where('tgl_mulai', '>=', $date_from)
                ->where('tgl_mulai', '<=', $date_to)
                ->orderBy('tgl_mulai', 'desc')
                ->get();

            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('mulai', function ($row) {
                    return date('d-m-Y', strtotime($row->tgl_mulai));
                })
                ->addColumn('selesai', function ($row) {
                    return date('d-m-Y', strtotime($row->tgl_selesai));
                })
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/datatestgroup') . '/' . $id . '/edit';
                    $par_show = URL::to('/admin/datatestgroup') . '/' . $id;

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
                    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>Participant</button>";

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

        $data['head_title'] = 'List Data Test ( Group )';
        return view('admin.datatestgroup.index', $data, compact('access_user'));
    }

    public function create()
    {
        $data['head_title'] = 'Data Test ( Group ) - Form Add';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/datatestgroup');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';
        $data['tabletest'] = '';
        $data['fl_readonly_mulai'] = '';
        $data['kode_batch'] = time() . '_' . Str::random(4);
        $data['arr_groups'] = Ts_grouptest_header::orderBy('gth_seq')->get();
        $data['arr_jabs'] = Ts_leveljab::orderBy('lvl_seq')->get();

        return view('admin.datatestgroup.form', $data);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'tgl_mulai' => 'required',
                'jam_mulai' => 'required',
                'tgl_selesai' => 'required',
                'jam_selesai' => 'required',
                'kode_batch' => 'required',
                'group_kode' => 'required',
                'keterangan' => 'required',
            ]
        );

        $tgl_mulai = $request->tgl_mulai . ' ' . $request->jam_mulai . ':00';
        $tgl_selesai = $request->tgl_selesai . ' ' . $request->jam_selesai . ':00';
        if (strtotime($tgl_mulai) > strtotime($tgl_selesai)) {
            
            return redirect()->back()->with('error', 'Jam dan Tanggal Mulai Harus Lebih Kecil dari Jam dan Tanggal Selesai')->withInput();
        }

        try {
            $head = Ts_test_batch::create([
                'tgl_mulai' => $tgl_mulai,
                'tgl_selesai' => $tgl_selesai,
                'group_kode' => $request->group_kode,
                'keterangan' => $request->keterangan,
                'kode_batch' => $request->kode_batch,
                'create_by' => Auth::user()->username,
                'finish' => 'N',
            ]);

            return redirect(url('admin/datatestgroup/'.encrypt($head->id)))->with('success', 'Data Inserted Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Inserted Failed : ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);


        $data['data'] = Ts_test_batch::find($id);

        if (empty($data['data']['kode_batch'])) {
            return redirect()->back()->with('error', 'Data Not Found.');
        }

        $check = array();
        $arr_test_peserta = array();
        $datacheck = Ts_test_detail::join('ts_test_headers', 'ts_test_details.id_header', '=', 'ts_test_headers.id')->where('ts_test_headers.kode_batch', $data['data']['kode_batch'])->whereNotNull('start_at')->select('ts_test_details.kode_soal', 'ts_test_headers.no_ktp')->get();
        if ($datacheck) {
            foreach ($datacheck as $ch) {
                $check[$ch->kode_soal][] = $ch->kode_soal;
                $arr_test_peserta[$ch->no_ktp][$ch->kode_soal] = $ch->kode_soal;
            }
        }


        $data['arr_jabs'] = Ts_leveljab::orderBy('lvl_seq')->get();

        $pestest = Ts_test_header::orderBy('id')->where('kode_batch', $data['data']->kode_batch)->get();


        $data['kode_batch'] = $data['data']->kode_batch;

        $data['data']['jam_mulai'] = date('H:i', strtotime($data['data']->tgl_mulai));
        $data['data']['tgl_mulai'] = date('Y-m-d', strtotime($data['data']->tgl_mulai));
        $data['data']['jam_selesai'] = date('H:i', strtotime($data['data']->tgl_selesai));
        $data['data']['tgl_selesai'] = date('Y-m-d', strtotime($data['data']->tgl_selesai));


        $out = '<table class="table table-striped table-bordered table-sm" style="width:100%;">
                    <thead>
                        <tr>
                            <th class="text-center" width="50px">#</th>
                            <th>Jenis Test</th>';
        $out .= '<th class="text-right" width="100px">Durasi (m)</th>';
        $out .= '<th class="text-center" width="50px">Selesai</th>';
        $out .= '</tr>
                    </thead>
                <tbody>';

        $dettest = Ts_grouptest_detail::join('ts_kategori_tests', 'gtd_kat', '=', 'ts_kategori_tests.id')->where('ts_grouptest_details.gtd_kode', $data['data']->group_kode)->orderBy('gtd_seq')->get(['ts_grouptest_details.*', 'ts_kategori_tests.kat_nama']);


        if ($dettest) {
            $no = 0;
            foreach ($dettest as $dt) {
                $out .= '<tr>';
                $out .= '<td class="text-center">' . ++$no . '</td>';
                $out .= '<td class="text-left">' . $dt->kat_nama . '</td>';
                $out .= '<td class="text-right">
                            ' . $dt->gtd_times . '
                            <input type="hidden" name="seq[]" class="form-control form-control-sm" value="' . $dt->gtd_seq . '" readonly>
                            <input type="hidden" name="kode_soal[]" class="form-control form-control-sm" value="' . $dt->gtd_kat . '" readonly>
                            <input type="hidden" name="waktu[]" class="form-control form-control-sm" value="' . $dt->gtd_times . '" readonly>
                        </td>';

                $jml = !empty($check[$dt->gtd_kat]) ? count($check[$dt->gtd_kat]) : 0;
                $out .= '<td class="text-center">' . $jml . '/' . count($pestest) . '</td>';

                $out .= '</tr>';
            }
        }

        if (!empty($check)) {
            $out .= '<tr>';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">Jika salah satu Status Test sudah ada yang mengerjakan maka :</span></td>';
            $out .= '</tr>';
            $out .= '<tr>';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">- Group Test tidak bisa di ubah</span></td>';
            $out .= '</tr>';
            $out .= '<tr>';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">- Tanggal Mulai Test tidak bisa di ubah</span></td>';
            $out .= '</tr>';
            $out .= '<tr>';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">- Tgl dan jam selesai tidak bisa dikurangi</span></td>';
            $out .= '</tr>';
        }

        $out .= '</tbody></table>';

        $data['tabletest'] = $out;


        $outusers = '';


        if ($pestest) {
            foreach ($pestest as $ps) {


                $jmltest = !empty($arr_test_peserta[$ps->no_ktp]) ? count($arr_test_peserta[$ps->no_ktp]) : 0;


                $out_cbo = '';
                if ($data['arr_jabs']):
                    foreach ($data['arr_jabs'] as $lv) {
                        $selected = $ps->lvl_kode == $lv->lvl_kode ? 'selected' : '';
                        $out_cbo .= '<option value="' . $lv->lvl_kode . '" ' . $selected . '>' . $lv->lvl_nama . '</option>';
                    }
                endif;

                $outusers .= '<tr>';
                $outusers .= ' <td align="center" style="width: 3%;">';
                if ($jmltest == 0) {
                    $outusers .= '<a href="javascript:void(0)" class="btn btn-danger btn-sm ibtnDel"><span class="fas fa-trash"></span></a>';
                }
                $outusers .= '</td>';
                $outusers .= '  <td style="width: 15%"><input type="text" class="form-control form-control-sm text-center" name="det_no_ktp[]" value="' . $ps->no_ktp . '" readonly></td>
                                <td style="width: 12%"><input type="text" class="form-control form-control-sm text-center" name="det_id_karyawan[]" value="' . $ps->user->id_karyawan . '" readonly placeholder="ID Karyawan"></td>
                                <td style="width: 35%"><input type="text" class="form-control  form-control-sm" name="det_name[]" readonly value="' . $ps->user->name . '" placeholder="Nama" required></td>
                                <td style="width: 25%"><select class="form-control form-control-sm" tabindex="-1" name="det_lvl_kode[]" required>' . $out_cbo . '</select></td>
                                <td align="center" style="width: 10%;">
                                    <a href="javascript:void(0)" onclick="showdetailpes(\'' . $data['data']->kode_batch . '\',\'' . encrypt($ps->id) . '\',\'edit\')" class="btn btn-info btn-sm"><span class="fas fa-edit"></span> Lihat</a>
                                    <input type="hidden" name="det_mode[]" readonly value="' . encrypt($ps->id) . '">
                                </td>
                            </tr>';
            }
        }


        $data['tableuser'] = $outusers;

        $data['head_title'] = 'Data Test ( Group ) - Form Edit';
        $data['action'] = url('admin/datatestgroup/' . encrypt($id));
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['fl_readonly'] = 'readonly';
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';




        if (empty($check)) {
            $data['fl_readonly_mulai'] = '';
            $data['arr_groups'] = Ts_grouptest_header::orderBy('gth_seq')->get();
        } else {
            $data['fl_readonly_mulai'] = 'readonly';
            $data['arr_groups'] = Ts_grouptest_header::where('gth_kode', $data['data']->group_kode)->orderBy('gth_seq')->get();
        }

        return view('admin.datatestgroup.form', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $batch = Ts_test_batch::where('id', $id)->first();

        $tgl_mulai = $request->tgl_mulai . ' ' . $request->jam_mulai . ':00';
        $tgl_selesai = $request->tgl_selesai . ' ' . $request->jam_selesai . ':00';


        // dd($request->group_kode);
        if (empty($batch->kode_batch)) {
            return redirect()->back()->with('error', 'Data Not Found.');
        }


        $check = Ts_test_detail::join('ts_test_headers', 'ts_test_details.id_header', '=', 'ts_test_headers.id')->where('ts_test_headers.kode_batch', $batch->kode_batch)->whereNotNull('start_at')->first();
        if (!empty($check)) {
            if (strtotime($batch->tgl_selesai) > strtotime($tgl_selesai)) {
                return redirect()->back()->with('error', 'Data Updated Failed : Tanggal selesai tidak boleh lebih kecil dari :<br>' . $batch->tgl_selesai);
            }

            if ($request->group_kode != $batch->group_kode) {
                return redirect()->back()->with('error', 'Data Updated Failed : Group Test tidak dapat diubah.');
            }
        }

        $request->validate(
            [
                'tgl_mulai' => 'required',
                'jam_mulai' => 'required',
                'tgl_selesai' => 'required',
                'jam_selesai' => 'required',
                'kode_batch' => 'required',
                'group_kode' => 'required',
                'keterangan' => 'required',
            ]
        );

        if (strtotime($tgl_mulai) > strtotime($tgl_selesai)) {
            return redirect()->back()->with('error', 'Jam dan Tanggal Mulai Harus Lebih Kecil dari Jam dan Tanggal Selesai')->withInput();
        } else {

            try {
                // update group batch different
                if ($batch->group_kode !== $request->group_kode) {
                    $head = Ts_test_header::where('kode_batch', $batch->kode_batch)->get();
                    // delete last detail
                    
                    DB::delete("DELETE FROM ts_test_details WHERE id_header in (select id from ts_test_headers where kode_batch = '$batch->kode_batch')");
                    
                    //insert current detail
                    foreach ($head as $key ) {
                        DB::insert(
                            "INSERT INTO ts_test_details (id_header,seq,kode_soal,waktu) 
                             (SELECT $key->id, gtd_seq, gtd_kat, gtd_times FROM ts_grouptest_details WHERE gtd_kode = '".$request->group_kode."' );"
                        );
                    }
                }
                //update batch
                $batch->update([
                    'group_kode' => $request->group_kode,
                    'tgl_mulai' => $tgl_mulai,
                    'tgl_selesai' => $tgl_selesai,
                    'keterangan' => $request->keterangan,
                    'create_by' => Auth::user()->username,
                ]);

                //update test header
                DB::update(
                    "UPDATE ts_test_headers SET group_kode = '$request->group_kode', tgl_mulai = '$tgl_mulai', tgl_selesai = '$tgl_selesai', keterangan = '$request->keterangan'
                     WHERE kode_batch = '$batch->kode_batch' ;"
                );



                return redirect(url('admin/datatestgroup/'.encrypt($id)))->with('success', 'Data Updates Successfully');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage())->withInput();
            }
        }
    }

    public function show($id)
    {
        $id = decrypt($id);

        $data['data'] = Ts_test_batch::find($id);

        if (empty($data['data']['kode_batch'])) {
            return redirect()->back()->with('error', 'Data Not Found.');
        }

        $check = array();
        $arr_test_peserta = array();
        $datacheck = Ts_test_detail::join('ts_test_headers', 'ts_test_details.id_header', '=', 'ts_test_headers.id')->where('ts_test_headers.kode_batch', $data['data']['kode_batch'])->whereNotNull('start_at')->select('ts_test_details.kode_soal', 'ts_test_headers.no_ktp')->get();
        if ($datacheck) {
            foreach ($datacheck as $ch) {
                $check[$ch->kode_soal][] = $ch->kode_soal;
                $arr_test_peserta[$ch->no_ktp][$ch->kode_soal] = $ch->kode_soal;
            }
        }


        $data['arr_jabs'] = Ts_leveljab::orderBy('lvl_seq')->get();

        $pestest = Ts_test_header::orderBy('id')->where('kode_batch', $data['data']->kode_batch)->get();
        $data['access_user'] = UserHelper::checkMenuAccess(str_replace("/{datatestgroup}","",Route::current()->uri()));


        $kode_batch = $data['data']->kode_batch;
        $data['kode_batch'] = $kode_batch;

        $data['data']['jam_mulai'] = date('H:i', strtotime($data['data']->tgl_mulai));
        $data['data']['tgl_mulai'] = date('Y-m-d', strtotime($data['data']->tgl_mulai));
        $data['data']['jam_selesai'] = date('H:i', strtotime($data['data']->tgl_selesai));
        $data['data']['tgl_selesai'] = date('Y-m-d', strtotime($data['data']->tgl_selesai));


        $out = '<table class="table table-striped table-bordered table-sm" style="width:100%;">
                    <thead>
                        <tr>
                            <th class="text-center" width="50px">#</th>
                            <th>Jenis Test</th>';
        $out .= '<th class="text-right" width="100px">Durasi (m)</th>';
        $out .= '<th class="text-center" width="50px">Selesai</th>';
        $out .= '</tr>
                    </thead>
                <tbody>';

        $dettest = Ts_grouptest_detail::join('ts_kategori_tests', 'gtd_kat', '=', 'ts_kategori_tests.id')->where('ts_grouptest_details.gtd_kode', $data['data']->group_kode)->orderBy('gtd_seq')->get(['ts_grouptest_details.*', 'ts_kategori_tests.kat_nama']);

        $data['dettest'] = $dettest;
        $data['detail_test'] = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();
        if ($dettest) {
            $no = 0;
            foreach ($dettest as $dt) {
                $out .= '<tr>';
                $out .= '<td class="text-center">' . ++$no . '</td>';
                $out .= '<td class="text-left">' . $dt->kat_nama . '</td>';
                $out .= '<td class="text-right">
                            ' . $dt->gtd_times . '
                            <input type="hidden" name="seq[]" class="form-control form-control-sm" value="' . $dt->gtd_seq . '" readonly>
                            <input type="hidden" name="kode_soal[]" class="form-control form-control-sm" value="' . $dt->gtd_kat . '" readonly>
                            <input type="hidden" name="waktu[]" class="form-control form-control-sm" value="' . $dt->gtd_times . '" readonly>
                        </td>';

                $jml = !empty($check[$dt->gtd_kat]) ? count($check[$dt->gtd_kat]) : 0;
                $out .= '<td class="text-center">' . $jml . '/' . count($pestest) . '</td>';

                $out .= '</tr>';
            }
        }

        if (!empty($check)) {
            $out .= '<tr>';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">Jika salah satu Status Test sudah ada yang mengerjakan maka :</span></td>';
            $out .= '</tr>';
            $out .= '<tr>';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">- Group Test tidak bisa di ubah</span></td>';
            $out .= '</tr>';
            $out .= '<tr>';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">- Tanggal Mulai Test tidak bisa di ubah</span></td>';
            $out .= '</tr>';
            $out .= '<tr>';
            $out .= '<td colspan="4"><span class="text-danger" style="font-size:14px;">- Tgl dan jam selesai tidak bisa dikurangi</span></td>';
            $out .= '</tr>';
        }

        $out .= '</tbody></table>';

        $data['tabletest'] = $out;
        $outusers = null;

        $data['urlData'] = URL::to('/admin/datatestgroup') . '/' . encrypt($id);
        if (request()->ajax()) {
            if ($pestest) {
                $no = 1;
                foreach ($pestest as $ps) {
                    $hasil_show = URL::to('/admin/datatestgroup/showHasil') . '/' . encrypt($ps->id). '?id_head='. encrypt($id);
    
    
                    $jmltest = !empty($arr_test_peserta[$ps->no_ktp]) ? count($arr_test_peserta[$ps->no_ktp]) : 0;
    
    
                    $out_cbo = '';
                    if ($data['arr_jabs']):
                        foreach ($data['arr_jabs'] as $lv) {
                            $ps->lvl_kode == $lv->lvl_kode ? $out_cbo = $lv->lvl_nama : '';
                        }
                    endif;

                    $action = '<div class="btn-group">
                                    <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog"></i><span class="caret"></span>
                                        <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                        <li>
                                            <div class="row">
                                                <div class="btn-group-vertical">';
                        // $action .=                 '<a href="'.$hasil_show.'" class="btn btn-default btn-sm" target="_blank">View</a>';
                        $action .=                 '<a href="javascript:void(0)" onclick="detailPesertaTest(\'' . encrypt($ps->id) . '\')" class="btn btn-default btn-sm edit-peserta">Edit</a>';
                        $action .= '				<button class="btn btn-default btn-sm deletePeserta" id="'.encrypt($ps->id).'" name="'.$ps->user->name.'" type="button" >Delete</button>                
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>';
    
                    $outusers[]= [
                        'no' => $no++,
                        'id_head' => encrypt($ps->id),
                        'mulai' => substr($ps->tgl_mulai,0,-3),
                        'selesai' => substr($ps->tgl_selesai,0,-3),
                        'plant' => $ps->user->plant,
                        'noktp' => $ps->no_ktp,
                        'idkaryawan' => $ps->user->id_karyawan,
                        'nama' => $ps->user->name,
                        'lvl' => $out_cbo,
                        'action' => $action
                    ];
                }
            }
            
            
            return response()->json($outusers);
        }

        $data['plant'] = Plant::orderBy('plant_code')->get();
        $data['listPesertaAvaliable'] = User::orderBy('name')->whereRaw("id_karyawan != ''")->get();
        $data['head_title'] = 'Data Test ( Group ) - Form Show';
        $data['action'] = url('admin/datatestgroup/' . encrypt($id));
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['fl_readonly'] = 'readonly';
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';




        if (empty($check)) {
            $data['fl_readonly_mulai'] = '';
            $data['arr_groups'] = Ts_grouptest_header::orderBy('gth_seq')->get();
        } else {
            $data['fl_readonly_mulai'] = 'readonly';
            $data['arr_groups'] = Ts_grouptest_header::where('gth_kode', $data['data']->group_kode)->orderBy('gth_seq')->get();
        }

        return view('admin.datatestgroup.show', $data);
    }

    public function getDetailPeserta(){
        if (request()->ajax()) {
            $user = User::orderBy('id')->where('no_ktp', $_POST['no_ktp'])->first();
            echo json_encode($user);
        }
    }
    public function getDetailPesertaTest(){
        if (request()->ajax()) {
            $access_user = UserHelper::checkMenuAccess('admin/datatestgroup');
            
            $id = decrypt($_POST['id']);

            $out = '<br>';

            $out .= '<table class="table table-hover table-bordered table-sm">
                        <tr>
                            <th class="text-center" width="50px">#</th>
                            <th>Jenis test</th>
                            <th class="text-right" width="100px">Durasi (m)</th>
                            <th class="text-center" width="160px">Mulai</th>
                            <th class="text-center" width="160px">Selesai</th>
                            <th class="text-center" width="100px">Reset</th>
                        </tr>';


            $dettest = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();
            if ($dettest) {
                $no = 0;
                foreach ($dettest as $dt) {
                    $out .= '<tr nobr="true">';
                    $out .= '<td class="text-center">' . ++$no . '</td>';
                    $out .= '<td class="text-left">' . $dt->soal_info->kat_nama . '</td>';
                    $out .= '<td class="text-right">' . $dt->waktu . '</td>';
                    $out .= '<td class="text-center">' . $dt->start_at . '</td>';
                    $out .= '<td class="text-center">' . $dt->finish_at . '</td>';
                    $out .= '<td class="text-center">';

                    if ($access_user->edit == 't') {
                        $out .= '<a class="btn btn-outline-danger btn-xs" type="button" href="javascript:void(0)" onClick="ResetTest(\'' . encrypt($dt->id) . '\', \'' . encrypt($id) . '\')"><i class="fas fa-edit"></i> Reset
                            </a>';
                    }
                    $out .= '</td>';
                    $out .= '</tr>';
                }
            }

            $out .= '</table>';

            $user = DB::select("select a.no_ktp, 
                                        a.name, 
                                        a.plant, 
                                        a.id_karyawan, 
                                        b.tgl_mulai, 
                                        b.tgl_selesai, 
                                        b.group_kode,
                                        b.keterangan, 
                                        b.lvl_kode,
                                        c.plant as name_plant
                                from users a
                                join ts_test_headers b 
                                on a.no_ktp = b.no_ktp
                                join plants c 
                                on a.plant = c.plant_code where b.id = '$id'");
            // $user = User::join('ts_test_headers b', 'user.no_ktp = b.no_ktp')->where('b.id',$_POST['id'])->first(['user.*','b.tgl_mulai, b.tgl_selesai, b.group_kode,b.keterangan, b.lvl_kode']);
            $dt = [
                'user' => $user[0],
                'body' => $out,
                'id_head' => $_POST['id']
            ];
            return response()->json($dt);
        }
    }

    public function savePeserta(Request $request){
        $request->validate(
            [
                'tgl_mulai' => 'required',
                'jam_mulai' => 'required',
                'tgl_selesai' => 'required',
                'jam_selesai' => 'required',
                'kode_batch' => 'required',
                'group_kode' => 'required',
                'keterangan' => 'required',
            ]
        );

        $tgl_mulai = $request->tgl_mulai . ' ' . $request->jam_mulai. ':00';
        $tgl_selesai = $request->tgl_selesai . ' ' . $request->jam_selesai . ':00';

        $pestest = Ts_test_header::orderBy('id')->where('kode_batch', $request->kode_batch)->where('no_ktp', $request->no_ktp)->first();
        $batch = Ts_test_batch::where('kode_batch', $request->kode_batch)->first();

        if (!$request->no_ktp) {
            $response = [
                'status' => '400',
                'message' =>'Pilih Peserta terlebih dahulu'
            ];
        }elseif (!empty($pestest)) {
            $response = [
                'status' => '400',
                'message' =>'Peserta sudah didaftarkan'
            ];
        }elseif (!$request->lvl_jabatan) {
            $response = [
                'status' => '400',
                'message' =>'Level Jabatan tidak boleh kosong'
            ];
        }elseif (strtotime($tgl_mulai) > strtotime($tgl_selesai)) {
            $response = [
                'status' => '400',
                'message' =>'Jam dan Tanggal Mulai Harus Lebih Kecil dari Jam dan Tanggal Selesai'
            ];
        }elseif (strtotime($batch->tgl_selesai) > strtotime($tgl_selesai)) {
            $response = [
                'status' => '400',
                'message' =>'Jam dan Tanggal Selesai Harus Lebih besar atau sama dari Jam dan Tanggal Selesai Header'
            ];
        }else {
            try {
                $head = Ts_test_header::create([
                    'no_ktp' => $request->no_ktp,
                    'lvl_kode' => $request->lvl_jabatan,
                    'group_kode' => $request->group_kode,
                    'tgl_mulai' => $tgl_mulai,
                    'tgl_selesai' => $tgl_selesai,
                    'keterangan' => $request->keterangan,
                    'kode_batch' => $request->kode_batch,
                    'finish' => 'N',
                ]);

                DB::statement(
                    "INSERT INTO ts_test_details (id_header,seq,kode_soal,waktu) 
                     (SELECT $head->id, gtd_seq, gtd_kat, gtd_times FROM ts_grouptest_details WHERE gtd_kode = '".$request->group_kode."' );"
                );

                $response = [
                    'status' => '200',
                    'message' =>'Data Inserted Successfully'
                ];
            } catch (Exception $e) {
                $response = [
                    'status' => '400',
                    'message' => $e->getMessage()
                ];
            }
        }
        return response()->json($response);
    }

    public function updatePeserta(Request $request){
        
        $request->validate(
            [
                'tgl_mulai' => 'required',
                'jam_mulai' => 'required',
                'tgl_selesai' => 'required',
                'jam_selesai' => 'required',
                'kode_batch' => 'required',
            ]
        );

        $id = decrypt($request->id_head);
        $tgl_mulai = $request->tgl_mulai . ' ' . $request->jam_mulai . ':00';
        $tgl_selesai = $_POST['tgl_selesai'] . ' ' . $request->jam_selesai . ':00';

        $batch = Ts_test_batch::where('kode_batch', $request->kode_batch)->first();

        if (!$request->no_ktp) {
            $response = [
                'status' => '400',
                'message' =>'Pilih Peserta terlebih dahulu'
            ];
        }elseif (!$request->lvl_jabatan) {
            $response = [
                'status' => '400',
                'message' =>'Level Jabatan tidak boleh kosong'
            ];
        }elseif (strtotime($tgl_mulai) > strtotime($tgl_selesai)) {
            $response = [
                'status' => '400',
                'message' =>'Jam dan Tanggal Mulai Harus Lebih Kecil dari Jam dan Tanggal Selesai'
            ];
        }elseif (strtotime($batch->tgl_selesai) > strtotime($tgl_selesai)) {
            $response = [
                'status' => '400',
                'message' =>'Jam dan Tanggal Selesai Harus Lebih besar atau sama dari Jam dan Tanggal Selesai Header'
            ];
        }else {
            try {
                $head = Ts_test_header::where('id', $id)->first();
                $head->update(
                    [
                        'lvl_kode' => $request->lvl_jabatan,
                        'tgl_selesai' => $tgl_selesai,
                    ]
                );

                $response = [
                    'status' => '200',
                    'message' =>'Data Inserted Successfully'
                ];
            } catch (Exception $e) {
                $response = [
                    'status' => '400',
                    'message' => $e->getMessage()
                ];
            }
        }
        return response()->json($response);
    }

    public function deletePeserta(){
        
        $id = decrypt($_POST['id']);
        
        $check = Ts_test_detail::where('id_header', $id)->whereNotNull('start_at')->first();
        
        if (!empty($check)) {
            return response()->json([
                'status' => 'error',
                'message' => 'User sudah melakukan tes. ',
            ]);
        } else {

            $data['data'] = Ts_test_header::find($id);
            if (empty($data['data']['kode_batch'])) {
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

    public function destroy($id)
    {
        $id = decrypt($id);

        
        $check = Ts_test_batch::where('id', $id)->first();
        $sub = "Select id from ts_test_headers where kode_batch = '$check->kode_batch'";
        $checkPeserta = DB::table('ts_test_details')->whereRaw("id_header in ($sub)")->whereNotNull('start_at')->first();

        if (!empty($checkPeserta)) {
            return response()->json([
                'status' => 'error',
                'message' => 'User sudah ada yang melakukan tes. ',
            ]);
        } else {

            try {
                Ts_test_detail::whereRaw("id_header in ($sub)")->delete();
                Ts_test_header::where('kode_batch', $check->kode_batch)->delete();
                Ts_test_batch::where('id', $id)->delete();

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
                        <tr>
                            <th class="text-center" width="50px">#</th>
                            <th>Jenis Test</th>
                            <th class="text-right" width="90px">Durasi (m)</th>
                        </tr>
                    </thead>
                <tbody>';

        if ($details) {
            $no = 0;
            foreach ($details as $dt) {
                $out .= '<tr>';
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

    public function gettestpeserta(Request $request)
    {
        $access_user = UserHelper::checkMenuAccess(str_replace('/gettestpeserta', '', Route::current()->uri()));

        $batch = $request->batch;
        $id = decrypt($request->id);
        $mode = $request->mode;


        $head = Ts_test_header::find($id);



        $tglmulai = date('Y-m-d', strtotime($head->tgl_mulai));
        $jammulai = date('H:i', strtotime($head->tgl_mulai));

        $tglselesai = date('Y-m-d', strtotime($head->tgl_selesai));
        $jamselesai = date('H:i', strtotime($head->tgl_selesai));

        $out = '<table class="table table-hover table-bordered table-sm" style="width:99%;">
                    <tr>
                        <th class="text-right" width="150px">NO KTP</th>
                        <td>' . $head->no_ktp . '</td>
                    </tr>
                    <tr>
                        <th class="text-right" width="150px">ID KARYAWAN</th>
                        <td>' . $head->user->id_karyawan . '</td>
                    </tr>
                    <tr>
                        <th class="text-right" width="150px">NAMA</th>
                        <td>' . $head->user->name . '</td>
                    </tr>
                    <tr>
                        <th class="text-right" width="150px" style="vertical-align:middle;">MULAI</th>
                        <td>
                            <table>
                            <tr>
                                <td>
                                    <input type="date" name="md_tgl_mulai"
                                            class="form-control form-control-sm"
                                            id="md_tgl_mulai" placeholder="Tgl Mulai"
                                            value="' . $tglmulai . '" readonly>
                                </td>
                                <td>
                                    <input type="time" name="md_jam_mulai"
                                                class="form-control form-control-sm"
                                                id="md_jam_mulai" placeholder="Jam"
                                                value="' . $jammulai . '"
                                                readonly>
                                </td>
                            </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-right" width="150px" style="vertical-align:middle;">SELESAI</th>
                        <td>
                            <table>
                                <tr>
                                    <td>
                                        <input type="date" name="md_tgl_selesai"
                                                class="form-control form-control-sm"
                                                id="md_tgl_selesai" placeholder="Tgl Selesai"
                                                value="' . $tglselesai . '" required>
                                    </td>
                                    <td>
                                        <input type="time" name="md_jam_selesai"
                                                    class="form-control form-control-sm"
                                                    id="md_jam_selesai" placeholder="Jam"
                                                    value="' . $jamselesai . '"
                                                    required>
                                    </td>';

        if ($access_user->edit == 't') {
            $out .= '<td>
                                                    <a class="btn btn-success btn-sm" type="button" href="javascript:void(0)" onClick="UpdateJamSelesai(\'' .
                encrypt($head->id) .
                '\')"><i class="fas fa-save"></i> Update</a>
                                                </td>';
        }
        $out .= '</tr>
                            </table>
                        </td>
                    </tr>';
        $out .= '</table>';

        $out .= '<br>';


        $out .= '<table class="table table-hover table-bordered table-sm" style="width:99%;">
                    <tr>
                        <th class="text-center" width="50px">#</th>
                        <th>Jenis test</th>
                        <th class="text-right" width="100px">Durasi (m)</th>
                        <th class="text-center" width="160px">Mulai</th>
                        <th class="text-center" width="160px">Selesai</th>
                        <th class="text-center" width="100px">Reset</th>
                    </tr>';


        $dettest = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();
        if ($dettest) {
            $no = 0;
            foreach ($dettest as $dt) {
                $out .= '<tr nobr="true">';
                $out .= '<td class="text-center">' . ++$no . '</td>';
                $out .= '<td class="text-left">' . $dt->soal_info->kat_nama . '</td>';
                $out .= '<td class="text-right">' . $dt->waktu . '</td>';
                $out .= '<td class="text-center">' . $dt->start_at . '</td>';
                $out .= '<td class="text-center">' . $dt->finish_at . '</td>';
                $out .= '<td class="text-center">';

                if ($access_user->edit == 't') {
                    $out .= '<a class="btn btn-outline-danger btn-xs" type="button" href="javascript:void(0)" onClick="ResetTest(\'' .
                        encrypt($dt->id) .
                        '\',\'' . $batch . '\',\'' . encrypt($id) . '\',\'' . $mode . '\')"><i class="fas fa-edit"></i> Reset
                         </a>';
                }
                $out .= '</td>';
                $out .= '</tr>';
            }
        }

        $out .= '</table>';

        return response()->json([
            'bodyresult' => $out
        ]);
    }

    function tableresult($id, $table)
    {

        $out = '';
        $out .= '<style>td,th{padding-left:3px;padding-right:3px;}table.adaborder{border-collapse:collapse;}table.adaborder th,table.adaborder td{border:1px solid black;}.textformat{mso-number-format:"\@";/*force text*/}</style>';

        $arrtabel_1 = array('ts_jawab_soal1s', 'ts_jawab_soal2s', 'ts_jawab_soal4s', 'ts_jawab_soal5s', 'ts_jawab_soal8s', 'ts_jawab_soal9s', 'ts_jawab_soal10s', 'ts_jawab_soal11s');
        $arrtabel_3 = array('ts_jawab_soal3s');
        $arrtabel_6 = array('ts_jawab_soal6s');
        $arrtabel_7 = array('ts_jawab_soal7s');
        $arrtabel_12 = array('ts_jawab_soal12s');


        if (in_array($table, $arrtabel_1)) {

            $hasillist = DB::table($table)->where('id_detail', '=', $id)->orderBy('id')->get();
            $benar = DB::table($table)->where('id_detail', '=', $id)->whereColumn('kunci_jawaban', '=', 'jawaban')->get();

            $out .= '<table style="width:100%;">
                        <tr>
                            <td style="width:7%;"><b>Benar</b></td>
                            <td colspan="3" style="width:93%;"><b>: ' . count($benar) . '</b></td>
                        </tr>
                        <tr>
                            <td><b>Salah</b></td>
                            <td colspan="3"><b>: ' . (count($hasillist) - count($benar)) . '</b></td>
                        </tr>
                    </table>';

            $out .= '<br>';

            $out .= '<table class="adaborder" style="width:100%;">
                        <tr style="background-color:#ffbf00;">
                            <td style="width:7%;" align="center"><b>#</b></td>
                            <td style="width:43%;"><b>Jawaban</b></td>
                            <td style="width:43%;"><b>Kunci Jawaban</b></td>
                            <td style="width:7%;" align="center"><b>Hasil</b></td>
                        </tr>';
            $no = 0;
            foreach ($hasillist as $f) {

                $corect = $f->jawaban == $f->kunci_jawaban ? '<font style="color:green"><b>V</b></font>' : '<font style="color:red"><b>X</b></font>';
                $out .= '<tr>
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
                        <tr>
                            <td style="width:7%;"><b>Benar</b></td>
                            <td colspan="3" style="width:93%;"><b>: ' . count($benar) . '</b></td>
                        </tr>
                        <tr>
                            <td><b>Salah</b></td>
                            <td colspan="3"><b>: ' . (count($hasillist) - count($benar)) . '</b></td>
                        </tr>
                    </table>';

            $out .= '<br>';

            $out .= '<table class="adaborder" style="width:100%;">
                        <tr style="background-color:#ffbf00;">
                            <td style="width:8%;" align="center"><b>#</b></td>
                            <td style="width:21%;"><b>Jawaban 1</b></td>
                            <td style="width:21%;"><b>Jawaban 2</b></td>
                            <td style="width:21%;"><b>Kunci Jawaban 1</b></td>
                            <td style="width:21%;"><b>Kunci Jawaban 2</b></td>
                            <td style="width:8%;" align="center"><b>Hasil</b></td>
                        </tr>';

            $no = 0;
            foreach ($hasillist as $f) {

                $corect = ($f->jawaban1 == $f->kunci_jawaban1 && $f->jawaban2 == $f->kunci_jawaban2) ? '<font style="color:green"><b>V</b></font>' : '<font style="color:red"><b>X</b></font>';
                $out .= '<tr>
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
                        <tr style="background-color:#ffbf00;">
                            <td style="width:8%;" align="center"><b>#</b></td>
                            <td style="width:46%;"><b>Jawaban [P]</b></td>
                            <td style="width:46%;"><b>Jawaban [K]</b></td>
                        </tr>';

            $no = 0;
            foreach ($hasillist as $f) {
                $out .= '<tr>
                            <td align="center"><b>' . ++$no . '</b></td>
                            <td>' . $f->jawaban_p . '</td>
                            <td>' . $f->jawaban_k . '</td>
                         </tr>';
            }

            $out .= '</table>';
        } else if (in_array($table, $arrtabel_7)) {

            $hasillist = DB::table($table)->where('id_detail', '=', $id)->orderBy('id')->get();

            $out .= '<table class="adaborder" style="width:100%;">
                        <tr style="background-color:#ffbf00;">
                            <td style="width:8%;" align="center"><b>#</b></td>
                            <td style="width:8%;"><b>Opsi</b></td>
                            <td style="width:84%;"><b>Jawaban</b></td>
                        </tr>';
            $no = 0;
            foreach ($hasillist as $f) {
                $out .= '<tr>
                            <td align="center"><b>' . ++$no . '</b></td>
                            <td align="center">' . $f->opsi . '</td>
                            <td>' . $f->jawaban . '</td>
                         </tr>';
            }

            $out .= '</table>';
        } else if (in_array($table, $arrtabel_12)) {


            $getVal = UserHelper::ScoreMSDT($table, $id);
            $answer = $getVal['answer'];
            $MSDT = $getVal['MSDT'];
            $const = $getVal['const'];

            $out .= '<table class="adaborder" style="width:100%;">
                        <tr style="background-color:#fffd65;">
                            <td colspan="8"><b>Tabel Jawaban :</b></td>
                        </tr>';

            for ($nomor = 1; $nomor <= 64; $nomor++) {
                $pilihan = !empty($answer[$nomor]) ? $answer[$nomor] : '';
                if ((($nomor) % 8) == 1) {
                    $out .= '<tr>';
                }
                $out .= '<td>
                            ' . $nomor . '. ' . $pilihan . '
                        </td>';
                if ((($nomor) % 8) == 0) {
                    $out .= '</tr>';
                }
            }

            // A
            $out .= '<tr style="background-color:#fffd65;">
                        <td colspan="8"><b>Jawaban [A] :</b></td>
                    </tr>';

            $out .= '<tr style="background-color:#fcd6b4">';
            for ($j = 1; $j <= 8; $j++):
                $out .= '<td>Baris ' . $j . ' = ' . $MSDT['A'][$j] . '</td>';
            endfor;
            $out .= '</tr>';

            // B
            $out .= '<tr style="background-color:#fffd65;">
                        <td colspan="8"><b>Jawaban [B] :</b></td>
                    </tr>';

            $out .= '<tr style="background-color:#c4d79b">';
            for ($j = 1; $j <= 8; $j++):
                $out .= '<td>Baris ' . $j . ' = ' . $MSDT['B'][$j] . '</td>';
            endfor;
            $out .= '</tr>';

            // Koreksi
            $out .= '<tr style="background-color:#fffd65;">
                        <td colspan="8"><b>Koreksi :</b></td>
                    </tr>';

            $out .= '<tr style="background-color:#b8cce4">';
            for ($j = 1; $j <= 8; $j++):
                $out .= '<td>Baris ' . $const[$j] . '</td>';
            endfor;
            $out .= '</tr>';



            // Jumlah
            $out .= '<tr style="background-color:#fffd65;">
                        <td colspan="8"><b>Jumlah :</b></td>
                    </tr>';

            $out .= '<tr style="background-color:#77def8">';
            for ($j = 1; $j <= 8; $j++):
                $out .= '<td>' . $MSDT['totalAB'][$j] . '</td>';
            endfor;
            $out .= '</tr>';



            for ($i = 1; $i <= 11; $i++):
                $out .= '<tr>';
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
        } else {


            $out .= '<table class="table table-bordered table-hover table-sm">
                    <tr class="bg-warning">
                        <td style="width:50px;" class="text-center">Data tidak ditemukan.</td>
                    </tr>';
            $out .= '</table>';
        }

        return $out;
    }

    public function showHasil($id)
    {
        $id = decrypt($id);
        
        UserHelper::check_test_not_finish_by_admin($id);

        $data['data'] = Ts_test_header::find($id);
        $data['data']['tgl_mulai'] = date('Y-m-d H:i', strtotime($data['data']->tgl_mulai));
        $data['data']['tgl_selesai'] = date('Y-m-d H:i', strtotime($data['data']->tgl_selesai));


        $data['head_title'] = 'Data Test ( Group ) - Form Show';
        $data['action'] = '#';
        $data['method'] = '';
        $data['fl_readonly'] = 'readonly';
        $data['button_aksi'] = '';
        $data['btn_kembali'] = URL::to('/admin/datatestgroup') . '/' . encrypt($id);


        if (empty($data['data']['kode_batch'])) {
            return redirect()->back()->with('error', 'Data Not Found.');
            exit();
        }


        $dettest = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();

        $access_user = UserHelper::checkMenuAccess('admin/datatestgroup');

        $data['detail_test'] = $dettest;

        if (request()->ajax()) {
            $out = '';
            $out2 = '';
            if ($dettest) {
                $no = 0;
                foreach ($dettest as $dt) {

                    $tablejawab = $dt->soal_info->kat_tabel_jawab;

                    $diff = strtotime($dt->finish_at) - strtotime($dt->start_at);
                    $menit = floor($diff / 60);
                    $detik = $diff % 60;
                    if ($dt->kode_soal == $_GET['jnstest']) {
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
                    if ($_GET['jnstest'] == '0'){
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
                
                
                $out2 .= '<table class="table table-sm table-bordered table-hover" style="width: 100%">
                            <tr class="bg-danger">
                                <td class="text-center" style="width:50px"><b>#</b></td>
                                <td style="width: 180px"><b>Nama Test</b></td>
                                <td class="text-center" style="width:100px"><b>Durasi</b></td>
                                <td class="text-center" style="width:100px"><b>Selesai</b></td>
                                <td class="text-center" style="width:120px"><b>Jawaban Benar</b></td>
                                <td class="text-right" style="width:120px"><b>Score</b></td>
                                <td><b>Resume</b></td>
                            </tr>';

                    $no2 = 0;
                    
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
                
                    $out2 .= '<tr>
                                <td class="text-center">' . ++$no2 . '</td>
                                <td>' . $det->soal_info->kat_nama . '</td>
                                <td class="text-center">' . $det->waktu . 'm</td>
                                <td class="text-center">
                                    <span id="durasi_tbl_' .
                                        $det->id .
                                        '">' .
                                        $selesai .
                                    '</span>
                                </td>                
                                <td class="text-center">' . $benarsalah . '</td>
                                <td class="text-right">' . $score . '</td>
                                <td>
                                            <span id="resume_tbl_' .
                                    $det->id .
                                    '">' .
                                    $det->resume .
                                    '</span>
                                        </td>';
                            
                                // <td class="text-center">';
                    // if ($access_user->edit == 't') {
                    //     $out2 .= '<a class="btn btn-outline-danger btn-xs" type="button" href="javascript:void(0)" onClick="ResetTest(\'' .
                    //         encrypt($det->id) .
                    //         '\')"><i class="fas fa-edit"></i> Reset
                    //             </a>';
                    // }
                    // $out2 .= '</td>';
                
                    $out2 .= '</tr>';
                }
                $out2 .= '</table>';
            }
            $response = [
                'head' => $out2,
                'body' => $out,
            ];
            return response()->json($response);
        }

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

    public function getresume(Request $request)
    {
        $res = Ts_test_detail::find($request->id);

        return response()->json([
            'id' => encrypt($res->id),
            'resume' => $res->resume,
            'title' => $res->soal_info->kat_nama,
        ]);
    }

    public function saveresume(Request $request)
    {
        $resume_id = decrypt($request->resume_id);
        $resume_txt = $request->resume_txt;

        $datas = Ts_test_detail::find($resume_id);

        try {

            $datas->update([
                'resume' => $resume_txt,
            ]);

            return response()->json([
                'status' => 'success',
                'id' => $resume_id,
                'resume' => $resume_txt,
                'message' => 'Resume telah di update.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan.'
            ]);
        }
    }

    public function updatejamtest(Request $request)
    {

        $id = decrypt($request->id);
        $selesai = $request->tgl_selesai . ' ' . $request->jam_selesai . ':00';
        $old = Ts_test_header::find($id);

        if (strtotime($old->tgl_selesai) > strtotime($selesai)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tanggal selesai tidak boleh kecil dari ::<br>' . $old->tgl_selesai
            ]);
        } else {
            try {

                $old->update([
                    'tgl_selesai' => $selesai,
                    'updated_by' => Auth::user()->username,
                    'updated_at' => NOW()
                ]);

                return response()->json([
                    'id' => $id,
                    'status' => 'success',
                    'message' => 'Jadwal Test sudah diupdate.'
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan.'
                ]);
            }
        }
    }

    function listUserByPlant($plant) {
        $user = User::orderBy('id')->where('plant', $plant)->get();
        return response()->json($user);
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



        PDF::AddPage('P', 'A4');


        $out = '<table border="0" width="100%"  cellspacing="0" cellpadding="0" align="center" style="font-size:12px;">
                    <tr nobr="true">
                        <td align="center"><b>HASIL TEST</b></td>
                    </tr>
                    <tr nobr="true">
                        <td align="center"><hr></td>
                    </tr>';
        $out .= '</table>';


        $out .= '<table border="0" width="100%"  cellspacing="0" cellpadding="3">
                    <tr nobr="true">
                        <td width="15%" align="left"><b>Nama</b></td>
                        <td width="45%" align="left"><b>: ' . $head->user->name . '</b></td>
                        <td width="15%" align="left"><b>Level Jabatan</b></td>
                        <td width="25%" align="left"><b>: ' . $head->level_jabatan->lvl_nama . '</b></td>
                    </tr>

                    <tr nobr="true">
                        <td align="left"><b>ID Karyawan</b></td>
                        <td align="left"><b>: ' . $head->user->id_karyawan . '</b></td>
                        <td align="left"><b>Tgl Mulai</b></td>
                        <td align="left"><b>: ' . date('d-m-Y H:i', strtotime($head->tgl_mulai)) . '</b></td>
                    </tr>

                    <tr nobr="true">
                        <td align="left"><b>No. KTP</b></td>
                        <td align="left"><b>: ' . $head->user->no_ktp . '</b></td>
                        <td align="left"><b>Tgl Selesai</b></td>
                        <td align="left"><b>: ' . date('d-m-Y H:i', strtotime($head->tgl_selesai)) . '</b></td>
                    </tr>';
        $out .= '</table>';

        $out .= '<br>';
        $out .= '<br>';

        $out .= '<table border="1" width="100%"  cellspacing="0" cellpadding="3">
                    <tr  nobr="true">
                        <td width="5%" align="center"><b>#</b></td>
                        <td width="25%" align="left"><b>Nama Test</b></td>
                        <td width="10%" align="center"><b>Durasi</b></td>
                        <td width="10%" align="center"><b>Selesai</b></td>
                        <td width="50%" align="left"><b>Resume</b></td>
                    </tr>';

        $dettest = Ts_test_detail::orderBy('seq')->where('id_header', $id)->get();
        if ($dettest) {

            $no = 0;
            foreach ($dettest as $det) {
                $selesai = UserHelper::checkDurasi($det->start_at, $det->finish_at);

                $out .= '<tr nobr="true">';
                $out .= '<td align="center">' . ++$no . '</td>';
                $out .= '<td>' . $det->soal_info->kat_nama . '</td>';
                $out .= '<td align="center">' . $det->waktu . 'm</td>';
                $out .= '<td align="center">' . $selesai . '</td>';
                $out .= '<td>' . $det->resume . '</td>';

                $out .= '</tr>';
            }
        }
        $out .= '</table>';
        PDF::writeHTML($out, true, false, true, false, '');


        if ($dettest) {

            $no = 0;
            foreach ($dettest as $det2) {

                PDF::AddPage('P', 'A4');

                $selesai = UserHelper::checkDurasi($det2->start_at, $det2->finish_at);

                $start_at = !empty($det2->start_at) ? date('d-m-Y H:i', strtotime($det2->start_at)) : '';
                $finish_at = !empty($det2->finish_at) ? date('d-m-Y H:i', strtotime($det2->finish_at)) : '';

                $out = '<table border="0" width="100%"  cellspacing="0" cellpadding="0" align="center" style="font-size:12px;">
                            <tr nobr="true">
                                <td align="left"><b>' . ++$no . '. ' . $det2->soal_info->kat_nama . '</b></td>
                            </tr>
                            <tr nobr="true">
                                <td align="center"><hr></td>
                            </tr>';
                $out .= '</table>';

                $out .= '<table border="0" width="100%"  cellspacing="0" cellpadding="3">
                            <tr nobr="true">
                                <td width="10%" align="left"><b>Mulai</b></td>
                                <td width="70%" align="left"><b>:</b> ' . $start_at . '</td>
                                <td width="10%" align="left"><b>Waktu</b></td>
                                <td width="10%" align="left"><b>:</b> ' . $det2->waktu . 'm</td>
                            </tr>

                            <tr nobr="true">
                                <td align="left"><b>Selesai</b></td>
                                <td align="left"><b>:</b> ' . $finish_at . '</td>
                                <td align="left"><b>Durasi</b></td>
                                <td align="left"><b>:</b> ' . $selesai . '</td>
                            </tr>

                            <tr nobr="true">
                                <td align="left"><b>Resume</b></td>
                                <td align="left" colspan="3"><b>:</b> ' . $det2->resume . '</td>
                            </tr>
                        </table>';

                $out .= '<br>';
                $out .= '<br>';

                $out .= $this->tableresult($det2->id, $det2->soal_info->kat_tabel_jawab);


                PDF::writeHTML($out, true, false, true, false, '');


            }
        }




        PDF::Output('Report Test - ' . $head->user->name . '.pdf', 'I');
    }

}