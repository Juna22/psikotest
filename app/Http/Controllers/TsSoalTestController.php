<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\Ts_kategori_test;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

use Yajra\DataTables\Facades\DataTables;

class TsSoalTestController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $datas = Ts_kategori_test::orderBy('kat_seq')->get();

            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/soaltest') . '/' . $id . '/edit';
                    $par_show = URL::to('/admin/soaltest') . '/' . $id;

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

                    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>Soal</button>";

                    if ($access_user->edit == 't') {
                        $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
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

        $data['head_title'] = 'List Soal Test';
        return view('admin.soaltest.index', $data, compact('access_user'));
    }

    public function create()
    {
        return redirect()->back()->with('error', 'Page Not Found.');
    }

    public function store(Request $request)
    {
        return redirect()->back()->with('error', 'Page Not Found.');
    }

    public function edit($id)
    {
        $id = decrypt($id);

        $data['data'] = Ts_kategori_test::find($id);
        $data['head_title'] = 'Soal Test - Form Edit';
        $data['action'] = url('admin/soaltest/' . encrypt($id));
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';
        return view('admin.soaltest.form', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $olds = Ts_kategori_test::find($id);


        if ($request->kat_nama != $olds->kat_nama) {
            $request->validate(
                [
                    'kat_nama' => 'required|unique:ts_kategori_tests'
                ]
            );
        }

        $request->validate(
            [
                'kat_times' => 'required|integer',
                'kat_seq' => 'required|integer',
                'kat_desc' => 'required',
            ]
        );

        try {
            $olds->update([
                'kat_nama' => $request->kat_nama,
                'kat_times' => $request->kat_times,
                'kat_seq' => $request->kat_seq,
                'kat_desc' => $request->kat_desc
            ]);
            return redirect(url('admin/soaltest'))->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $id = decrypt($id);
        $data['data'] = Ts_kategori_test::find($id);
        $data['head_title'] = 'Soal Test - Form Show';

        $table_soal = $data['data']->kat_tabel;

        $data['soal_latihan'] = $this->listsoal($table_soal, '!=');
        $data['soal_list'] = $this->listsoal($table_soal, '=');

        $access_user = UserHelper::checkMenuAccess(str_replace('/{soaltest}', '', Route::current()->uri()));

        return view('admin.soaltest.show', $data, compact('access_user'));
    }

    public function destroy($id)
    {
        $id = decrypt($id);

        $df = Ts_grouptest_header::find($id);

        try {
            Ts_grouptest_detail::where('gtd_kode', $df['gth_kode'])->delete();
            Ts_grouptest_header::findOrFail($id)->delete();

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


    function listsoal($table, $operan)
    {

        $access_user = UserHelper::checkMenuAccess(str_replace('/{soaltest}', '', Route::current()->uri()));

        $kat = Ts_kategori_test::where('kat_tabel', '=', $table)->first();

        $soallist = DB::table($table)->where('is_question', $operan, 'Y')->orderBy('is_active')->orderBy('id')->get();

        $arrtabel_essai = array('ts_soal1s', 'ts_soal2s', 'ts_soal4s', 'ts_soal14s', 'ts_soal15s', 'ts_soal16s', 'ts_soal17s', 'ts_soal18s');
        $arrtabel_deret1 = array('ts_soal3s');
        $arrtabel_disc1 = array('ts_soal6s');
        $arrtabel_option3 = array('ts_soal5s');
        $arrtabel_option7 = array('ts_soal7s', 'ts_soal12s', 'ts_soal13s');
        $arrtabel_cfit = array('ts_soal8s', 'ts_soal9s', 'ts_soal10s', 'ts_soal11s');
        $arrtabel_deret2 = array('ts_soal19s');
        $arrtabel_ist_9 = array('ts_soal22s');
        $arrtabel_ist_78 = array('ts_soal20s', 'ts_soal21s');

        $out = '';


        if (in_array($table, $arrtabel_essai)) {
            $no = 0;
            if (!empty($soallist)) {
                $out .= '<table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th>Soal</th>
                                <th class="text-right" width="150px">Kunci Jawaban</th>
                                <th class="text-center" width="70px">Aktif</th>
                                <th class="text-center" width="70px">Aksi</th>
                            </tr>
                        </thead>
                    <tbody>';
                foreach ($soallist as $f) {

                    $id = encrypt($f->id);

                    if ($access_user->edit == 't' || $access_user->delete == 't') {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'N\')" style="cursor:pointer;"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'Y\')" style="cursor:pointer;"></i>';
                        }
                    } else {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger"></i>';
                        }
                    }

                    $out .= '<tr>
                                <td  class="text-center" style="vertical-align:top;">' . ++$no . '.</td>
                                <td>' . $f->soal . '</td>
                                <td class="text-right">' . $f->kunci_jawaban . '</td>
                                <td class="text-center">' . $active . '</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog"></i><span class="caret"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                        <li>
                                        <div class="row">
                                        <div class="btn-group-vertical">';
                    if ($access_user->edit == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                    }
                    if ($access_user->delete == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="delSoal(\'' . encrypt($table) . '\',\'' . encrypt($f->id) . '\')">Delete</button>';
                    }

                    $out .= '</td>
                            </tr>';
                }

                $out .= '</tbody></table>';
            }
        } else if (in_array($table, $arrtabel_deret1)) {
            $no = 0;
            if (!empty($soallist)) {
                $out .= '<table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th class="text-right">Deret 1</th>
                                <th class="text-right">Deret 2</th>
                                <th class="text-right">Deret 3</th>
                                <th class="text-right">Deret 4</th>
                                <th class="text-right">Deret 5</th>
                                <th class="text-right">Deret 6</th>
                                <th class="text-right" width="100px">Jawaban 1</th>
                                <th class="text-right" width="100px">Jawaban 2</th>
                                <th class="text-center" width="70px">Aktif</th>
                                <th class="text-center" width="70px">Aksi</th>
                            </tr>
                        </thead>
                    <tbody>';
                foreach ($soallist as $f) {

                    $id = encrypt($f->id);

                    if ($access_user->edit == 't' || $access_user->delete == 't') {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'N\')" style="cursor:pointer;"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'Y\')" style="cursor:pointer;"></i>';
                        }
                    } else {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger"></i>';
                        }
                    }


                    $out .= '<tr>
                                <td  class="text-center" style="vertical-align:top;">' . ++$no . '.</td>
                                <td class="text-right">' . $f->deret_1 . '</td>
                                <td class="text-right">' . $f->deret_2 . '</td>
                                <td class="text-right">' . $f->deret_3 . '</td>
                                <td class="text-right">' . $f->deret_4 . '</td>
                                <td class="text-right">' . $f->deret_5 . '</td>
                                <td class="text-right">' . $f->deret_6 . '</td>
                                <td class="text-right">' . $f->kunci_jawaban1 . '</td>
                                <td class="text-right">' . $f->kunci_jawaban2 . '</td>
                                <td class="text-center">' . $active . '</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog"></i><span class="caret"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                        <li>
                                        <div class="row">
                                        <div class="btn-group-vertical">';
                    if ($access_user->edit == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                    }
                    if ($access_user->delete == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="delSoal(\'' . encrypt($table) . '\',\'' . encrypt($f->id) . '\')">Delete</button>';
                    }

                    $out .= '</td>
                            </tr>';
                }

                $out .= '</tbody></table>';
            }
        } else if (in_array($table, $arrtabel_option7)) {
            $no = 0;
            if (!empty($soallist)) {
                $out .= '<table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th>Pilihan A</th>
                                <th>Pilihan B</th>
                                <th class="text-center" width="70px">Aktif</th>
                                <th class="text-center" width="70px">Aksi</th>
                            </tr>
                        </thead>
                    <tbody>';
                foreach ($soallist as $f) {

                    $id = encrypt($f->id);

                    if ($access_user->edit == 't' || $access_user->delete == 't') {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'N\')" style="cursor:pointer;"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'Y\')" style="cursor:pointer;"></i>';
                        }
                    } else {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger"></i>';
                        }
                    }


                    $out .= '<tr>
                                <td  class="text-center" style="vertical-align:top;">' . ++$no . '.</td>
                                <td>' . $f->pilihan_a . '</td>
                                <td>' . $f->pilihan_b . '</td>
                                <td class="text-center">' . $active . '</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog"></i><span class="caret"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                        <li>
                                        <div class="row">
                                        <div class="btn-group-vertical">';
                    if ($access_user->edit == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                    }
                    if ($access_user->delete == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="delSoal(\'' . encrypt($table) . '\',\'' . encrypt($f->id) . '\')">Delete</button>';
                    }

                    $out .= '</td>
                            </tr>';
                }

                $out .= '</tbody></table>';
            }
        } else if (in_array($table, $arrtabel_cfit)) {
            $no = 0;
            if (!empty($soallist)) {
                $out .= '<table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th>Soal</th>
                                <th class="text-center" width="130px">kunci Jawaban</th>
                                <th class="text-center" width="70px">Aktif</th>
                                <th class="text-center" width="70px">Aksi</th>
                            </tr>
                        </thead>
                    <tbody>';
                foreach ($soallist as $f) {

                    $id = encrypt($f->id);

                    if ($access_user->edit == 't' || $access_user->delete == 't') {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'N\')" style="cursor:pointer;"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'Y\')" style="cursor:pointer;"></i>';
                        }
                    } else {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger"></i>';
                        }
                    }


                    $out .= '<tr>
                                <td  class="text-center" style="vertical-align:top;">' . ++$no . '.</td>
                                <td>
                                    <img src="' . asset($f->soal) . '" alt="Contoh Soal" class="img-thumbnail"
                                    style="width:300px;height:auto;">
                                </td>
                                <td class="text-center">' . $f->kunci_jawaban . '</td>
                                <td class="text-center">' . $active . '</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog"></i><span class="caret"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                        <li>
                                        <div class="row">
                                        <div class="btn-group-vertical">';
                    if ($access_user->edit == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                    }
                    if ($access_user->delete == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="delSoal(\'' . encrypt($table) . '\',\'' . encrypt($f->id) . '\')">Delete</button>';
                    }

                    $out .= '</td>
                            </tr>';
                }

                $out .= '</tbody></table>';
            }
        } else if (in_array($table, $arrtabel_disc1)) {
            $no = 0;
            if (!empty($soallist)) {
                $out .= '<table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th>Pilihan 1</th>
                                <th>Pilihan 2</th>
                                <th>Pilihan 3</th>
                                <th>Pilihan 4</th>
                                <th class="text-center" width="70px">Aktif</th>
                                <th class="text-center" width="70px">Aksi</th>
                            </tr>
                        </thead>
                    <tbody>';
                foreach ($soallist as $f) {

                    $id = encrypt($f->id);


                    if ($access_user->edit == 't' || $access_user->delete == 't') {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'N\')" style="cursor:pointer;"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'Y\')" style="cursor:pointer;"></i>';
                        }
                    } else {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger"></i>';
                        }
                    }

                    $out .= '<tr>
                                <td  class="text-center" style="vertical-align:top;">' . ++$no . '.</td>
                                <td>' . $f->pilihan_1 . '</td>
                                <td>' . $f->pilihan_2 . '</td>
                                <td>' . $f->pilihan_3 . '</td>
                                <td>' . $f->pilihan_4 . '</td>
                                
                                <td class="text-center">' . $active . '</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog"></i><span class="caret"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                        <li>
                                        <div class="row">
                                        <div class="btn-group-vertical">';
                    if ($access_user->edit == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                    }
                    if ($access_user->delete == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="delSoal(\'' . encrypt($table) . '\',\'' . encrypt($f->id) . '\')">Delete</button>';
                    }

                    $out .= '</td>
                            </tr>';
                }

                $out .= '</tbody></table>';
            }
        } else if (in_array($table, $arrtabel_option3)) {
            $no = 0;
            if (!empty($soallist)) {

                foreach ($soallist as $f) {

                    $out .= '<div class="card">
                                <div class="card-header">
                                    <h3 class="card-title"><strong>' . ++$no . '.</strong></h3>
                                    <div class="card-tools">

                                        <div class="btn-group">
                                            <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-cog"></i><span class="caret"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                                <li>
                                                    <div class="row">
                                                        <div class="btn-group-vertical">';
                    if ($access_user->edit == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                    }

                    if ($access_user->delete == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="delSoal(\'' . encrypt($table) . '\',\'' . encrypt($f->id) . '\')">Delete</button>';
                    }

                    $out .= '</div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>';


                    $id = encrypt($f->id);

                    if ($access_user->edit == 't' || $access_user->delete == 't') {
                        if ($f->is_active == 'Y') {
                            $out .= '<button class="btn btn-success btn-xs ml-1" type="button" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'N\')">
                                        <span class="text-white">Active</span>
                                    </button>';
                        } else {
                            $out .= '<button class="btn btn-danger btn-xs ml-1" type="button" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'Y\')">
                                        <span class="text-white">Not Active</span>
                                    </button>';
                        }
                    } else {
                        if ($f->is_active == 'Y') {
                            $out .= '<button class="btn btn-success btn-xs ml-1" type="button">
                                        <span class="text-white">Active</span>
                                    </button>';
                        } else {
                            $out .= '<button class="btn btn-danger btn-xs ml-1" type="button">
                                        <span class="text-white">Not Active</span>
                                    </button>';
                        }
                    }


                    $out .= '<button type="button" class="btn btn-default btn-xs ml-1" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>';

                    $out .= '</div>
                                </div>
                                <div class="card-body">';

                    if (!empty($f->pernyataan)) {
                        $out .= '<p><strong>Pernyataan :</strong></p>' . $f->pernyataan;
                        $out .= '<p>&nbsp;<p>';
                    }


                    $out .= '<p><strong>Soal :</strong><br>' . $f->soal . '</p>';

                    for ($i = 'A'; $i <= 'D'; $i++) {
                        $label = 'pilihan_' . strtolower($i);

                        $jawaban = $f->kunci_jawaban == $i ? '<i class="fa fa-check text-success"></i>' : '';

                        $out .= '<div class="row"><div class="col-md-12">' . $i . '. ' . $f->$label . ' ' . $jawaban . '</div></div>';
                    }


                    $out .= '   </div>    
                            </div>';

                }

            }
        } else if (in_array($table, $arrtabel_deret2)) {
            $no = 0;
            if (!empty($soallist)) {
                $out .= '<table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th class="text-right">Deret 1</th>
                                <th class="text-right">Deret 2</th>
                                <th class="text-right">Deret 3</th>
                                <th class="text-right">Deret 4</th>
                                <th class="text-right">Deret 5</th>
                                <th class="text-right">Deret 6</th>
                                <th class="text-right">Deret 7</th>
                                <th class="text-right" width="100px">Jawaban</th>
                                <th class="text-center" width="70px">Aktif</th>
                                <th class="text-center" width="70px">Aksi</th>
                            </tr>
                        </thead>
                    <tbody>';
                foreach ($soallist as $f) {

                    $id = encrypt($f->id);

                    if ($access_user->edit == 't' || $access_user->delete == 't') {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'N\')" style="cursor:pointer;"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'Y\')" style="cursor:pointer;"></i>';
                        }
                    } else {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger"></i>';
                        }
                    }


                    $out .= '<tr>
                                <td  class="text-center" style="vertical-align:top;">' . ++$no . '.</td>
                                <td class="text-right">' . $f->deret_1 . '</td>
                                <td class="text-right">' . $f->deret_2 . '</td>
                                <td class="text-right">' . $f->deret_3 . '</td>
                                <td class="text-right">' . $f->deret_4 . '</td>
                                <td class="text-right">' . $f->deret_5 . '</td>
                                <td class="text-right">' . $f->deret_6 . '</td>
                                <td class="text-right">' . $f->deret_7 . '</td>
                                <td class="text-right">' . $f->kunci_jawaban . '</td>
                                <td class="text-center">' . $active . '</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog"></i><span class="caret"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                        <li>
                                        <div class="row">
                                        <div class="btn-group-vertical">';
                    if ($access_user->edit == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                    }
                    if ($access_user->delete == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="delSoal(\'' . encrypt($table) . '\',\'' . encrypt($f->id) . '\')">Delete</button>';
                    }

                    $out .= '</td>
                            </tr>';
                }

                $out .= '</tbody></table>';
            }
        } else if (in_array($table, $arrtabel_ist_9)) {

            if ($operan == '=') {
                $no = 0;
                if (!empty($soallist)) {

                    foreach ($soallist as $f) {

                        $out .= '<div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title"><strong>' . ++$no . '.</strong></h3>
                                        <div class="card-tools">
    
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-cog"></i><span class="caret"></span>
                                                    <span class="sr-only">Toggle Dropdown</span>
                                                </button>
                                                <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                                    <li>
                                                        <div class="row">
                                                            <div class="btn-group-vertical">';
                        if ($access_user->edit == 't') {
                            $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                        }

                        if ($access_user->delete == 't') {
                            $out .= '<button class="btn btn-default" type="button" onclick="delSoal(\'' . encrypt($table) . '\',\'' . encrypt($f->id) . '\')">Delete</button>';
                        }

                        $out .= '</div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>';


                        $id = encrypt($f->id);

                        if ($access_user->edit == 't' || $access_user->delete == 't') {
                            if ($f->is_active == 'Y') {
                                $out .= '<button class="btn btn-success btn-xs ml-1" type="button" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'N\')">
                                            <span class="text-white">Active</span>
                                        </button>';
                            } else {
                                $out .= '<button class="btn btn-danger btn-xs ml-1" type="button" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'Y\')">
                                            <span class="text-white">Not Active</span>
                                        </button>';
                            }
                        } else {
                            if ($f->is_active == 'Y') {
                                $out .= '<button class="btn btn-success btn-xs ml-1" type="button">
                                            <span class="text-white">Active</span>
                                        </button>';
                            } else {
                                $out .= '<button class="btn btn-danger btn-xs ml-1" type="button">
                                            <span class="text-white">Not Active</span>
                                        </button>';
                            }
                        }


                        $out .= '<button type="button" class="btn btn-default btn-xs ml-1" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>';

                        $out .= '</div>
                                    </div>
                                    <div class="card-body">';

                        if (!empty($f->pernyataan)) {
                            $out .= '<p><strong>Pernyataan :</strong></p>' . $f->pernyataan;
                            $out .= '<p>&nbsp;<p>';
                        }


                        $out .= '<p><strong>Soal :</strong><br>' . $f->soal . '</p>';

                        for ($i = 'A'; $i <= 'E'; $i++) {
                            $label = 'pilihan_' . strtolower($i);

                            $jawaban = $f->kunci_jawaban == $i ? '<i class="fa fa-check text-success"></i>' : '';

                            $out .= '<div class="row"><div class="col-md-12">' . $i . '. ' . $f->$label . ' ' . $jawaban . '</div></div>';
                        }


                        $out .= '   </div>    
                                </div>';

                    }

                }
            } else {

                $no = 0;
                if (!empty($soallist)) {

                    foreach ($soallist as $f) {

                        $out .= '<div class="card">
                                <div class="card-header">
                                    <div class="card-tools">

                                        <div class="btn-group">
                                            <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-cog"></i><span class="caret"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                                <li>
                                                    <div class="row">
                                                        <div class="btn-group-vertical">';
                        if ($access_user->edit == 't') {
                            $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                        }

                        $out .= '</div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>';


                        $out .= '</div>
                                </div>
                                <div class="card-body">
                                    ' . $f->pernyataan . '
                                </div>    
                                </div>';

                    }

                }
            }
        } else if (in_array($table, $arrtabel_ist_78)) {
            $no = 0;
            if (!empty($soallist)) {
                $out .= '<table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th>Pilihan</th>
                                <th>Soal</th>
                                <th class="text-center" width="130px">kunci Jawaban</th>
                                <th class="text-center" width="70px">Aktif</th>
                                <th class="text-center" width="70px">Aksi</th>
                            </tr>
                        </thead>
                    <tbody>';
                foreach ($soallist as $f) {

                    $id = encrypt($f->id);

                    if ($access_user->edit == 't' || $access_user->delete == 't') {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'N\')" style="cursor:pointer;"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger" onClick="ChangeActive(\'' . $table . '\',\'' . $id . '\',\'Y\')" style="cursor:pointer;"></i>';
                        }
                    } else {
                        if ($f->is_active == 'Y') {
                            $active = '<i class="fas fa-check text-success"></i>';
                        } else {
                            $active = '<i class="fas fa-times text-danger"></i>';
                        }
                    }


                    $out .= '<tr>
                                <td  class="text-center" style="vertical-align:top;">' . ++$no . '.</td>
                                <td>
                                    <img src="' . asset($f->pilihan) . '" alt="Contoh Pilihan" class="img-thumbnail"
                                    style="width:auto;height:150px;">
                                </td>
                                <td>
                                    <img src="' . asset($f->soal) . '" alt="Contoh Soal" class="img-thumbnail"
                                    style="width:auto;height:150px;">
                                </td>
                                <td class="text-center">' . $f->kunci_jawaban . '</td>
                                <td class="text-center">' . $active . '</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog"></i><span class="caret"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu" style="min-width:60px">
                                        <li>
                                        <div class="row">
                                        <div class="btn-group-vertical">';
                    if ($access_user->edit == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="showModal(\'' . encrypt($f->is_question) . '\',\'' . encrypt($kat->id) . '\',\'' . encrypt($f->id) . '\')">Edit</button>';
                    }
                    if ($access_user->delete == 't') {
                        $out .= '<button class="btn btn-default" type="button" onclick="delSoal(\'' . encrypt($table) . '\',\'' . encrypt($f->id) . '\')">Delete</button>';
                    }

                    $out .= '</td>
                            </tr>';
                }

                $out .= '</tbody></table>';
            }
        } else {
            $out .= '<div class="callout callout-warning">
                            <h5>Soal tidak ditemukan.</h5>
                        </div>';
        }

        return $out;
    }

    public function updatestatus(Request $request)
    {
        $id = decrypt($request->id);
        $table = $request->table;
        $sts = $request->sts;

        try {
            DB::table($table)->where('id', $id)->update(array('is_active' => $sts));

            return response()->json([
                'status' => 'success',
                'message' => 'Updated Successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Updated Failed :' . $e->getMessage()
            ]);
        }
    }

    public function getformsoal(Request $request)
    {
        $header = decrypt($request->header);
        $idsoal = !empty(decrypt($request->id)) ? decrypt($request->id) : '';
        $question = decrypt($request->question);

        $mdltitle = $question == 'Y' ? 'Form Soal Test' : 'Form Soal Latihan';
        $mode = empty($idsoal) ? 'add' : 'edit';
        $btnlabel = empty($idsoal) ? 'Simpan' : 'Ubah';

        $kattest = Ts_kategori_test::find($header);

        $table = $kattest->kat_tabel;


        $arrtabel_essai = array('ts_soal1s', 'ts_soal18s');
        $arrtabel_option1 = array('ts_soal2s', 'ts_soal4s', 'ts_soal14s', 'ts_soal15s', 'ts_soal16s');
        $arrtabel_deret1 = array('ts_soal3s');
        $arrtabel_option3 = array('ts_soal5s');
        $arrtabel_disc1 = array('ts_soal6s');
        $arrtabel_option7 = array('ts_soal7s');
        $arrtabel_option12 = array('ts_soal12s', 'ts_soal13s');
        $arrtabel_cfit1 = array('ts_soal8s', 'ts_soal10s', 'ts_soal11s');
        $arrtabel_cfit2 = array('ts_soal9s');
        $arrtabel_essai2 = array('ts_soal17s');
        $arrtabel_deret2 = array('ts_soal19s');
        $arrtabel_ist_9 = array('ts_soal22s');
        $arrtabel_ist_78 = array('ts_soal20s', 'ts_soal21s');


        $out = '';
        if (in_array($table, $arrtabel_essai)) {

            if (empty($idsoal)) {
                $soal = '';
                $kunci_jawaban = '';
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $soal = $f->soal;
                $kunci_jawaban = $f->kunci_jawaban;
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }


            $out .= '<div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="soal">Soal :</label>
                                <textarea type="text" id="soal" name="soal" class="form-control form-control-sm" required rows="3">' . $soal . '</textarea>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="kunci_jawaban">Kunci Jawaban :</label>
                                <input type="text" id="kunci_jawaban" name="kunci_jawaban"  value="' . $kunci_jawaban . '" class="form-control form-control-sm text-right" required onkeyup="hanyanumerik(this.id,this.value);">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_option1)) {

            if ($table == 'ts_soal2s') {
                $pilihan = $this->array_options(4);
            } else {
                $pilihan = $this->array_options(5);
            }

            if (empty($idsoal)) {
                $soal = '';
                $kunci_jawaban = '';
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $soal = $f->soal;
                $kunci_jawaban = $f->kunci_jawaban;
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }


            $out .= '<div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="soal">Soal :</label>
                                <textarea type="text" id="soal" name="soal" class="form-control form-control-sm" required rows="2">' . $soal . '</textarea>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="row">
                        <div class="col-md-12">
                            <label for="kunci_jawaban">Pilihan :</label>
                            <table class="table table-sm table-bordered">';
            foreach ($pilihan as $opt) {

                $label_opt = 'pilihan_' . strtolower($opt);

                $isiopt = !empty($idsoal) ? $f->$label_opt : '';

                $out .= '<tr>
                                            <td width="50px" align="center">
                                                <button type="button" class="btn btn-sm btn-danger text-sm" style="width:30px;">
                                                ' . $opt . '
                                                </button>
                                            </td>
                                            <td>
                                                <input type="text" id="' . $label_opt . '" name="' . $label_opt . '" class="form-control form-control-sm" required value="' . $isiopt . '">
                                            </td>
                                        </tr>';
            }
            $out .= '</table>
                        </div>';

            $out .= '</div>';


            $out .= '<div class="row mt-2">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="kunci_jawaban">Kunci Jawaban :</label>
                                <select name="kunci_jawaban" id="kunci_jawaban" class="form-control select2 form-control-sm" style="width: 100%;">';
            foreach ($pilihan as $opt) {

                if (!empty($idsoal)) {
                    $selected = $f->kunci_jawaban == $opt ? 'selected' : '';
                } else {
                    $selected = '';
                }

                $out .= '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
            }
            $out .= '                    </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_deret1)) {


            if (empty($idsoal)) {
                $deret_1 = '';
                $deret_2 = '';
                $deret_3 = '';
                $deret_4 = '';
                $deret_5 = '';
                $deret_6 = '';
                $kunci_jawaban1 = '';
                $kunci_jawaban2 = '';
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);

                $deret_1 = $f->deret_1;
                $deret_2 = $f->deret_2;
                $deret_3 = $f->deret_3;
                $deret_4 = $f->deret_4;
                $deret_5 = $f->deret_5;
                $deret_6 = $f->deret_6;
                $kunci_jawaban1 = $f->kunci_jawaban1;
                $kunci_jawaban2 = $f->kunci_jawaban2;


                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }


            $out .= '<div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <table class="table table-hover table-bordered" style="width:100%;">
                                    <tr>
                                        <td class="text-right text-bold">Deret 1</td>
                                        <td class="text-right text-bold">Deret 2</td>
                                        <td class="text-right text-bold">Deret 3</td>
                                        <td class="text-right text-bold">Deret 4</td>
                                        <td class="text-right text-bold">Deret 5</td>
                                        <td class="text-right text-bold">Deret 6</td>
                                        <td class="text-right text-bold">Jawaban 1</td>
                                        <td class="text-right text-bold">Jawaban 2</td>
                                    </tr>
                                    <tr>
                                        <td class="text-right"><input type="text" id="deret_1" name="deret_1" class="form-control form-control-sm text-right" required value="' . $deret_1 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_2" name="deret_2" class="form-control form-control-sm text-right" required value="' . $deret_2 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_3" name="deret_3" class="form-control form-control-sm text-right" required value="' . $deret_3 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_4" name="deret_4" class="form-control form-control-sm text-right" required value="' . $deret_4 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_5" name="deret_5" class="form-control form-control-sm text-right" required value="' . $deret_5 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_6" name="deret_6" class="form-control form-control-sm text-right" required value="' . $deret_6 . '"></td>
                                        <td class="text-right"><input type="text" id="kunci_jawaban1" name="kunci_jawaban1" class="form-control form-control-sm text-right" required value="' . $kunci_jawaban1 . '"></td>
                                        <td class="text-right"><input type="text" id="kunci_jawaban2" name="kunci_jawaban2" class="form-control form-control-sm text-right" required value="' . $kunci_jawaban2 . '"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>';




            $out .= '<div class="row mt-2">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_option3)) {

            $pilihan = $this->array_options(4);

            if (empty($idsoal)) {
                $pernyataan = '';
                $soal = '';
                $kunci_jawaban = '';
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $soal = $f->soal;
                $pernyataan = $f->pernyataan;
                $kunci_jawaban = $f->kunci_jawaban;
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }

            $out .= '<div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="soal">Pernyataan :</label>
                                <textarea id="pernyataan" name="pernyataan"></textarea>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="soal">Soal :</label>
                                <textarea id="soal" name="soal"></textarea>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="row">
                        <div class="col-md-12">
                            <label for="kunci_jawaban">Pilihan :</label>
                            <table class="table table-sm table-bordered">';
            foreach ($pilihan as $opt) {

                $label_opt = 'pilihan_' . strtolower($opt);

                $isiopt = !empty($idsoal) ? $f->$label_opt : '';

                $out .= '<tr>
                                            <td width="50px" align="center">
                                                <button type="button" class="btn btn-sm btn-danger text-sm" style="width:30px;">
                                                ' . $opt . '
                                                </button>
                                            </td>
                                            <td>
                                                <input type="text" id="' . $label_opt . '" name="' . $label_opt . '" class="form-control form-control-sm" required value="' . $isiopt . '">
                                            </td>
                                        </tr>';
            }
            $out .= '</table>
                        </div>';

            $out .= '</div>';


            $out .= '<div class="row mt-2">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="kunci_jawaban">Kunci Jawaban :</label>
                                <select name="kunci_jawaban" id="kunci_jawaban" class="form-control select2 form-control-sm" style="width: 100%;">';
            foreach ($pilihan as $opt) {

                if (!empty($idsoal)) {
                    $selected = $f->kunci_jawaban == $opt ? 'selected' : '';
                } else {
                    $selected = '';
                }

                $out .= '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
            }
            $out .= '                    </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


            $out .= '<script>
                        $(function() {
                            $(\'#pernyataan\').summernote("code", "' . $pernyataan . '");
                            $(\'#soal\').summernote("code", "' . $soal . '");
                        });
                     </script>';

        } else if (in_array($table, $arrtabel_option7)) {

            $pilihan = $this->array_options(2);

            if (empty($idsoal)) {
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }


            $out .= '<div class="row">
                        <div class="col-md-12">
                            <label for="kunci_jawaban">Pilihan :</label>
                            <table class="table table-sm table-bordered">';
            foreach ($pilihan as $opt) {

                $label_opt = 'pilihan_' . strtolower($opt);

                $isiopt = !empty($idsoal) ? $f->$label_opt : '';

                $out .= '<tr>
                                            <td width="50px" align="center">
                                                <button type="button" class="btn btn-sm btn-danger text-sm" style="width:30px;">
                                                ' . $opt . '
                                                </button>
                                            </td>
                                            <td>
                                                <input type="text" id="' . $label_opt . '" name="' . $label_opt . '" class="form-control form-control-sm" required value="' . $isiopt . '">
                                            </td>
                                        </tr>';
            }
            $out .= '</table>
                        </div>';

            $out .= '</div>';


            $out .= '<div class="row mt-2">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_cfit1)) {

            $pilihan = $table == 'ts_soal11s' ? $this->array_options(5) : $this->array_options(6);

            if (empty($idsoal)) {
                $select_y = '';
                $select_n = '';
                $labeledit = '';

            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
                $labeledit = '<span class="text-danger">*Biarkan kosong jika tidak mengubah soal</span>';

                $out .= '<div class="row">
                            <div class="col-md-12">
                                <img src="' . asset($f->soal) . '" alt="Soal" class="img-thumbnail">
                            </div>
                        </div>';
            }

            $out .= '<div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="file">Soal :</label>
                                    <input type="file" id="soal" name="soal" class="form-control form-control-sm" required accept="image/png, image/jpeg">
                                    <br>
                                    ' . $labeledit . '
                                    <br>
                                    <span class="text-danger">*File type : jpg, jpeg</span>
                                    <br>
                                    <span class="text-danger">*Maksimal : 1MB</span>
                                </div>
                            </div>
                        </div>';



            $out .= '<div class="row mt-2">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="kunci_jawaban">Kunci Jawaban :</label>
                                <select name="kunci_jawaban" id="kunci_jawaban" class="form-control select2 form-control-sm" style="width: 100%;">';
            foreach ($pilihan as $opt) {

                if (!empty($idsoal)) {
                    $selected = $f->kunci_jawaban == $opt ? 'selected' : '';
                } else {
                    $selected = '';
                }

                $out .= '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
            }

            $out .= '</select></div></div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_cfit2)) {

            $pilihan = $this->array_options(5);

            if (empty($idsoal)) {
                $select_y = '';
                $select_n = '';
                $labeledit = '';

                $kunci_jawaban1 = '';
                $kunci_jawaban2 = '';

            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);

                $kunci_jawaban = !empty($f->kunci_jawaban) ? explode(',', $f->kunci_jawaban) : 'A,A';
                $kunci_jawaban1 = $kunci_jawaban[0];
                $kunci_jawaban2 = $kunci_jawaban[1];

                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
                $labeledit = '<span class="text-danger">*Biarkan kosong jika tidak mengubah soal</span>';

                $out .= '<div class="row">
                            <div class="col-md-12">
                                <img src="' . asset($f->soal) . '" alt="Soal" class="img-thumbnail">
                            </div>
                        </div>';
            }

            $out .= '<div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="file">Soal :</label>
                                    <input type="file" id="soal" name="soal" class="form-control form-control-sm" required accept="image/png, image/jpeg">
                                    <br>
                                    ' . $labeledit . '
                                    <br>
                                    <span class="text-danger">*File type : jpg, jpeg</span>
                                    <br>
                                    <span class="text-danger">*Maksimal : 1MB</span>
                                </div>
                            </div>
                        </div>';



            $out .= '<div class="row mt-2">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="kunci_jawaban1">Kunci Jawaban 1 :</label>
                                <select name="kunci_jawaban1" id="kunci_jawaban1" class="form-control select2 form-control-sm" style="width: 100%;">';
            foreach ($pilihan as $opt) {

                if (!empty($idsoal)) {
                    $selected = $kunci_jawaban1 == $opt ? 'selected' : '';
                } else {
                    $selected = '';
                }

                $out .= '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
            }

            $out .= '</select></div></div>';

            $out .= '<div class="col-md-3">
                            <div class="form-group">
                                <label for="kunci_jawaban2">Kunci Jawaban 2 :</label>
                                <select name="kunci_jawaban2" id="kunci_jawaban2" class="form-control select2 form-control-sm" style="width: 100%;">';
            foreach ($pilihan as $opt) {

                if (!empty($idsoal)) {
                    $selected = $kunci_jawaban2 == $opt ? 'selected' : '';
                } else {
                    $selected = '';
                }

                $out .= '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
            }

            $out .= '</select></div></div>';

            $out .= '<div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_option12)) {

            $pilihan = $this->array_options(2);

            if (empty($idsoal)) {
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }


            $out .= '<div class="row">
                        <div class="col-md-12">
                            <label for="kunci_jawaban">Pilihan :</label>
                            <table class="table table-sm table-bordered">';
            foreach ($pilihan as $opt) {

                $label_opt = 'pilihan_' . strtolower($opt);

                $isiopt = !empty($idsoal) ? $f->$label_opt : '';

                $out .= '<tr>
                                            <td width="50px" align="center">
                                                <button type="button" class="btn btn-sm btn-danger text-sm" style="width:30px;">
                                                ' . $opt . '
                                                </button>
                                            </td>
                                            <td>
                                                <textarea type="text" id="' . $label_opt . '" name="' . $label_opt . '" class="form-control form-control-sm" required rows="3">' . $isiopt . '</textarea>
                                            </td>
                                        </tr>';
            }
            $out .= '</table>
                        </div>';

            $out .= '</div>';


            $out .= '<div class="row mt-2">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_disc1)) {

            $pilihan = 4;

            if (empty($idsoal)) {
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }


            $out .= '<div class="row">
                        <div class="col-md-12">
                            <label for="kunci_jawaban">Pilihan :</label>
                            <table class="table table-sm table-bordered">';

            for ($opt = 1; $opt <= $pilihan; $opt++) {
                $label_opt = 'pilihan_' . $opt;

                $isiopt = !empty($idsoal) ? $f->$label_opt : '';

                $out .= '<tr>
                                            <td width="50px" align="center">
                                                <button type="button" class="btn btn-sm btn-danger text-sm" style="width:30px;">
                                                ' . $opt . '
                                                </button>
                                            </td>
                                            <td>
                                                <input type="text" id="' . $label_opt . '" name="' . $label_opt . '" class="form-control form-control-sm" required value="' . $isiopt . '">
                                            </td>
                                        </tr>';
            }
            $out .= '</table>
                        </div>';

            $out .= '</div>';


            $out .= '<div class="row mt-2">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_essai2)) {

            if (empty($idsoal)) {
                $soal = '';
                $kunci_jawaban = '';
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $soal = $f->soal;
                $kunci_jawaban = $f->kunci_jawaban;
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }


            $out .= '<div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="soal">Soal :</label>
                                <textarea type="text" id="soal" name="soal" class="form-control form-control-sm" required rows="3">' . $soal . '</textarea>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="kunci_jawaban">Kunci Jawaban :</label>
                                <input type="text" id="kunci_jawaban" name="kunci_jawaban"  value="' . $kunci_jawaban . '" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_deret2)) {


            if (empty($idsoal)) {
                $deret_1 = '';
                $deret_2 = '';
                $deret_3 = '';
                $deret_4 = '';
                $deret_5 = '';
                $deret_6 = '';
                $deret_7 = '';
                $kunci_jawaban = '';
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);

                $deret_1 = $f->deret_1;
                $deret_2 = $f->deret_2;
                $deret_3 = $f->deret_3;
                $deret_4 = $f->deret_4;
                $deret_5 = $f->deret_5;
                $deret_6 = $f->deret_6;
                $deret_7 = $f->deret_7;
                $kunci_jawaban = $f->kunci_jawaban;


                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }


            $out .= '<div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <table class="table table-hover table-bordered" style="width:100%;">
                                    <tr>
                                        <td class="text-right text-bold">Deret 1</td>
                                        <td class="text-right text-bold">Deret 2</td>
                                        <td class="text-right text-bold">Deret 3</td>
                                        <td class="text-right text-bold">Deret 4</td>
                                        <td class="text-right text-bold">Deret 5</td>
                                        <td class="text-right text-bold">Deret 6</td>
                                        <td class="text-right text-bold">Deret 7</td>
                                        <td class="text-right text-bold">Jawaban</td>
                                    </tr>
                                    <tr>
                                        <td class="text-right"><input type="text" id="deret_1" name="deret_1" class="form-control form-control-sm text-right" required value="' . $deret_1 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_2" name="deret_2" class="form-control form-control-sm text-right" required value="' . $deret_2 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_3" name="deret_3" class="form-control form-control-sm text-right" required value="' . $deret_3 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_4" name="deret_4" class="form-control form-control-sm text-right" required value="' . $deret_4 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_5" name="deret_5" class="form-control form-control-sm text-right" required value="' . $deret_5 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_6" name="deret_6" class="form-control form-control-sm text-right" required value="' . $deret_6 . '"></td>
                                        <td class="text-right"><input type="text" id="deret_7" name="deret_7" class="form-control form-control-sm text-right" required value="' . $deret_7 . '"></td>
                                        <td class="text-right"><input type="text" id="kunci_jawaban" name="kunci_jawaban" class="form-control form-control-sm text-right" required value="' . $kunci_jawaban . '"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>';




            $out .= '<div class="row mt-2">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else if (in_array($table, $arrtabel_ist_9)) {

            if ($question == 'N') {
                $display = "style='display:none'";
                $displaysoal = '';
                $required = "";
            } else {
                $display = '';
                $displaysoal = "style='display:none'";
                $required = 'required';
            }


            $pilihan = $this->array_options(5);

            if (empty($idsoal)) {
                $pernyataan = '';
                $soal = '';
                $kunci_jawaban = '';
                $select_y = '';
                $select_n = '';
            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $soal = $f->soal;
                $pernyataan = $f->pernyataan;
                $kunci_jawaban = $f->kunci_jawaban;
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
            }





            $out .= '<div class="row" ' . $displaysoal . '>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="soal">Pernyataan :</label>
                                <textarea id="pernyataan" name="pernyataan"></textarea>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="row" ' . $display . '>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="soal">Soal :</label>
                                <input type="text" id="soal" name="soal" class="form-control form-control-sm" ' . $required . ' value="' . $soal . '">
                            </div>
                        </div>
                    </div>';




            $out .= '<div class="row" ' . $display . '>
                        <div class="col-md-12">
                            <label for="kunci_jawaban">Pilihan :</label>
                            <table class="table table-sm table-bordered">';
            foreach ($pilihan as $opt) {

                $label_opt = 'pilihan_' . strtolower($opt);

                $isiopt = !empty($idsoal) ? $f->$label_opt : '';

                $out .= '<tr>
                                            <td width="50px" align="center">
                                                <button type="button" class="btn btn-sm btn-danger text-sm" style="width:30px;">
                                                ' . $opt . '
                                                </button>
                                            </td>
                                            <td>
                                                <input type="text" id="' . $label_opt . '" name="' . $label_opt . '" class="form-control form-control-sm" ' . $required . ' value="' . $isiopt . '">
                                            </td>
                                        </tr>';
            }
            $out .= '</table>
                        </div>';

            $out .= '</div>';




            $out .= '<div class="row mt-2" ' . $display . '>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="kunci_jawaban">Kunci Jawaban :</label>
                                <select name="kunci_jawaban" id="kunci_jawaban" class="form-control select2 form-control-sm" style="width: 100%;">';
            foreach ($pilihan as $opt) {

                if (!empty($idsoal)) {
                    $selected = $f->kunci_jawaban == $opt ? 'selected' : '';
                } else {
                    $selected = '';
                }

                $out .= '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
            }
            $out .= '                    </select>
                            </div>
                        </div>';



            $out .= '<div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';



            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


            $out .= '<script>
                        $(function() {
                            $(\'#pernyataan\').summernote("code", "' . $pernyataan . '");
                        });
                     </script>';

        } else if (in_array($table, $arrtabel_ist_78)) {

            $pilihan = $this->array_options(5);

            if (empty($idsoal)) {
                $select_y = '';
                $select_n = '';
                $labeledit = '';
                $gambarpilihan = '';
                $gambarsoal = '';

            } else {

                $f = DB::table($table)->where('id', '=', $idsoal)->first();

                $idsoal = encrypt($f->id);
                $select_y = $f->is_active == 'Y' ? 'selected' : '';
                $select_n = $f->is_active == 'N' ? 'selected' : '';
                $labeledit = '<span class="text-danger">*Biarkan kosong jika tidak mengubah soal</span>';

                $gambarpilihan = '<div class="row">
                                    <div class="col-md-12">
                                        <img src="' . asset($f->pilihan) . '" alt="Pilihan" class="img-thumbnail">
                                    </div>
                                </div>';

                $gambarsoal = '<div class="row">
                                    <div class="col-md-12">
                                        <img src="' . asset($f->soal) . '" alt="Soal" class="img-thumbnail">
                                    </div>
                                </div>';
            }

            $out .= $gambarpilihan;

            $out .= '<div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="file">Pilihan :</label>
                                    <input type="file" id="pilihan" name="pilihan" class="form-control form-control-sm" required accept="image/png, image/jpeg">
                                    <br>
                                    ' . $labeledit . '
                                </div>
                            </div>
                        </div>';


            $out .= $gambarsoal;

            $out .= '<div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="file">Soal :</label>
                                    <input type="file" id="soal" name="soal" class="form-control form-control-sm" required accept="image/png, image/jpeg">
                                    <br>
                                    ' . $labeledit . '
                                    <br>
                                    <span class="text-danger">*File type : jpg, jpeg</span>
                                    <br>
                                    <span class="text-danger">*Maksimal : 1MB</span>
                                </div>
                            </div>
                        </div>';



            $out .= '<div class="row mt-2">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="kunci_jawaban">Kunci Jawaban :</label>
                                <select name="kunci_jawaban" id="kunci_jawaban" class="form-control select2 form-control-sm" style="width: 100%;">';
            foreach ($pilihan as $opt) {

                if (!empty($idsoal)) {
                    $selected = $f->kunci_jawaban == $opt ? 'selected' : '';
                } else {
                    $selected = '';
                }

                $out .= '<option value="' . $opt . '" ' . $selected . '>' . $opt . '</option>';
            }

            $out .= '</select></div></div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="is_active">Aktif :</label>
                                <select name="is_active" class="form-control select2 form-control-sm" id="is_active" style="width: 100%;">
                                    <option value="Y" ' . $select_y . '>Y</option>
                                    <option value="N" ' . $select_n . '>N</option>
                                </select>
                            </div>
                        </div>
                    </div>';

            $out .= '<div class="form-group">
                            <input type="hidden" id="is_question" name="is_question" value="' . $question . '" readonly>
                            <input type="hidden" id="id" name="id" value="' . $idsoal . '" readonly>
                            <input type="hidden" id="mode" name="mode" value="' . $mode . '" readonly>
                            <input type="hidden" id="table" name="table" value="' . encrypt($table) . '" readonly>
                            
                        </div>';


        } else {
            $out .= '<div class="callout callout-warning">
                        <h5>Soal tidak ditemukan.</h5>
                    </div>';
        }

        return response()->json([
            'mdltitle' => $mdltitle,
            'btnlabel' => $btnlabel,
            'formlist' => $out
        ]);
    }


    public function savesoal(Request $request)
    {

        $arrtabel_essai = array('ts_soal1s', 'ts_soal18s');
        $arrtabel_option1 = array('ts_soal2s');
        $arrtabel_option2 = array('ts_soal4s', 'ts_soal14s', 'ts_soal15s', 'ts_soal16s');
        $arrtabel_option3 = array('ts_soal5s');
        $arrtabel_deret1 = array('ts_soal3s');
        $arrtabel_disc1 = array('ts_soal6s');
        $arrtabel_option7 = array('ts_soal7s', 'ts_soal12s', 'ts_soal13s');
        $arrtabel_cfit1 = array('ts_soal8s', 'ts_soal10s', 'ts_soal11s');
        $arrtabel_cfit2 = array('ts_soal9s');
        $arrtabel_essai2 = array('ts_soal17s');
        $arrtabel_deret2 = array('ts_soal19s');
        $arrtabel_ist_9 = array('ts_soal22s');
        $arrtabel_ist_78 = array('ts_soal20s', 'ts_soal21s');



        $table = decrypt($request->table);

        $id = !empty($request->id) ? decrypt($request->id) : '';

        $user = Auth::user()->username;

        if (in_array($table, $arrtabel_essai)) {

            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban' => 'required|integer',
                        'is_active' => 'required',
                    ]
                );

                try {

                    DB::statement(
                        "INSERT INTO $table (id,soal, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->soal','$request->kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban' => 'required|integer',
                        'is_active' => 'required',
                    ]
                );

                try {
                    DB::statement(
                        "UPDATE $table SET soal='$request->soal', kunci_jawaban='$request->kunci_jawaban', is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_option1)) {

            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban' => 'required',
                        'pilihan_a' => 'required',
                        'pilihan_b' => 'required',
                        'pilihan_c' => 'required',
                        'pilihan_d' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {

                    DB::statement(
                        "INSERT INTO $table (id,soal, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->soal','$request->pilihan_a','$request->pilihan_b','$request->pilihan_c','$request->pilihan_d','$request->kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban' => 'required',
                        'pilihan_a' => 'required',
                        'pilihan_b' => 'required',
                        'pilihan_c' => 'required',
                        'pilihan_d' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {
                    DB::statement(
                        "UPDATE $table SET soal='$request->soal', kunci_jawaban='$request->kunci_jawaban', 
                            pilihan_a='$request->pilihan_a', pilihan_b='$request->pilihan_b', pilihan_c='$request->pilihan_c', pilihan_d='$request->pilihan_d', 
                            is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_deret1)) {

            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'deret_1' => 'required',
                        'deret_2' => 'required',
                        'deret_3' => 'required',
                        'deret_4' => 'required',
                        'deret_5' => 'required',
                        'deret_6' => 'required',
                        'kunci_jawaban1' => 'required',
                        'kunci_jawaban2' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {

                    DB::statement(
                        "INSERT INTO $table (id,deret_1, deret_2, deret_3, deret_4, deret_5, deret_6, kunci_jawaban1, kunci_jawaban2, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->deret_1','$request->deret_2','$request->deret_3','$request->deret_4','$request->deret_5','$request->deret_6','$request->kunci_jawaban1','$request->kunci_jawaban2','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'deret_1' => 'required',
                        'deret_2' => 'required',
                        'deret_3' => 'required',
                        'deret_4' => 'required',
                        'deret_5' => 'required',
                        'deret_6' => 'required',
                        'kunci_jawaban1' => 'required',
                        'kunci_jawaban2' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {
                    DB::statement(
                        "UPDATE $table SET deret_1='$request->deret_1', deret_2='$request->deret_2', deret_3='$request->deret_3', deret_4='$request->deret_4', 
                        deret_5='$request->deret_5', deret_6='$request->deret_6', kunci_jawaban1='$request->kunci_jawaban1', 
                        kunci_jawaban2='$request->kunci_jawaban2', is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_option2)) {

            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban' => 'required',
                        'pilihan_a' => 'required',
                        'pilihan_b' => 'required',
                        'pilihan_c' => 'required',
                        'pilihan_d' => 'required',
                        'pilihan_e' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {

                    DB::statement(
                        "INSERT INTO $table (id,soal, pilihan_a, pilihan_b, pilihan_c, pilihan_d, pilihan_e, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->soal','$request->pilihan_a','$request->pilihan_b','$request->pilihan_c','$request->pilihan_d','$request->pilihan_e','$request->kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban' => 'required',
                        'pilihan_a' => 'required',
                        'pilihan_b' => 'required',
                        'pilihan_c' => 'required',
                        'pilihan_d' => 'required',
                        'pilihan_e' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {
                    DB::statement(
                        "UPDATE $table SET soal='$request->soal', kunci_jawaban='$request->kunci_jawaban', 
                            pilihan_a='$request->pilihan_a', pilihan_b='$request->pilihan_b', pilihan_c='$request->pilihan_c', pilihan_d='$request->pilihan_d', 
                            pilihan_e='$request->pilihan_e', is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_option3)) {

            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban' => 'required',
                        'pilihan_a' => 'required',
                        'pilihan_b' => 'required',
                        'pilihan_c' => 'required',
                        'pilihan_d' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {

                    DB::statement(
                        "INSERT INTO $table (id, pernyataan, soal, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->pernyataan', '$request->soal','$request->pilihan_a','$request->pilihan_b','$request->pilihan_c','$request->pilihan_d','$request->kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban' => 'required',
                        'pilihan_a' => 'required',
                        'pilihan_b' => 'required',
                        'pilihan_c' => 'required',
                        'pilihan_d' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {
                    DB::statement(
                        "UPDATE $table SET pernyataan='$request->pernyataan', soal='$request->soal', kunci_jawaban='$request->kunci_jawaban', 
                            pilihan_a='$request->pilihan_a', pilihan_b='$request->pilihan_b', pilihan_c='$request->pilihan_c', pilihan_d='$request->pilihan_d', 
                            is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_option7)) {

            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'pilihan_a' => 'required',
                        'pilihan_b' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {

                    DB::statement(
                        "INSERT INTO $table (id, pilihan_a, pilihan_b, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->pilihan_a','$request->pilihan_b','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'pilihan_a' => 'required',
                        'pilihan_b' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {
                    DB::statement(
                        "UPDATE $table SET pilihan_a='$request->pilihan_a', pilihan_b='$request->pilihan_b', is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_cfit1)) {

            $folders = $this->folder_soal($table);


            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban' => 'required',
                        'is_active' => 'required',
                    ]
                );


                if ($request->file('soal')) {
                    $image = $request->soal;
                    $file_name = time() . '.' . $image->getClientOriginalExtension(); //generating unique file name;
                    $destinationPath = public_path('/file_test/' . $folders);
                    $image->move($destinationPath, $file_name);

                    $soal = 'file_test/' . $folders . '/' . $file_name;
                }

                try {

                    DB::statement(
                        "INSERT INTO $table (id, soal, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$soal','$request->kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'kunci_jawaban' => 'required',
                        'is_active' => 'required',
                    ]
                );

                $old = DB::table($table)->where('id', '=', $id)->first();

                if ($request->file('soal')) {


                    $image = $request->soal;

                    if (!empty($image)) {
                        $file_name = time() . '.' . $image->getClientOriginalExtension(); //generating unique file name;
                        $destinationPath = public_path('/file_test/' . $folders);

                        if (File::exists(public_path($old->soal))) {
                            File::delete(public_path($old->soal));
                        }

                        $image->move($destinationPath, $file_name);

                        $soal = 'file_test/' . $folders . '/' . $file_name;

                    }

                } else {
                    $soal = $old->soal;
                }

                try {
                    DB::statement(
                        "UPDATE $table SET soal='$soal', kunci_jawaban='$request->kunci_jawaban', is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_cfit2)) {

            $folders = $this->folder_soal($table);


            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'soal' => 'required',
                        'kunci_jawaban1' => 'required',
                        'kunci_jawaban2' => 'required',
                        'is_active' => 'required',
                    ]
                );


                if ($request->file('soal')) {
                    $image = $request->soal;
                    $file_name = time() . '.' . $image->getClientOriginalExtension(); //generating unique file name;
                    $destinationPath = public_path('/file_test/' . $folders);
                    $image->move($destinationPath, $file_name);

                    $soal = 'file_test/' . $folders . '/' . $file_name;
                }

                $idx_1 = UserHelper::get_index_options($request->kunci_jawaban1);
                $idx_2 = UserHelper::get_index_options($request->kunci_jawaban2);

                if ($idx_1 >= $idx_2) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Abjad Jawaban 1 harus lebih kecil dari Jawaban 2.'
                    ]);
                    exit();
                }


                $kunci_jawaban = $request->kunci_jawaban1 . ',' . $request->kunci_jawaban2;

                try {

                    DB::statement(
                        "INSERT INTO $table (id, soal, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$soal','$kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'kunci_jawaban1' => 'required',
                        'kunci_jawaban2' => 'required',
                        'is_active' => 'required',
                    ]
                );

                $old = DB::table($table)->where('id', '=', $id)->first();

                if ($request->file('soal')) {


                    $image = $request->soal;

                    if (!empty($image)) {
                        $file_name = time() . '.' . $image->getClientOriginalExtension(); //generating unique file name;
                        $destinationPath = public_path('/file_test/' . $folders);

                        if (File::exists(public_path($old->soal))) {
                            File::delete(public_path($old->soal));
                        }

                        $image->move($destinationPath, $file_name);

                        $soal = 'file_test/' . $folders . '/' . $file_name;

                    }

                } else {
                    $soal = $old->soal;
                }


                $idx_1 = UserHelper::get_index_options($request->kunci_jawaban1);
                $idx_2 = UserHelper::get_index_options($request->kunci_jawaban2);

                if ($idx_1 >= $idx_2) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Abjad Jawaban 1 harus lebih kecil dari Jawaban 2.'
                    ]);
                    exit();
                }


                $kunci_jawaban = $request->kunci_jawaban1 . ',' . $request->kunci_jawaban2;

                try {
                    DB::statement(
                        "UPDATE $table SET soal='$soal', kunci_jawaban='$kunci_jawaban', is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_disc1)) {

            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'pilihan_1' => 'required',
                        'pilihan_2' => 'required',
                        'pilihan_3' => 'required',
                        'pilihan_4' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {

                    DB::statement(
                        "INSERT INTO $table (id, pilihan_1, pilihan_2, pilihan_3, pilihan_4, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->pilihan_1','$request->pilihan_2','$request->pilihan_3','$request->pilihan_4','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'pilihan_1' => 'required',
                        'pilihan_2' => 'required',
                        'pilihan_3' => 'required',
                        'pilihan_4' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {
                    DB::statement(
                        "UPDATE $table SET pilihan_1='$request->pilihan_1', pilihan_2='$request->pilihan_2', pilihan_3='$request->pilihan_3', pilihan_4='$request->pilihan_4', is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_essai2)) {

            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'soal' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {

                    DB::statement(
                        "INSERT INTO $table (id,soal, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->soal','$request->kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'soal' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {
                    DB::statement(
                        "UPDATE $table SET soal='$request->soal', kunci_jawaban='$request->kunci_jawaban', is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_deret2)) {

            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'deret_1' => 'required',
                        'deret_2' => 'required',
                        'deret_3' => 'required',
                        'deret_4' => 'required',
                        'deret_5' => 'required',
                        'deret_6' => 'required',
                        'deret_7' => 'required',
                        'kunci_jawaban' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {

                    DB::statement(
                        "INSERT INTO $table (id,deret_1, deret_2, deret_3, deret_4, deret_5, deret_6, deret_7, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->deret_1','$request->deret_2','$request->deret_3','$request->deret_4','$request->deret_5','$request->deret_6','$request->deret_7','$request->kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'deret_1' => 'required',
                        'deret_2' => 'required',
                        'deret_3' => 'required',
                        'deret_4' => 'required',
                        'deret_5' => 'required',
                        'deret_6' => 'required',
                        'deret_7' => 'required',
                        'kunci_jawaban' => 'required',
                        'is_active' => 'required',
                    ]
                );

                try {
                    DB::statement(
                        "UPDATE $table SET deret_1='$request->deret_1', deret_2='$request->deret_2', deret_3='$request->deret_3', deret_4='$request->deret_4', 
                        deret_5='$request->deret_5', deret_6='$request->deret_6', deret_7='$request->deret_7', kunci_jawaban='$request->kunci_jawaban', 
                        is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_ist_9)) {

            if ($request->mode == 'add') {

                if ($request->is_question == 'Y') {
                    $request->validate(
                        [
                            'soal' => 'required',
                            'kunci_jawaban' => 'required',
                            'pilihan_a' => 'required',
                            'pilihan_b' => 'required',
                            'pilihan_c' => 'required',
                            'pilihan_d' => 'required',
                            'pilihan_e' => 'required',
                            'is_active' => 'required',
                        ]
                    );
                } else {
                    $request->validate(
                        [
                            'pernyataan' => 'required',
                        ]
                    );
                }


                try {

                    DB::statement(
                        "INSERT INTO $table (id, pernyataan, soal, pilihan_a, pilihan_b, pilihan_c, pilihan_d, pilihan_e, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$request->pernyataan', '$request->soal','$request->pilihan_a','$request->pilihan_b','$request->pilihan_c','$request->pilihan_d','$request->pilihan_e','$request->kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {


                if ($request->is_question == 'Y') {
                    $request->validate(
                        [
                            'soal' => 'required',
                            'kunci_jawaban' => 'required',
                            'pilihan_a' => 'required',
                            'pilihan_b' => 'required',
                            'pilihan_c' => 'required',
                            'pilihan_d' => 'required',
                            'pilihan_e' => 'required',
                            'is_active' => 'required',
                        ]
                    );
                } else {
                    $request->validate(
                        [
                            'pernyataan' => 'required',
                        ]
                    );
                }


                try {
                    DB::statement(
                        "UPDATE $table SET pernyataan='$request->pernyataan', soal='$request->soal', kunci_jawaban='$request->kunci_jawaban', 
                            pilihan_a='$request->pilihan_a', pilihan_b='$request->pilihan_b', pilihan_c='$request->pilihan_c', pilihan_d='$request->pilihan_d', pilihan_e='$request->pilihan_e', 
                            is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else if (in_array($table, $arrtabel_ist_78)) {

            $folders = $this->folder_soal($table);


            if ($request->mode == 'add') {
                $request->validate(
                    [
                        'pilihan' => 'required',
                        'soal' => 'required',
                        'kunci_jawaban' => 'required',
                        'is_active' => 'required',
                    ]
                );


                if ($request->file('pilihan')) {
                    $image = $request->pilihan;
                    $file_name = time() . '0.' . $image->getClientOriginalExtension(); //generating unique file name;
                    $destinationPath = public_path('/file_test/' . $folders);
                    $image->move($destinationPath, $file_name);

                    $pilihan = 'file_test/' . $folders . '/' . $file_name;
                }

                if ($request->file('soal')) {
                    $image = $request->soal;
                    $file_name = time() . '1.' . $image->getClientOriginalExtension(); //generating unique file name;
                    $destinationPath = public_path('/file_test/' . $folders);
                    $image->move($destinationPath, $file_name);

                    $soal = 'file_test/' . $folders . '/' . $file_name;
                }

                try {

                    DB::statement(
                        "INSERT INTO $table (id, pilihan, soal, kunci_jawaban, is_question, is_active, created_by, created_at) 
                     SELECT coalesce(max(id),0)+1,'$pilihan','$soal','$request->kunci_jawaban','$request->is_question','$request->is_active','$user',NOW() FROM $table;"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Inserted Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Inserted Failed.'
                    ]);
                }

            } else {

                $request->validate(
                    [
                        'kunci_jawaban' => 'required',
                        'is_active' => 'required',
                    ]
                );

                $old = DB::table($table)->where('id', '=', $id)->first();


                if ($request->file('pilihan')) {


                    $image = $request->pilihan;

                    if (!empty($image)) {
                        $file_name = time() . '.' . $image->getClientOriginalExtension(); //generating unique file name;
                        $destinationPath = public_path('/file_test/' . $folders);

                        if (File::exists(public_path($old->pilihan))) {
                            File::delete(public_path($old->pilihan));
                        }

                        $image->move($destinationPath, $file_name);

                        $pilihan = 'file_test/' . $folders . '/' . $file_name;

                    }

                } else {
                    $pilihan = $old->pilihan;
                }

                if ($request->file('soal')) {


                    $image = $request->soal;

                    if (!empty($image)) {
                        $file_name = time() . '.' . $image->getClientOriginalExtension(); //generating unique file name;
                        $destinationPath = public_path('/file_test/' . $folders);

                        if (File::exists(public_path($old->soal))) {
                            File::delete(public_path($old->soal));
                        }

                        $image->move($destinationPath, $file_name);

                        $soal = 'file_test/' . $folders . '/' . $file_name;

                    }

                } else {
                    $soal = $old->soal;
                }

                try {
                    DB::statement(
                        "UPDATE $table SET pilihan='$pilihan', soal='$soal', kunci_jawaban='$request->kunci_jawaban', is_active='$request->is_active', updated_by='$user', updated_at=NOW() WHERE id='$id';"
                    );

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Updated Successfully.'
                    ]);
                } catch (Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data Updated Failed.'
                    ]);
                }

            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Table not found.',
            ]);
        }

    }


    public function hapussoal(Request $request)
    {

        $table = decrypt($request->table);
        $id = decrypt($request->id);


        try {


            $arrtabel_gambar = array('ts_soal8s', 'ts_soal9s', 'ts_soal10s', 'ts_soal11s');
            $arrtabel_ist = array('ts_soal20s', 'ts_soal21s');

            if (in_array($table, $arrtabel_gambar)) {
                $old = DB::table($table)->where('id', '=', $id)->first();
                if (File::exists(public_path($old->soal))) {
                    File::delete(public_path($old->soal));
                }
            } else if (in_array($table, $arrtabel_ist)) {
                $old = DB::table($table)->where('id', '=', $id)->first();
                if (File::exists(public_path($old->pilihan))) {
                    File::delete(public_path($old->pilihan));
                }
                if (File::exists(public_path($old->soal))) {
                    File::delete(public_path($old->soal));
                }
            }

            DB::statement("DELETE FROM $table WHERE id = '$id';");

            return response()->json([
                'status' => 'success',
                'message' => 'Data Deleted Successfully.'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Deleted Failed.'
            ]);
        }

    }


    public function array_options($type)
    {
        $out = array();

        $n = 'A';
        for ($i = 1; $i <= $type; $i++) {
            $out[] = $n++;
        }

        return $out;
    }



    public function folder_soal($table = null)
    {
        if ($table == 'ts_soal8s') {
            $folders = 'cfit1';
        } else if ($table == 'ts_soal9s') {
            $folders = 'cfit2';
        } else if ($table == 'ts_soal10s') {
            $folders = 'cfit3';
        } else if ($table == 'ts_soal11s') {
            $folders = 'cfit4';
        } else if ($table == 'ts_soal20s') {
            $folders = 'ist07';
        } else if ($table == 'ts_soal21s') {
            $folders = 'ist08';
        } else {
            $folders = '';
        }
        return $folders;
    }


}