<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App\Models\Ts_infoforuser;
use App\Models\User;
use App\Models\Ts_test_header;
use App\Models\Ts_test_detail;


class HomeController extends Controller
{
    public function index()
    {
        if (Auth::user()->is_admin == 1) {
            return redirect()->route('admin.home');
        }

        //check test status
        if (session()->has('ses_id')) {
            return redirect('dashboard/showtest/' . session()->get('ses_id'));
        }
        //check test status end

        $this->check_test_not_finish();


        $info = Ts_infoforuser::first();

        $data['tab_info'] = array(
            'informations' => $info->informations,
        );

        return view('dashboard', $data);
    }


    public function changepwd(Request $request)
    {

        $datas = User::find(Auth::user()->id);

        $credentials = $request->validate(
            [
                'username' => 'required',
                'password' => 'required|min:6',
            ],
            [
                'username.required' => 'User ID is Required',
                'password.required' => 'Old Password is Required',
                'password.min' => 'Old password must be at least 6 characters long',
            ]
        );

        if (Auth::attempt($credentials)) {

            $request->validate(
                [
                    'newpass' => 'required|min:6',
                ],
                [
                    'newpass.required' => 'New Password is Required',
                    'newpass.min' => 'New password must be at least 6 characters long',
                ]
            );

            try {
                $datas->update([
                    'password' => bcrypt($request->newpass),
                    'reset_password_date' => NOW()
                ]);
                return redirect()->route('dashboard')->with('success', 'Password Reset Successfully');
            } catch (Exception $e) {
                return redirect()->route('dashboard')->with('error', 'Password Reset Failed : ' . $e->getMessage());
            }
        } else {
            return redirect()->route('dashboard')->with('error', 'old password doesn\'t match');
        }
    }

    public function getactivity()
    {

        $datas = Ts_test_header::where('no_ktp', Auth::user()->no_ktp)->orderBy('tgl_mulai', 'desc')->get();

        return DataTables::of($datas)
            ->addIndexColumn()
            ->addColumn('lvl_nama', function ($row) {
                return $row->level_jabatan->lvl_nama;
            })->addColumn('action', function ($row) {

            $id = encrypt($row->id);

            $par_show = URL::to('/dashboard/showactivity') . '/' . $id;

            $menu = "<button class='btn btn-outline-info btn-xs' type='button' onClick=window.location='$par_show'><i class='fas fa-edit'></i> Detail</button>";
            return $menu;
        })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function check_test_not_finish()
    {
        date_default_timezone_set('Asia/Jakarta');

        $data = DB::table('ts_test_details')
            ->join('ts_test_headers', 'ts_test_details.id_header', '=', 'ts_test_headers.id')
            ->where('no_ktp', Auth::user()->no_ktp)
            ->whereNotNull('start_at')
            ->whereNull('finish_at')
            ->orderBy('id')
            ->get('ts_test_details.*');

        if (!empty($data)) {
            foreach ($data as $f) {

                $endtime = date('Y-m-d H:i:s', strtotime("+" . $f->waktu . " minutes", strtotime($f->start_at)));

                if (strtotime($endtime) > strtotime(date('Y-m-d H:i:s'))) {
                    $endtime = date('Y-m-d H:i:s');
                }

                $det = Ts_test_detail::find($f->id);
                $det->update(['finish_at' => $endtime]);
            }
        }
    }

    public function showactivity($id)
    {

        //check test status
        if (session()->has('ses_id')) {
            return redirect('dashboard/showtest/' . session()->get('ses_id'));
        }
        //check test status end

        $this->check_test_not_finish();

        $data['info'] = Ts_infoforuser::first();

        $idtest = decrypt($id);
        $test = Ts_test_header::find($idtest);
        $data['head_'] = $test;

        $user = User::find(Auth::user()->id);
        $data['list_soal'] = Ts_test_detail::where('id_header', $idtest)->orderBy('seq')->get();


        return view('activity', $data);
    }

    public function showtest($id)
    {

        $det = Ts_test_detail::find(decrypt($id));
        $data['det_'] = $det;


        $check = Ts_test_detail::where('id_header', $det->id_header)
            ->where('seq', '<', $det->seq)
            ->where('finish_at', null)
            ->orderBy('seq', 'desc')->first();

        if (!empty($check)) {
            return redirect('dashboard/showactivity/' . encrypt($data['det_']->id_header))
                ->with('error', 'Kerjakan Soal sesuai urutan teratas.');
        }

        if (!empty($data['det_']->finish_at)) {
            return redirect('dashboard/showactivity/' . encrypt($data['det_']->id_header))
                ->with('success', 'This Test is Finished.');
        } else if (session()->has('ses_id')) {
            $ts_body = $this->listsoal($data['det_']->id);
        } else {

            $ts_body = $data['det_']->soal_info->kat_desc . '- Waktu pengerjaan soal ini adalah <b>' . $data['det_']->waktu . ' menit</b>.';

            $ts_body .= "<br><br>";

            $ts_body .= "<button class='btn btn-outline-danger btn-sm mr-2' type='button' onClick=window.location='" . URL::to('/dashboard/showactivity') . '/' . encrypt($data['det_']->id_header) . "'>
                        &laquo; Kembali
                    </button>";

            if ($data['det_']->soal_info->kat_tabel == 'ts_soal22s') {

                $ts_body .= "<button class='btn btn-success btn-sm' type='button' onClick=starttest('$id') id='btn-start'>
                                <i class='fas fa-play-circle'></i> Mulai
                            </button>";
            } else {

                $ts_body .= "<button class='btn btn-warning btn-sm mr-2' type='button' data-toggle='modal' data-target='#modal-lg' onclick='resetformlatihan()'><i class='fas fa-thumbs-up'></i> Latihan</button>";
                $ts_body .= "<button class='btn btn-success btn-sm' type='button' onClick=starttest('$id') id='btn-start' style='display:none;'>
                                <i class='fas fa-play-circle'></i> Mulai
                            </button>";

            }
        }

        $data['ts_body'] = $ts_body;

        $data['ts_latihan'] = $this->latihanform($data['det_']->id);

        return view('showtest', $data);
    }


    function latihanform($id)
    {

        $arrtabel_essai = array('ts_soal1s', 'ts_soal18s');
        $arrtabel_essai2 = array('ts_soal17s');
        $arrtabel_option1 = array('ts_soal2s', 'ts_soal5s');
        $arrtabel_deret1 = array('ts_soal3s');
        $arrtabel_deret2 = array('ts_soal19s');
        $arrtabel_option2 = array('ts_soal4s', 'ts_soal14s', 'ts_soal15s', 'ts_soal16s');
        $arrtabel_disc1 = array('ts_soal6s');
        $arrtabel_option3 = array('ts_soal7s', 'ts_soal12s', 'ts_soal13s');
        $arrtabel_cfit1 = array('ts_soal8s', 'ts_soal10s', 'ts_soal11s');
        $arrtabel_cfit2 = array('ts_soal9s');
        $arrtabel_ist_78 = array('ts_soal20s', 'ts_soal21s');


        $det = Ts_test_detail::find($id);
        $table_soal = $det->soal_info->kat_tabel;

        $checksoal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

        $out = '';
        if (!empty($checksoal)) {

            if (in_array($table_soal, $arrtabel_essai)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                        <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                        <strong>Soal :</strong>
                        <p>
                            ' . $soal->soal . '
                        </p>
                        <hr>
                        <div class="form-group">
                            <label for="jawaban">Jawaban :</label>
                            <input type="text" id="jawaban" name="jawaban" class="form-control form-control-sm col-md-6" required onkeyup="hanyanumerik(this.id,this.value);">
                        </div>';
            } else if (in_array($table_soal, $arrtabel_option1)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                        <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                        <strong>Soal :</strong>
                        <p>
                            ' . $soal->soal . '
                        </p>
                        <hr>
                        <div class="form-group">
                            <label for="jawaban">Jawaban :</label>';

                for ($opt = 'a'; $opt <= 'd'; $opt++) {

                    $optval = 'pilihan_' . $opt;

                    $out .= '<div class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" id="pilihan_' . $opt . '" name="jawaban" value="' . strtoupper($opt) . '">
                                <label for="pilihan_' . $opt . '" class="custom-control-label" style="font-weight: normal;"><b>' . strtoupper($opt) . '.</b> ' . $soal->$optval . '</label>
                            </div>';
                }

                $out .= '</div>';
            } else if (in_array($table_soal, $arrtabel_deret1)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                        <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                        <strong>Soal :</strong>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-2 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_1 . '</button>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_2 . '</button>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_3 . '</button>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_4 . '</button>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_5 . '</button>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_6 . '</button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <input type="text" id="jawaban_1" name="jawaban_1" class="form-control form-control-sm text-bold text-center" onkeyup="hanyanumerik(this.id,this.value);" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <input type="text" id="jawaban_2" name="jawaban_2" class="form-control form-control-sm text-bold text-center" onkeyup="hanyanumerik(this.id,this.value);" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
            } else if (in_array($table_soal, $arrtabel_option2)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                                <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                                <strong>Soal :</strong>
                                <p>
                                    ' . $soal->soal . '
                                </p>
                                <hr>
                                <div class="form-group">
                                    <label for="jawaban">Jawaban :</label>';

                for ($opt = 'a'; $opt <= 'e'; $opt++) {

                    $optval = 'pilihan_' . $opt;

                    $out .= '<div class="custom-control custom-radio">
                                        <input class="custom-control-input" type="radio" id="pilihan_' . $opt . '" name="jawaban" value="' . strtoupper($opt) . '">
                                        <label for="pilihan_' . $opt . '" class="custom-control-label" style="font-weight: normal;"><b>' . strtoupper($opt) . '.</b> ' . $soal->$optval . '</label>
                                    </div>';
                }

                $out .= '</div>';
            } else if (in_array($table_soal, $arrtabel_disc1)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <td><b>Gambaran Diri</b></td>
                                    <td align="center" width="75px;">&nbsp;<b>P</b></td>
                                    <td align="center" width="75px;">&nbsp;<b>K</b></td>
                                </tr>
                            </thead>
                            </tbody>';

                $n = 1;

                $pilihan = 4;

                for ($opt = 1; $opt <= $pilihan; $opt++) {

                    $labelsoal = 'pilihan_' . $opt;
                    $pernyataan = $soal->$labelsoal;

                    $out .= '<tr>
                                    <td>
                                        ' . $pernyataan . '
                                        <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                                    </td>
                                    <td align="center" style="padding-left:30px;">
                                        <input class="custom-control-input" type="radio" name="jawaban_p[]" id="p_' . $n . '" value="' . $pernyataan . '" required onClick="resetcbo(\'k_' . $n . '\')">
                                        <label for="p_' . $n . '" class="custom-control-label" style="font-weight: normal;"></label>
                                    </td>
                                    <td align="center" style="padding-left:30px;">
                                        <input class="custom-control-input" type="radio" name="jawaban_k[]" id="k_' . $n . '" value="' . $pernyataan . '" required onClick="resetcbo(\'p_' . $n . '\')">
                                        <label for="k_' . $n . '" class="custom-control-label" style="font-weight: normal;"></label>
                                    </td>
                                </tr>';
                    $n++;
                }
                $out .= '</tbody></table>';
            } else if (in_array($table_soal, $arrtabel_option3)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                                <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                                <div class="form-group">
                                    <label for="jawaban">Pilih Salah Satu :</label>';

                for ($opt = 'a'; $opt <= 'b'; $opt++) {

                    $optval = 'pilihan_' . $opt;

                    $out .= '<div class="custom-control custom-radio">
                                        <input class="custom-control-input" type="radio" id="pilihan_' . $opt . '" name="jawaban" value="' . strtoupper($opt) . '">
                                        <label for="pilihan_' . $opt . '" class="custom-control-label" style="font-weight: normal;"><b>' . strtoupper($opt) . '.</b> ' . $soal->$optval . '</label>
                                    </div>';
                }

                $out .= '</div>';
            } else if (in_array($table_soal, $arrtabel_cfit1)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                            <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                            <strong>Soal :</strong>
                            <p>
                                <img src="' . asset($soal->soal) . '" alt="Contoh Soal" class="img-fluid"
                                style="width:550px;height:auto;">
                            </p>
                            <div class="form-group">
                                <label for="jawaban">Jawaban :</label>
                            </div>
                        <div class="col-md-4">
                            <table class="table">
                                <tr>';

                for ($opt = 'a'; $opt <= 'f'; $opt++) {
                    $out .= '<td>
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="pilihan_' . $opt . '" name="jawaban" value="' . strtoupper($opt) . '">
                                    <label for="pilihan_' . $opt . '" class="custom-control-label">' . strtoupper($opt) . '</label>
                                </div>
                            </td>';
                }

                $out .= '</tr></table></div>';
            } else if (in_array($table_soal, $arrtabel_cfit2)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                            <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                            <strong>Soal :</strong>
                            <p>
                                <img src="' . asset($soal->soal) . '" alt="Contoh Soal" class="img-fluid"
                                style="width:550px;height:auto;">
                            </p>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Jawaban 1 :</label>
                                        <select class="form-control form-control-sm" name="jawaban1" required>
                                            <option value="">...</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Jawaban 2 :</label>
                                        <select class="form-control form-control-sm" name="jawaban2" required>
                                            <option value="">...</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                        </select>
                                    </div>
                                </div>
                            </div>';
            } else if (in_array($table_soal, $arrtabel_essai2)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                        <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                        <strong>Soal :</strong>
                        <p>
                            ' . $soal->soal . '
                        </p>
                        <br>
                        <p>
                            Ketik : <b>' . $soal->kunci_jawaban . '</b> pada isian jawaban.
                            <br>
                            karena <b>' . $soal->kunci_jawaban . '</b> meliputi kedua kata tersebut.
                        </p>
                        <hr>
                        <div class="form-group">
                            <label for="jawaban">Jawaban :</label>
                            <input type="text" id="jawaban" name="jawaban" class="form-control form-control-sm col-md-6" value="' . $soal->kunci_jawaban . '" required>
                        </div>';
            } else if (in_array($table_soal, $arrtabel_deret2)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                        <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                        <strong>Soal :</strong>
                        
                        <div class="row">
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_1 . '</button>
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_2 . '</button>
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_3 . '</button>
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_4 . '</button>
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_5 . '</button>
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_6 . '</button>
                            </div>
                            <div class="col-md-1 text-center">
                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm">' . $soal->deret_7 . '</button>
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="form-group">
                                    <input type="text" id="jawaban" name="jawaban" class="form-control form-control-sm text-bold text-center" onkeyup="hanyanumerik(this.id,this.value);" required>
                                </div>
                            </div>
                        </div>
                        ';
            } else if (in_array($table_soal, $arrtabel_ist_78)) {

                $soal = DB::table($table_soal)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->inRandomOrder()->first();

                $out .= '<input type="hidden" name="tabs_id" id="tabs_id" value="' . encrypt($id) . '" readonly>
                            <input type="hidden" name="soal_id" id="soal_id" value="' . encrypt($soal->id) . '" readonly>
                            <strong>Soal :</strong>
                            <center>
                            <p>
                                <img src="' . asset($soal->soal) . '" alt="Contoh Soal" class="img-fluid"
                                style="width:200px;height:auto;">
                            </p>
                            </center>
                            <div class="form-group">
                                <label for="jawaban">pilihan Jawaban :</label>
                            </div>

                            <center>
                            <p>
                                <img src="' . asset($soal->pilihan) . '" alt="Contoh Soal" class="img-fluid"
                                style="width:auto;height:auto;">
                            </p>
                            </center>

                            <div class="form-group">
                                <label for="jawaban">Jawaban Anda :</label>
                            </div>

                        <div class="col-md-4">
                            <table class="table">
                                <tr>';

                for ($opt = 'a'; $opt <= 'e'; $opt++) {
                    $out .= '<td>
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="pilihan_' . $opt . '" name="jawaban" value="' . strtoupper($opt) . '">
                                    <label for="pilihan_' . $opt . '" class="custom-control-label">' . strtoupper($opt) . '</label>
                                </div>
                            </td>';
                }

                $out .= '</tr></table></div>';
            } else {
                $out .= '';
            }
        }

        return $out;
    }

    public function latihansubmit(Request $request)
    {

        $headid = decrypt($request->tabs_id);
        $idsoal = decrypt($request->soal_id);

        $det = Ts_test_detail::find($headid);

        $soal = DB::table($det->soal_info->kat_tabel)->where('id', $idsoal)->first();


        if (!empty($soal->id)) {

            $arrtabel = array('ts_soal1s', 'ts_soal2s', 'ts_soal4s', 'ts_soal5s', 'ts_soal8s', 'ts_soal10s', 'ts_soal11s', 'ts_soal14s', 'ts_soal15s', 'ts_soal16s', 'ts_soal17s', 'ts_soal18s', 'ts_soal20s', 'ts_soal21s');
            $arrtabel_deret1 = array('ts_soal3s');
            $arrtabel_deret2 = array('ts_soal19s');
            $arrtabel_disc1 = array('ts_soal6s');
            $arrtabel_option3 = array('ts_soal7s', 'ts_soal12s', 'ts_soal13s');
            $arrtabel_cfit2 = array('ts_soal9s');

            if (in_array($det->soal_info->kat_tabel, $arrtabel)) {

                $credentials = $request->validate(
                    [
                        'jawaban' => 'required'
                    ],
                    [
                        'jawaban.required' => 'This is Required',
                    ]
                );

                if ($soal->kunci_jawaban == trim($request->jawaban)) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Jawaban anda benar.',
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Jawaban anda masih belum benar!',
                    ]);
                }
            } else if (in_array($det->soal_info->kat_tabel, $arrtabel_deret1)) {

                $credentials = $request->validate(
                    [
                        'jawaban_1' => 'required',
                        'jawaban_2' => 'required',
                    ],
                    [
                        'jawaban_1.required' => 'This is Required',
                        'jawaban_2.required' => 'This is Required',
                    ]
                );

                if ($soal->kunci_jawaban1 == trim($request->jawaban_1) && $soal->kunci_jawaban2 == trim($request->jawaban_2)) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Jawaban anda benar.',
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Jawaban anda masih belum benar!',
                    ]);
                }
            } else if (in_array($det->soal_info->kat_tabel, $arrtabel_disc1)) {

                $credentials = $request->validate(
                    [
                        'jawaban_p' => 'required',
                        'jawaban_k' => 'required',
                    ],
                    [
                        'jawaban_p.required' => 'This is Required',
                        'jawaban_k.required' => 'This is Required',
                    ]
                );

                return response()->json([
                    'status' => 'success',
                    'message' => 'Jawaban anda berhasil disimpan.',
                ]);
            } else if (in_array($det->soal_info->kat_tabel, $arrtabel_option3)) {

                $credentials = $request->validate(
                    [
                        'jawaban' => 'required',
                    ],
                    [
                        'jawaban.required' => 'This is Required',
                    ]
                );

                return response()->json([
                    'status' => 'success',
                    'message' => 'Jawaban anda berhasil disimpan.',
                ]);
            } else if (in_array($det->soal_info->kat_tabel, $arrtabel_cfit2)) {

                $credentials = $request->validate(
                    [
                        'jawaban1' => 'required',
                        'jawaban2' => 'required',
                    ],
                    [
                        'jawaban1.required' => 'Jawaban 1 is Required',
                        'jawaban2.required' => 'Jawaban 2 is Required',
                    ]
                );

                if (!empty($request->jawaban1) || !empty($request->jawaban2)) {
                    $idx_1 = UserHelper::get_index_options($request->jawaban1);
                    $idx_2 = UserHelper::get_index_options($request->jawaban2);

                    if ($idx_1 < $idx_2) {
                        $jawaban = $request->jawaban1 . ',' . $request->jawaban2;
                    } else {
                        $jawaban = $request->jawaban2 . ',' . $request->jawaban1;
                    }
                } else {
                    $jawaban = $request->jawaban1 . ',' . $request->jawaban2;
                }

                if (trim($soal->kunci_jawaban) == $jawaban) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Jawaban anda benar.',
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Jawaban anda masih belum benar!',
                    ]);
                }
            } else if (in_array($det->soal_info->kat_tabel, $arrtabel_deret2)) {

                $credentials = $request->validate(
                    [
                        'jawaban' => 'required',
                    ],
                    [
                        'jawaban.required' => 'This is Required',
                    ]
                );

                if ($soal->kunci_jawaban == trim($request->jawaban)) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Jawaban anda benar.',
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Jawaban anda masih belum benar!',
                    ]);
                }
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'soal tidak ditemukan!',
            ]);
        }
    }

    public function starttest(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');

        //check test status
        if (session()->has('ses_id')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden Access. ',
            ]);
        }
        //check test status end

        $id = decrypt($request->id);
        $det = Ts_test_detail::find($id);

        $check = Ts_test_detail::where('id_header', $det->id_header)
            ->where('seq', '<', $det->seq)
            ->where('finish_at', null)
            ->orderBy('seq', 'desc')->first();

        if (!empty($check)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kerjakan soal berdasarkan urutan teratas. ',
            ]);
        }

        session()->forget('ses_timer');
        $starttime = date('Y-m-d H:i:s', strtotime("+" . $det->waktu . " minutes", strtotime('now')));
        //update
        $det->update(['start_at' => date('Y-m-d H:i:s')]);
        //session
        $ses_timer = date('M d, Y H:i:s', strtotime("+2 seconds", strtotime($starttime)));



        if ($det->soal_info->kat_tabel == 'ts_soal22s') {
            $soal = DB::table($det->soal_info->kat_tabel)->where('is_active', '=', 'Y')->where('is_question', '!=', 'Y')->first();
            $ingat_soal = $soal->pernyataan;
            session()->forget(['ses_timer_ist_9', 'ses_ingat_soal']);
            $ses_timer_ist_9 = date('Y-m-d H:i:s', strtotime("+182 seconds", strtotime('now')));
        } else {
            $ingat_soal = '';
            $ses_timer_ist_9 = 0;
        }

        $arr_ses = array(
            'ses_id' => $request->id,
            'ses_timer' => $ses_timer,
            'ses_ingat_soal' => $ingat_soal,
            'ses_timer_ist_9' => $ses_timer_ist_9,
        );


        session()->put($arr_ses);


        return response()->json([
            'status' => 'success',
            'message' => 'Ujian dimulai. ',
            'ses_timer' => $ses_timer,
            'ses_ingat_soal' => $ingat_soal,
            'ses_timer_ist_9' => $ses_timer_ist_9,
            'ts_body' => $this->listsoal($id),
        ]);
    }

    function listsoal($id)
    {

        $det = Ts_test_detail::find($id);
        $table = $det->soal_info->kat_tabel;

        $soalcheck = DB::table($table)->where('is_active', '=', 'Y')->where('is_question', 'Y')->inRandomOrder()->get();

        $out = '<form id="FrmSoal" class="form-horizontal" method="POST"
        action="' . route('savesoal') . '">
                <input type="hidden" name="_token" value="' . csrf_token() . '" />';
        if (!empty($soalcheck)) {

            $arrtabel_essai = array('ts_soal1s', 'ts_soal18s');
            $arrtabel_essai2 = array('ts_soal17s');
            $arrtabel_option1 = array('ts_soal2s', 'ts_soal5s');
            $arrtabel_deret1 = array('ts_soal3s');
            $arrtabel_deret2 = array('ts_soal19s');
            $arrtabel_option2 = array('ts_soal4s', 'ts_soal14s', 'ts_soal15s', 'ts_soal16s');
            $arrtabel_disc1 = array('ts_soal6s');
            $arrtabel_option3 = array('ts_soal7s');
            $arrtabel_cfit1 = array('ts_soal8s', 'ts_soal10s', 'ts_soal11s');
            $arrtabel_cfit2 = array('ts_soal9s');
            $arrtabel_option12 = array('ts_soal12s', 'ts_soal13s');
            $arrtabel_ist_78 = array('ts_soal20s', 'ts_soal21s');
            $arrtabel_ist_9 = array('ts_soal22s');

            if (in_array($table, $arrtabel_essai)) {

                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->inRandomOrder()
                    ->get();

                $no = 0;
                foreach ($soallist as $f) {
                    $out .= '<div class="callout callout-danger">

                                <table style="font-size:20px;" border="0">
                                    <tr>
                                        <td width="35px" style="vertical-align:top;">
                                            <b>' . ++$no . '.</b>
                                        </td>
                                        <td>' . $f->soal . '</td>
                                    </tr>
                                </table>

                                <div class="form-group">
                                    <label for="jawaban" style="font-size: 18px;">Jawaban :</label>
                                    <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>
                                    <input type="text" name="jawaban[]" class="form-control col-md-4" style="font-size: 18px;" id="jawaban_' . $no . '" placeholder="Ketik jawaban disini" required onkeyup="hanyanumerik(this.id,this.value);">
                                </div>
                            </div>';
                }
            } else if (in_array($table, $arrtabel_option1)) {
                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->orderBy('id')
                    ->get();

                $no = 0;
                foreach ($soallist as $f) {

                    if (!empty($f->pernyataan)) {
                        $out .= '<div class="callout callout-warning">
                                    <h5>' . $f->pernyataan . '</h5>
                                </div>';
                    }

                    $out .= '<div class="callout callout-danger">
                                <table style="font-size:20px;" border="0">
                                    <tr>
                                        <td width="35px" style="vertical-align:top;">
                                            <b>' . ++$no . '.</b>
                                        </td>
                                        <td>' . $f->soal . '</td>
                                    </tr>
                                </table>
                           
                            <div class="form-group">
                                <label for="jawaban" style="font-size: 18px;">Jawaban :</label>
                                <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>';

                    for ($opt = 'a'; $opt <= 'd'; $opt++) {

                        $optval = 'pilihan_' . $opt;

                        $out .= '<div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="jawaban' . $no . $opt . '" name="jawaban_' . $no . '" value="' . strtoupper($opt) . '" required>
                                    <label for="jawaban' . $no . $opt . '" class="custom-control-label" style="font-weight: normal;font-size: 18px;"><b>' . strtoupper($opt) . '.</b> ' . $f->$optval . '</label>
                                </div>';
                    }

                    $out .= '</div></div>';
                }
            } else if (in_array($table, $arrtabel_deret1)) {

                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->inRandomOrder()
                    ->get();

                $no = 0;
                foreach ($soallist as $f) {
                    $out .= '<div class="callout callout-danger">
                                <table style="font-size:20px;" border="0">
                                    <tr>
                                        <td width="35px" style="vertical-align:top;">
                                            <b>' . ++$no . '.</b>
                                        </td>
                                        <td>Selesaikan Deret Angka berikut ini :</td>
                                    </tr>
                                </table>

                                <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-2 text-center">
                                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_1 . '</button>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_2 . '</button>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_3 . '</button>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_4 . '</button>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_5 . '</button>
                                            </div>
                                            <div class="col-md-2 text-center">
                                                <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_6 . '</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" id="jawaban1_' . $no . '" name="jawaban1[]" class="form-control form-control-sm text-bold text-center" onkeyup="hanyanumerik(this.id,this.value);" placeholder="isi deret ke-7 disini" required style="font-size: 16px;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" id="jawaban2_' . $no . '" name="jawaban2[]" class="form-control form-control-sm text-bold text-center" onkeyup="hanyanumerik(this.id,this.value);" placeholder="isi deret ke-8 disini" required style="font-size: 16px;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                }
            } else if (in_array($table, $arrtabel_option2)) {

                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->orderBy('id')
                    ->get();

                $no = 0;
                foreach ($soallist as $f) {

                    if (!empty($f->pernyataan)) {
                        $out .= '<div class="callout callout-warning">
                                    <h5>' . $f->pernyataan . '</h5>
                                </div>';
                    }

                    if (!empty($f->gambar)) {
                        $out .= '<div class="callout callout-warning">
                                    <p><img src="' . asset($f->gambar) . '" alt="Contoh Soal" class="img-fluid" style="width:500px;height:auto;"></p>
                                </div>';
                    }

                    $out .= '<div class="callout callout-danger">
                                <table style="font-size:20px;" border="0">
                                    <tr>
                                        <td width="35px" style="vertical-align:top;">
                                            <b>' . ++$no . '.</b>
                                        </td>
                                        <td>' . $f->soal . '</td>
                                    </tr>
                                </table>';

                    $out .= '<div class="form-group">
                                <label for="jawaban" style="font-size: 18px;">Jawaban :</label>
                                <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>';

                    for ($opt = 'a'; $opt <= 'e'; $opt++) {

                        $optval = 'pilihan_' . $opt;

                        $out .= '<div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="jawaban' . $no . $opt . '" name="jawaban_' . $no . '" value="' . strtoupper($opt) . '" required>
                                    <label for="jawaban' . $no . $opt . '" class="custom-control-label" style="font-weight: normal;font-size: 18px;"><b>' . strtoupper($opt) . '.</b> ' . $f->$optval . '</label>
                                </div>';
                    }

                    $out .= '</div></div>';
                }
            } else if (in_array($table, $arrtabel_disc1)) {

                $soallist = DB::table($table)->where('is_active', '=', 'Y')->where('is_question', 'Y')->inRandomOrder()->get();

                $no = 0;
                foreach ($soallist as $f) {
                    $out .= '<div class="callout callout-danger">
                                <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>';

                    $out .= '<table class="table table-bordered table-striped table-sm" style="font-size:18px;">
                                    <thead>
                                        <tr>
                                            <td><b>' . ++$no . '. Gambaran Diri</b></td>
                                            <td align="center" width="75px;">&nbsp;<b>P</b></td>
                                            <td align="center" width="75px;">&nbsp;<b>K</b></td>
                                        </tr>
                                    </thead>
                                    </tbody>';


                    for ($opt = 1; $opt <= 4; $opt++) {

                        $labelsoal = 'pilihan_' . $opt;
                        $soal = $f->$labelsoal;

                        $out .= '<tr>
                                <td>
                                    ' . $soal . '
                                </td>
                                <td align="center" style="padding-left:30px;">
                                    <input class="custom-control-input" type="radio" id="jawaban_p_' . $no . $opt . '" name="jawaban_p_' . $no . '" value="' . $opt . '" required onClick="resetcbo(\'jawaban_k_' . $no . $opt . '\')">
                                    <label for="jawaban_p_' . $no . $opt . '" class="custom-control-label" style="font-weight: normal;"></label>
                                </td>
                                <td align="center" style="padding-left:30px;">
                                    <input class="custom-control-input" type="radio" id="jawaban_k_' . $no . $opt . '" name="jawaban_k_' . $no . '" value="' . $opt . '" required onClick="resetcbo(\'jawaban_p_' . $no . $opt . '\')">
                                    <label for="jawaban_k_' . $no . $opt . '" class="custom-control-label" style="font-weight: normal;"></label>
                                </td>
                            </tr>';
                    }
                    $out .= '</tbody></table></div>';
                }
            } else if (in_array($table, $arrtabel_option3)) {
                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->orderBy('id')
                    ->get();

                $no = 0;
                foreach ($soallist as $f) {
                    $out .= '<div class="callout callout-danger">
                            <h5><b>' . ++$no . '.</b></h5>
                            <div class="form-group">
                                <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>';

                    for ($opt = 'a'; $opt <= 'b'; $opt++) {

                        $optval = 'pilihan_' . $opt;

                        $out .= '<input type="hidden" name="jawaban[' . $opt . '][]" id="jawaban_' . $no . '" value="' . $f->$optval . '" readonly>';

                        $out .= '<div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="opsi' . $no . $opt . '" name="opsi_' . $no . '" value="' . $opt . '" required>
                                    <label for="opsi' . $no . $opt . '" class="custom-control-label" style="font-weight: normal;font-size:18px;"><b>' . strtoupper($opt) . '.</b> ' . $f->$optval . '</label>
                                </div>';
                    }

                    $out .= '</div></div>';
                }
            } else if (in_array($table, $arrtabel_cfit2)) {
                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->orderBy('id')
                    ->get();



                $no = 0;
                foreach ($soallist as $f) {

                    $out .= '<div class="callout callout-danger">
                                <h5><b>' . ++$no . '.</b></h5>
                                <p>
                                    <img src="' . asset($f->soal) . '" alt="Contoh Soal" class="img-fluid"
                                    style="width:550px;height:auto;">
                                    
                                    <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>
                                </p>

                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Jawaban 1 :</label>
                                            <select class="form-control form-control-sm" name="jawaban1_' . $no . '" required>
                                                <option value="">...</option>';
                    for ($opt = 'a'; $opt <= 'e'; $opt++) {
                        $out .= '<option value="' . strtoupper($opt) . '">' . strtoupper($opt) . '</option>';
                    }
                    $out .= '</select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Jawaban 2 :</label>
                                            <select class="form-control form-control-sm" name="jawaban2_' . $no . '" required>
                                                <option value="">...</option>';
                    for ($opt = 'a'; $opt <= 'e'; $opt++) {
                        $out .= '<option value="' . strtoupper($opt) . '">' . strtoupper($opt) . '</option>';
                    }
                    $out .= '</select>
                                        </div>
                                    </div>
                                </div>';

                    $out .= '</div>';
                }
            } else if (in_array($table, $arrtabel_cfit1)) {
                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->orderBy('id')
                    ->get();



                $no = 0;
                foreach ($soallist as $f) {

                    if (!empty($f->pernyataan)) {
                        $out .= '<div class="callout callout-warning">
                                    <h5>' . $f->pernyataan . '</h5>
                                </div>';
                    }

                    $out .= '<div class="callout callout-danger">
                                <h5><b>' . ++$no . '.</b></h5>
                                <p>
                                    <img src="' . asset($f->soal) . '" alt="Contoh Soal" class="img-fluid"
                                    style="width:550px;height:auto;">
                                </p>
                                <div class="form-group">
                                    <label for="jawaban">Jawaban :</label>
                                    <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>
                                </div>
                                <div class="col-md-5">
                                    <table class="table">
                                        <tr>';

                    for ($opt = 'a'; $opt <= 'f'; $opt++) {

                        $out .= '<td>
                                    <div class="custom-control custom-radio">
                                        <input class="custom-control-input" type="radio" id="jawaban' . $no . $opt . '" name="jawaban_' . $no . '" value="' . strtoupper($opt) . '" required>
                                        <label for="jawaban' . $no . $opt . '" class="custom-control-label">' . strtoupper($opt) . '</label>
                                    </div>
                                </td>';
                    }

                    $out .= '</tr></table></div></div>';
                }
            } else if (in_array($table, $arrtabel_option12)) {
                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->orderBy('id')
                    ->get();

                $no = 0;
                foreach ($soallist as $f) {
                    $out .= '<div class="callout callout-danger">
                            <h5><b>' . ++$no . '.</b></h5>
                            <div class="form-group">
                                <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>';

                    for ($opt = 'a'; $opt <= 'b'; $opt++) {

                        $optval = 'pilihan_' . $opt;


                        $out .= '<input type="hidden" name="jawaban[' . $opt . '][]" id="jawaban_' . $no . '" value="' . $f->$optval . '" readonly>';

                        $out .= '<div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="opsi' . $no . $opt . '" name="opsi_' . $no . '" value="' . $opt . '" required>
                                    <label for="opsi' . $no . $opt . '" class="custom-control-label" style="font-weight: normal;font-size:18px;"><b>' . strtoupper($opt) . '.</b> ' . $f->$optval . '</label>
                                </div>';
                    }

                    $out .= '</div></div>';
                }
            } else if (in_array($table, $arrtabel_essai2)) {

                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->inRandomOrder()
                    ->get();

                $no = 0;
                foreach ($soallist as $f) {
                    $out .= '<div class="callout callout-danger">

                                <table style="font-size:20px;" border="0">
                                    <tr>
                                        <td width="35px" style="vertical-align:top;">
                                            <b>' . ++$no . '.</b>
                                        </td>
                                        <td>' . $f->soal . '</td>
                                    </tr>
                                </table>

                                <div class="form-group">
                                    <label for="jawaban" style="font-size: 18px;">Jawaban :</label>
                                    <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>
                                    <input type="text" name="jawaban[]" class="form-control col-md-4" style="font-size: 18px;" id="jawaban_' . $no . '" placeholder="Ketik jawaban disini" required>
                                </div>
                            </div>';
                }
            } else if (in_array($table, $arrtabel_deret2)) {

                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->inRandomOrder()
                    ->get();

                $no = 0;
                foreach ($soallist as $f) {
                    $out .= '<div class="callout callout-danger">
                                <table style="font-size:20px;" border="0">
                                    <tr>
                                        <td width="35px" style="vertical-align:top;">
                                            <b>' . ++$no . '.</b>
                                        </td>
                                        <td>Selesaikan Deret Angka berikut ini :</td>
                                    </tr>
                                </table>

                                <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>
                                <div class="row">
                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_1 . '</button>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_2 . '</button>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_3 . '</button>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_4 . '</button>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_5 . '</button>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_6 . '</button>
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-outline-danger text-bold btn-block btn-sm" style="font-size: 16px;">' . $f->deret_7 . '</button>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <div class="form-group">
                                            <input type="text" id="jawaban_' . $no . '" name="jawaban[]" class="form-control form-control-sm text-bold text-center" onkeyup="hanyanumerik(this.id,this.value);" placeholder="isi deret ke-8 disini" required style="font-size: 16px;">
                                        </div>
                                    </div>
                                </div>
                            </div>';
                }
            } else if (in_array($table, $arrtabel_ist_78)) {
                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->orderBy('id')
                    ->get();



                $no = 0;
                foreach ($soallist as $f) {

                    if (!empty($f->pernyataan)) {
                        $out .= '<div class="callout callout-warning">
                                    <h5>' . $f->pernyataan . '</h5>
                                </div>';
                    }

                    $out .= '<div class="callout callout-danger">
                                <h5><b>' . ++$no . '. Soal</b></h5>
                               

                                <p>
                                    <img src="' . asset($f->soal) . '" alt="Contoh Soal" class="img-fluid"
                                    style="width:200px;height:auto;">
                                </p>
                                </center>
                                <div class="form-group">
                                    <label for="jawaban">pilihan Jawaban :</label>
                                </div>

                                <p>
                                    <img src="' . asset($f->pilihan) . '" alt="Contoh Soal" class="img-fluid"
                                    style="width:auto;height:auto;">
                                </p>

                                <div class="form-group">
                                    <label for="jawaban">Jawaban Anda :</label>
                                    <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>
                                </div>

                                
                                <div class="col-md-5">
                                    <table class="table">
                                        <tr>';

                    for ($opt = 'a'; $opt <= 'e'; $opt++) {

                        $out .= '<td>
                                    <div class="custom-control custom-radio">
                                        <input class="custom-control-input" type="radio" id="jawaban' . $no . $opt . '" name="jawaban_' . $no . '" value="' . strtoupper($opt) . '" required>
                                        <label for="jawaban' . $no . $opt . '" class="custom-control-label">' . strtoupper($opt) . '</label>
                                    </div>
                                </td>';
                    }

                    $out .= '</tr></table></div></div>';
                }
            } else if (in_array($table, $arrtabel_ist_9)) {

                $soallist = DB::table($table)
                    ->where('is_active', '=', 'Y')
                    ->where('is_question', 'Y')
                    ->orderBy('id')
                    ->get();

                $no = 0;
                foreach ($soallist as $f) {

                    $out .= '<div class="callout callout-danger">
                                <table style="font-size:20px;" border="0">
                                    <tr>
                                        <td width="35px" style="vertical-align:top;">
                                            <b>' . ++$no . '.</b>
                                        </td>
                                        <td>' . $f->soal . '</td>
                                    </tr>
                                </table>';

                    $out .= '<div class="form-group">
                                <label for="jawaban" style="font-size: 18px;">Jawaban :</label>
                                <input type="hidden" name="soal[]" id="soal_' . $no . '" value="' . encrypt($f->id) . '" required>';

                    for ($opt = 'a'; $opt <= 'e'; $opt++) {

                        $optval = 'pilihan_' . $opt;

                        $out .= '<div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" id="jawaban' . $no . $opt . '" name="jawaban_' . $no . '" value="' . strtoupper($opt) . '" required>
                                    <label for="jawaban' . $no . $opt . '" class="custom-control-label" style="font-weight: normal;font-size: 18px;"><b>' . strtoupper($opt) . '.</b> ' . $f->$optval . '</label>
                                </div>';
                    }

                    $out .= '</div></div>';
                }
            } else {
                $out .= '<div class="callout callout-warning">
                            <h5>Soal tidak ditemukan.</h5>
                        </div>';
            }

            $out .= '<div class="form-group">
                        <button type="submit" class="btn btn-danger">Submit</button>
                    </div>
                    </form>';
        } else {
            $out .= '<div class="callout callout-warning">
                        <h5>Soal tidak ditemukan.</h5>
                    </div>';
        }

        return $out;
    }

    public function savesoal(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');

        $ses_id = decrypt(session()->get('ses_id'));


        $det = Ts_test_detail::find($ses_id);

        $table_soal = $det->soal_info->kat_tabel;
        $table_jawab = $det->soal_info->kat_tabel_jawab;

        // @dd($request);

        $arrtabel_essai = array('ts_soal1s', 'ts_soal18s');
        $arrtabel_essai2 = array('ts_soal17s');
        $arrtabel_option1 = array(
            'ts_soal2s',
            'ts_soal4s',
            'ts_soal5s',
            'ts_soal8s',
            'ts_soal10s',
            'ts_soal11s',
            'ts_soal14s',
            'ts_soal15s',
            'ts_soal16s',
            'ts_soal20s',
            'ts_soal21s',
            'ts_soal22s'
        );
        $arrtabel_deret1 = array('ts_soal3s');
        $arrtabel_deret2 = array('ts_soal19s');
        $arrtabel_disc1 = array('ts_soal6s');
        $arrtabel_option3 = array('ts_soal7s');
        $arrtabel_option12 = array('ts_soal12s', 'ts_soal13s');
        $arrtabel_cfit2 = array('ts_soal9s');


        DB::statement("DELETE FROM $table_jawab WHERE id_detail=$ses_id;");

        if (in_array($table_soal, $arrtabel_essai)) {

            foreach ($request->soal as $keys => $idsoal) {
                $idsoal = decrypt($idsoal);
                $jawab = trim($request->jawaban[$keys]);
                DB::statement(
                    "INSERT INTO $table_jawab (id_detail,kunci_jawaban,jawaban,created_at) 
                     (SELECT $ses_id,kunci_jawaban,'$jawab',NOW() FROM $table_soal WHERE id = $idsoal );"
                );
            }
        } else if (in_array($table_soal, $arrtabel_essai2)) {

            foreach ($request->soal as $keys => $idsoal) {
                $idsoal = decrypt($idsoal);
                $jawab = trim($request->jawaban[$keys]);
                DB::statement(
                    "INSERT INTO $table_jawab (id_detail,soal,kunci_jawaban,jawaban,created_at) 
                     (SELECT $ses_id,soal,kunci_jawaban,'$jawab',NOW() FROM $table_soal WHERE id = $idsoal );"
                );
            }
        } else if (in_array($table_soal, $arrtabel_option1)) {

            $no = 0;
            foreach ($request->soal as $keys => $idsoal) {
                $idsoal = decrypt($idsoal);

                $fieldjawab = 'jawaban_' . ++$no;

                $jawab = $request->$fieldjawab;
                DB::statement(
                    "INSERT INTO $table_jawab (id_detail,kunci_jawaban,jawaban,created_at) 
                     (SELECT $ses_id,kunci_jawaban,'$jawab',NOW() FROM $table_soal WHERE id = $idsoal );"
                );
            }
        } else if (in_array($table_soal, $arrtabel_deret1)) {

            foreach ($request->soal as $keys => $idsoal) {
                $idsoal = decrypt($idsoal);
                $jawab1 = trim($request->jawaban1[$keys]);
                $jawab2 = trim($request->jawaban2[$keys]);
                DB::statement(
                    "INSERT INTO $table_jawab (id_detail,kunci_jawaban1,kunci_jawaban2,jawaban1,jawaban2,created_at) 
                     (SELECT $ses_id,kunci_jawaban1,kunci_jawaban2,'$jawab1','$jawab2',NOW() FROM $table_soal WHERE id = $idsoal );"
                );
            }
        } else if (in_array($table_soal, $arrtabel_disc1)) {

            $no = 1;
            foreach ($request->soal as $keys => $idsoal) {
                $idsoal = decrypt($idsoal);

                $field_p = 'jawaban_p_' . $no;
                $field_k = 'jawaban_k_' . $no;

                $seq_p = $request->$field_p;
                $seq_k = $request->$field_k;

                $labeljawaban_p = 'pilihan_' . $seq_p;
                $labeljawaban_k = 'pilihan_' . $seq_k;

                DB::statement(
                    "INSERT INTO $table_jawab (id_detail,id_soal,seq_p,jawaban_p,seq_k,jawaban_k,created_at) 
                     (SELECT $ses_id,$idsoal,'$seq_p',$labeljawaban_p,'$seq_k',$labeljawaban_k,NOW() FROM $table_soal WHERE id = $idsoal );"
                );

                $no++;
            }
        } else if (in_array($table_soal, $arrtabel_option3)) {

            $no = 1;
            foreach ($request->soal as $keys => $idsoal) {
                $idsoal = decrypt($idsoal);

                $fieldopsi = 'opsi_' . $no;
                $opsi = $request->$fieldopsi;
                $opsival = strtoupper($opsi);

                $jawaban = $request->jawaban[$opsi][$keys];

                DB::statement(
                    "INSERT INTO $table_jawab (id_detail,opsi,jawaban,created_at) VALUES ($ses_id,'$opsival','$jawaban',NOW());"
                );
                $no++;
            }
        } else if (in_array($table_soal, $arrtabel_cfit2)) {

            $no = 0;
            foreach ($request->soal as $keys => $idsoal) {
                $idsoal = decrypt($idsoal);
                ++$no;

                $fieldjawab1 = 'jawaban1_' . $no;
                $fieldjawab2 = 'jawaban2_' . $no;

                if (!empty($request->$fieldjawab1) || !empty($request->$fieldjawab2)) {
                    $idx_1 = UserHelper::get_index_options($request->$fieldjawab1);
                    $idx_2 = UserHelper::get_index_options($request->$fieldjawab2);

                    if ($idx_1 < $idx_2) {
                        $jawab = $request->$fieldjawab1 . ',' . $request->$fieldjawab2;
                    } else {
                        $jawab = $request->$fieldjawab2 . ',' . $request->$fieldjawab1;
                    }
                } else {
                    $jawab = $request->$fieldjawab1 . ',' . $request->$fieldjawab2;
                }

                DB::statement(
                    "INSERT INTO $table_jawab (id_detail,kunci_jawaban,jawaban,created_at) 
                 (SELECT $ses_id,kunci_jawaban,'$jawab',NOW() FROM $table_soal WHERE id = $idsoal );"
                );
            }
        } else if (in_array($table_soal, $arrtabel_option12)) {

            $no = 1;
            foreach ($request->soal as $keys => $idsoal) {
                $idsoal = decrypt($idsoal);

                $fieldopsi = 'opsi_' . $no;
                $opsi = $request->$fieldopsi;
                $opsival = strtoupper($opsi);

                $jawaban = $request->jawaban[$opsi][$keys];

                DB::statement(
                    "INSERT INTO $table_jawab (id_detail,opsi,jawaban,created_at) VALUES ($ses_id,'$opsival','$jawaban',NOW());"
                );
                $no++;
            }
            //update msdt
            UserHelper::ScoreMSDT($table_jawab, $ses_id);
        } else if (in_array($table_soal, $arrtabel_deret2)) {

            foreach ($request->soal as $keys => $idsoal) {
                $idsoal = decrypt($idsoal);
                $jawab = trim($request->jawaban[$keys]);
                DB::statement(
                    "INSERT INTO $table_jawab (id_detail,kunci_jawaban,jawaban,created_at) 
                     (SELECT $ses_id,kunci_jawaban,'$jawab',NOW() FROM $table_soal WHERE id = $idsoal );"
                );
            }
        }

        //update
        $det->update(['finish_at' => date('Y-m-d H:i:s')]);

        //kill session
        session()->forget(['ses_id', 'ses_timer', 'ses_timer_ist_9', 'ses_ingat_soal']);

        return redirect('dashboard/showactivity/' . encrypt($det->id_header))
            ->with('success', 'Submit Test Successfully');
    }
}