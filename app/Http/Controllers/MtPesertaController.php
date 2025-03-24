<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\User;
use App\Models\Plant;
use App\Models\Ts_test_header;
use App\Models\Employee;
use App\Models\MtCategories;
use App\Models\MtTestHeader;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use PDF;

class MtPesertaController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
// dd($_REQUEST);
        if (request()->ajax()) {

            // if (isset($_REQUEST['filterplant'])) {
            //     $peserta = User::orderBy('plant')->orderBy('name')->where('is_admin', false)->where('plant', $_REQUEST['filterplant'])->where('management_train', 't')->get();            
            // } else {
                $peserta = User::orderBy('plant')->orderBy('name')->where('is_admin', false)->whereIn('plant', UserHelper::checkPlantAccess())->where('management_train', 't')->get();            
            // }        
            
            return DataTables::of($peserta)
                ->addIndexColumn()
                ->addColumn('plant', function($row) {
                    return (!empty($row->plants) ? $row->plants->name : '-');
                })
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/pesertamt') . '/' . $id . '/edit';
                    $par_show = URL::to('/admin/pesertamt/view') . '/' . $id;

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

        $data['head_title'] = 'List Peserta MT';
        $data['plants'] = Plant::whereIn('plant_code',UserHelper::checkPlantAccess())->get();
        return view('admin.pesertamt.index', $data, compact('access_user'));
    }

    public function create()
    {
        $data['head_title'] = 'Peserta - Form Add';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['password'] = Str::random(6);
        $data['action'] = url('admin/peserta');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';
        $data['arr_plants'] = Plant::orderBy('plant_code')->whereIn('plant_code', UserHelper::checkPlantAccess())->get();
        $data['arr_genders'] = UserHelper::get_genders();
        return view('admin.pesertamt.form_add', $data);
    }

    public function store(Request $request)
    {
        // $request->validate(
        //     [
        //         'username.*' => 'required|unique:users',
        //         'no_ktp.*' => 'required|unique:users',
        //         'name.*' => 'required',
        //         'email.*' => 'required|unique:users',
        //         'plant.*' => 'required',
        //         'password.*' => 'required|min:6',
        //     ]
        // );


        $errormsg = array();

        if (count(array_count_values($request->no_ktp)) <> count($request->no_ktp)) {
            $errormsg[] = 'No. KTP ada yang sama di form input.';
        }

        if (count(array_count_values($request->username)) <> count($request->username)) {
            $errormsg[] = 'Username ada yang sama di form input.';
        }

        if (count(array_count_values($request->email)) <> count($request->email)) {
            $errormsg[] = 'Email ada yang sama di form input.';
        }

        if (strlen($request->password) < 6) {
            $errormsg[] = 'Password minimal 6 digit.';
        }


        // print_r($request);

        $finsert = array();
        foreach ($request->plant as $key => $plant) {

            $tgl_lahir = !empty($request->tgl_lahir[$key]) ? $request->tgl_lahir[$key] : null;

            if ($request->plant[$key] == '') {
                $errormsg[] = 'masih ada Plant yang belum di pilih.';
            }

            if (empty($request->jns_kelamin[$key])) {
                $errormsg[] = 'masih ada Jenis Kelamin yang belum di pilih.';
            }

            if ($this->count_used('username', $request->username[$key]) > 0) {
                $errormsg[] = 'username : <b>' . $request->username[$key] . '</b> sudah ada didatabase';
            }

            if ($this->count_used('no_ktp', $request->no_ktp[$key]) > 0) {
                $errormsg[] = 'no_ktp : <b>' . $request->no_ktp[$key] . '</b> sudah ada didatabase';
            }

            if ($this->count_used('email', $request->email[$key]) > 0) {
                $errormsg[] = 'email : <b>' . $request->email[$key] . '</b> sudah ada didatabase';
            }
            array_push(
                $finsert,
                array(
                    'username' => $request->username[$key],
                    'no_ktp' => $request->no_ktp[$key],
                    'name' => $request->name[$key],
                    'tgl_lahir' => $tgl_lahir,
                    'id_karyawan' => $request->id_karyawan[$key],
                    'email' => $request->email[$key],
                    'email_verified_at' => now(),
                    'plant' => $request->plant[$key],
                    'jns_kelamin' => $request->jns_kelamin[$key],
                    'status' => 'Y',
                    'management_train' => $request->management_train[$key],
		    'application_form' => $request->application_form[$key],
                    'password' => bcrypt($request->password),
                    'reset_password_date' => now(),
                    'remember_token' => Str::random(10),
                    'is_admin' => 0,
                )
            );
        }

        if (!empty($errormsg)) {
            //dd($finsert);
            return redirect()->back()->with('error', $errormsg)->withInput();
        } else {
            try {
                User::insert($finsert);
                return redirect(url('admin/peserta'))->with('success', 'Data Inserted Successfully');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Data Inserted Failed : ' . $e->getMessage())->withInput();
            }
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);

        $data['data'] = User::find($id);
        $data['head_title'] = 'Peserta - Form Edit';
        $data['action'] = url('admin/peserta/' . encrypt($id));
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['fl_readonly'] = 'readonly';
        $data['lbl_pass'] = 'Biarkan kosong jika tidak diubah';

        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';

        $data['arr_plants'] = Plant::orderBy('plant_code')->whereIn('plant_code', UserHelper::checkPlantAccess())->get();
        $data['arr_genders'] = UserHelper::get_genders();


        return view('admin.peserta.form_edit', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $peserta = User::find($id);

        if ($request->email != $peserta->email) {
            $request->validate(
                [
                    'email' => 'required|unique:users',
                ]
            );
        }

        if (!empty($request->password)) {
            $request->validate(
                [
                    'password' => 'required|min:6',
                ]
            );
        }

        $request->validate(
            [
                'name' => 'required',
                'plant' => 'required',
                'status' => 'required',
                'jns_kelamin' => 'required',
            ]
        );

        $tgl_lahir = !empty($request->tgl_lahir) ? $request->tgl_lahir : null;
        $phone = !empty($request->phone) ? $request->phone : null;

        try {
            $peserta->update([
                'name' => $request->name,
                'id_karyawan' => $request->id_karyawan,
                'tgl_lahir' => $tgl_lahir,
                'phone' => $phone,
                'plant' => $request->plant,
                'email' => $request->email,
                'jns_kelamin' => $request->jns_kelamin,
                'status' => $request->status
            ]);

            if (!empty($request->password)) {
                $peserta->update([
                    'password' => bcrypt($request->password),
                    'reset_password_date' => now(),
                ]);
            }

            return redirect(url('admin/peserta'))->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $id = decrypt($id);

        $data['data'] = User::find($id);
        $data['head_title'] = 'Peserta - Form Show';
        $data['action'] = '#';
        $data['method'] = '';
        $data['fl_readonly'] = 'readonly';
        $data['lbl_pass'] = 'Biarkan kosong jika tidak diubah';

        $data['button_aksi'] = '';
        $data['mtCategories'] = MtCategories::get();
        $data['arr_plants'] = Plant::orderBy('plant_code')->whereIn('plant_code', UserHelper::checkPlantAccess())->get();
        $data['arr_genders'] = UserHelper::get_genders();
        $data['mtAnswers'] = MtTestHeader::where('no_ktp', $data['data']['no_ktp'])->where('finish', 'Y')->with(['mtAnswer', 'group_test'])->get();        
        $employee = Employee::where('user_id', $id)->with(['religion', 'nationality', 'city', 'currentCity', 'currentProvince', 'province'])->first();

        return view('admin.peserta.view', $data, compact('employee'));
    }

    public function mtreport(Request $request)
    {
        $cond = array();
        
        if (!empty($request['category'])) {
            $cond['group_kode'] = $request['category'];
        }

        $answers = MtTestHeader::where('no_ktp', $request['no_ktp'])->where('finish', 'Y')->whereBetween('tgl_mulai', [$request->date_from . ' 00:00:00', $request->date_to . ' 23:59:59'])->where($cond)->with(['mtAnswer', 'group_test'])->get();

        return response()->json([
            'data' => $answers
        ]);
    }
    public function destroy($id)
    {
        $id = decrypt($id);

        $peserta = User::find($id);

        $check = Ts_test_header::where('no_ktp', $peserta->no_ktp)->first();

        if (!empty($check)) {
            return response()->json([
                'status' => 'error',
                'message' => 'User sudah melakukan tes. ',
            ]);
        } else {
            try {
                User::findOrFail($id)->delete();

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

    public function regeneratepass()
    {
        return response()->json([
            'newgen' => Str::random(6)
        ]);
    }


    public function count_used($field, $value)
    {
        $count = User::where($field, $value)->get()->count();
        return $count;
    }

    public function cetakpdf($id)
    {

        $id = decrypt($id);
        $head = Employee::where('user_id', $id)->with(['religion', 'nationality', 'city', 'currentCity', 'currentProvince', 'province'])->first();
        // dd(($head == null) ?  "-" : $head->full_name);
        PDF::SetMargins(10, 10, 10);
        PDF::SetAutoPageBreak(TRUE, 8);
        PDF::SetFont('helvetica', '', 8);


        // dd();
        PDF::AddPage('P', 'A4');

        $out  = '<table>
                    <tbody>
                        <tr>
                            <td width="20%" style=""><img src="' . base_path() . '/public/admin/production/images/logo-pt-arna.png" style="opacity: .8;width:60px;height:auto;"></td>
                            <td width="60%" valign="middle" style="text-align:center;" border="1"><br><br><strong style="font-size:11;"><u>FORMULIR LAMARAN KERJA</u></strong>
                                <br>
                                <i style="font-size:12;">APPLICATION FORM</i>
                            </td>
                           <td width="20%" style="text-align:right;"><img src="' . base_path() . '/public/admin/production/images/header.png" style="opacity: .8;width:60px;height:auto;"></td>                        </tr>
                    </tbody>
                 </table><br><br>';
        if ($head) {
            $out .= '<span class="lead mb-0"><strong>DATA PRIBADI</strong> / <i>PERSONAL INFORMATION</i></span><br>';
            $out .= '<table border="1" width="100%"  cellspacing="0" cellpadding="3">
                   <tbody>
                        <tr>
                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Nama Lengkap</strong></u>
                                <br>
                                <i>Full Name</i>
                            </td>
                            <td>
                                <span id="full_name">' . $head->full_name . '</span>
                            </td> 
                             <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Golongan Darah</strong></u>
                                <br>
                                <i>Blood Type</i>
                            </td>
                            <td>
                                <span id="full_name">' . $head->blood_type  . '</span>
                            </td> 
                        </tr>
                        <tr>
                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>No. KTP</strong></u>
                                <br>
                                <i>Identity Number</i>
                            </td>
                            <td>
                                <span id="nik">' . $head->nik  . '</span>
                            </td>

                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>No. NPWP</strong></u>
                                <br>
                                <i>Tax Number</i>
                            </td>
                            <td>
                                <span id="npwp">' . $head->npwp  . '</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Jenis Kelamin</strong></u>
                                <br>
                                <i>Gender</i>
                            </td>
                            <td>
                                <span id="gender">' . UserHelper::get_gender_employee($head->gender)  . '</span>
                            </td>

                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>No. Telepon</strong></u>
                                <br>
                                <i>Mobile Phone</i>
                            </td>
                            <td>
                                <span id="phone">' . $head->phone  . '</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Tempat Lahir</strong></u>
                                <br>
                                <i>Place of Birth</i>
                            </td>
                            <td>
                                <span id="place_birth">' . $head->place_birth  . '</span>
                            </td>

                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Status Pernikahan</strong></u>
                                <br>
                                <i>Merital Status</i>
                            </td>
                            <td>
                                <span id="merital_status">' . $head->merital_status  . '</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Tanggal Lahir</strong></u>
                                <br>
                                <i>Date of Birth</i>
                            </td>
                            <td>
                                <span id="birth_date">' . date("d F Y", strtotime($head->birth_date))  . '</span>
                            </td>

                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Agama</strong></u>
                                <br>
                                <i>Religion</i>
                            </td>
                            <td>
                                <span id="religion">' . $head->religion->religion  . '</span>
                            </td>
                        </tr>  

                        <tr>
                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Tinggi Badan</strong></u>
                                <br>
                                <i>Height</i>
                            </td>
                            <td>
                                <span id="height">' . $head->height  . ' </span>cm
                            </td>

                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Kewarganegaraan</strong></u>
                                <br>
                                <i>Nationality</i>
                            </td>
                            <td>
                                <span id="nationality">' . $head->nationality->nationality  . '</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Surat Elektronik</strong></u>
                                <br>
                                <i>Email</i>
                            </td>
                            <td>
                                <span id="email">' . $head->email  . '</span>
                            </td>

                            <td class="table-secondary" style="background-color:#D6D8DB;">
                                <u><strong>Berat Badan</strong></u>
                                <br>
                                <i>Weight</i>
                            </td>
                            <td>
                                <span id="weight">' . $head->weight  . ' </span> kg
                            </td>
                        </tr>   
                    </tbody>
                </table>';

            $out .= '<br><br>';
            $out .= '<span class="lead mb-0"><strong>DOMISILI</strong> / <i>DOMICILIE</i></span><br>';
            $out .= '<table border="1" width="100%"  cellspacing="0" cellpadding="3">
                            <tbody>
                                <tr>
                                <td class="table-secondary" style="background-color:#D6D8DB;">
                                    <u><strong>Alamat sesuai KTP</strong></u>
                                    <br>
                                    <i>Identity Address</i>
                                </td>
                                <td colspan="5">
                                    <span id="identity_address">' . $head->identity_address  . ' </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary" style="background-color:#D6D8DB;">
                                    <u><strong>Kota</strong></u>
                                    <br>
                                    <i>City</i>
                                </td>
                                <td>
                                    <span id="identity_city">' . $head->city->city  . ' </span>
                                </td>
                                <td class="table-secondary" style="background-color:#D6D8DB;">
                                    <u><strong>Provinsi</strong></u>
                                    <br>
                                    <i>Province</i>
                                </td>
                                <td>
                                    <span id="identity_province">' . $head->province->province  . ' </span>
                                </td>
                                <td class="table-secondary" style="background-color:#D6D8DB;">
                                    <u><strong>Kode Pos</strong></u>
                                    <br>
                                    <i>Zip Code</i>
                                </td>
                                <td>
                                    <span id="identity_postal_code">' . $head->city->postal_code  . ' </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary" style="background-color:#D6D8DB;">
                                    <u><strong>Alamat Saat Ini</strong></u>
                                    <br>
                                    <i>Current Address</i>
                                </td>
                                <td colspan="5">
                                    <span id="current_address">' . $head->temporary_address  . ' </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary" style="background-color:#D6D8DB;">
                                    <u><strong>Kota</strong></u>
                                    <br>
                                    <i>City</i>
                                </td>
                                <td>
                                    <span id="current_city">' . $head->currentCity->city  . ' </span>
                                </td>
                                <td class="table-secondary" style="background-color:#D6D8DB;">
                                    <u><strong>Provinsi</strong></u>
                                    <br>
                                    <i>Province</i>
                                </td>
                                <td>
                                    <span id="current_province">' . $head->currentProvince->province  . ' </span>
                                </td>
                                <td class="table-secondary" style="background-color:#D6D8DB;">
                                    <u><strong>Kode Pos</strong></u>
                                    <br>
                                    <i>Zip Code</i>
                                </td>
                                <td>
                                    <span id="current_postal_code">' . $head->currentCity->postal_code  . ' </span>
                                </td>
                            </tr>
                            </tbody>
                         </table>';

            $out .= '<br><br>';
            $out .= '<span class="lead mb-0"><strong>PENDIDIKAN</strong> / <i>EDUCATION</i></span><br>';
            $out .= '<table class="table table-bordered education"  cellspacing="0" cellpadding="3" border="1">
                            <thead>
                                <tr>
                                    <th class="table-secondary" style="background-color:#D6D8DB;">
                                        <strong><u>Tingkat</u></strong>
                                        <br>
                                        <i>Grade</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Sekolah / Universitas</u></strong>
                                        <br>
                                        <i>School / University</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Kota / Lokasi</u></strong>
                                        <br>
                                        <i>City / Location</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Jurusan</u></strong>
                                        <br>
                                        <i>Majoring</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Tanggal Masuk</u></strong>
                                        <br>
                                        <i>Entry Date</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Tanggal Lulus</u></strong>
                                        <br>
                                        <i>Graduate Date</i>
                                    </th>
                                </tr>
                            </thead><tbody>';
            if (!empty($head->employee_educations)) {
                foreach ($head->employee_educations as $rowEducation) {
                    $out .= '<tr class="table-row">
                                            <td><span>' . $rowEducation->education->education . '</span></td>
                                            <td><span>' . $rowEducation->graduate . '</span></td>
                                            <td><span>' . $rowEducation->location . '</span></td>
                                            <td><span>' . $rowEducation->major . '</span></td>
                                            <td><span>' . date('d F Y', strtotime($rowEducation->start_date)) . '</span></td>
                                            <td><span>' . date('d F Y', strtotime($rowEducation->end_date)) . '</span></td>
                                        </tr>';
                }
            } else {
                $out .= '<tr>
                        <td colspan="6" class="text-center">Data Null</td>
                    </tr>';
            }
            $out .= '</tbody></table>';

            $out .= '<br><br>';
            $out .= '<span class="lead mb-0"><strong>BAHASA</strong> / <i>LANGUAGE KNOW</i></span><br>';
            $out .= '<table class="table table-bordered education"  cellspacing="0" cellpadding="3" border="1">
                            <thead>
                                <tr>
                                    <th class="table-secondary" style="background-color:#D6D8DB;">
                                        <strong><u>Bahasa</u></strong>
                                        <br>
                                        <i>Language</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Membaca</u></strong>
                                        <br>
                                        <i>Reading</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Menulis</u></strong>
                                        <br>
                                        <i>Writing</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Berbicara</u></strong>
                                        <br>
                                        <i>Speaking</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Mendengar</u></strong>
                                        <br>
                                        <i>Listening</i>
                                    </th>
                                </tr>
                            </thead><tbody>';
            if (!empty($head->employee_languages)) {
                foreach ($head->employee_languages as $rowLanguage) {
                    $out .= '<tr class="table-row">
                                            <td><span>' . $rowLanguage->language->language . '</span></td>
                                            <td><span>' . $rowLanguage->reading . '</span></td>
                                            <td><span>' . $rowLanguage->writing . '</span></td>
                                            <td><span>' . $rowLanguage->speaking . '</span></td>
                                            <td><span>' . $rowLanguage->listening . '</span></td>
                                        </tr>';
                }
            } else {
                $out .= '<tr>
                        <td colspan="5" class="text-center">Data Null</td>
                    </tr>';
            }
            $out .= '</tbody></table>';


            $out .= '<br><br>';
            $out .= '<span class="lead mb-0"><strong>KELUARGA</strong> / <i>FAMILY</i></span><br>';
            $out .= '<table class="table table-bordered education"  cellspacing="0" cellpadding="3" border="1">
                            <thead>
                                <tr>
                                    <th class="table-secondary" style="background-color:#D6D8DB;">
                                        <strong><u>Susunan Keluarga</u></strong>
                                        <br>
                                        <i>Family Hierarcy</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Nama Lengkap</u></strong>
                                        <br>
                                        <i>Full Name</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Tanggal Lahir</u></strong>
                                        <br>
                                        <i>Birth Date</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Jenis Kelamin</u></strong>
                                        <br>
                                        <i>Gender</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Pendidikan</u></strong>
                                        <br>
                                        <i>Education</i>
                                    </th>
                                     <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Pekerjaan</u></strong>
                                        <br>
                                        <i>Occupation</i>
                                    </th>
                                </tr>
                            </thead><tbody>';
            if (!empty($head->employee_relations)) {
                foreach ($head->employee_relations as $rowRelation) {
                    $out .= '<tr class="table-row">
                                            <td><span>' . $rowRelation->relationship->relationship . '</span></td>
                                            <td><span>' . $rowRelation->name . '</span></td>
                                            <td><span>' . date('d F Y', strtotime($rowRelation->birth_date)) . '</span></td>
                                            <td><span>' . UserHelper::get_gender_employee($rowRelation->gender) . '</span></td>
                                            <td><span>' . $rowRelation->education . '</span></td>
                                            <td><span>' . $rowRelation->occupation . '</span></td>
                                        </tr>';
                }
            } else {
                $out .= '<tr>
                        <td colspan="6" class="text-center">Data Null</td>
                    </tr>';
            }
            $out .= '</tbody></table>';

            $out .= '<br><br>';
            $out .= '<span class="lead mb-0"><strong>KONTAK DARURAT</strong> / <i>EMERGENCY CALL</i></span><br>';
            $out .= '<table class="table table-bordered education"  cellspacing="0" cellpadding="3" border="1">
                            <thead>
                                <tr>
                                    <th class="table-secondary" style="background-color:#D6D8DB;">
                                        <strong><u>Susunan Keluarga</u></strong>
                                        <br>
                                        <i>Family Hierarcy</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Nama Lengkap</u></strong>
                                        <br>
                                        <i>Full Name</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Alamat</u></strong>
                                        <br>
                                        <i>Address</i>
                                    </th>
                                    <th class="text-center table-secondary" style="background-color:#D6D8DB;text-align:center;">
                                        <strong><u>Telepon</u></strong>
                                        <br>
                                        <i>Phone</i>
                                    </th>                                   
                                </tr>
                            </thead><tbody>';
            if (!empty($head->employee_emergency_calls)) {
                foreach ($head->employee_emergency_calls as $rowRelation) {
                    $out .= '<tr class="table-row">
                                            <td><span>' . $rowRelation->relationship->relationship . '</span></td>
                                            <td><span>' . $rowRelation->name . '</span></td>
                                            <td><span>' . $rowRelation->address . '</span></td>
                                            <td><span>' . $rowRelation->phone . '</span></td>
                                        </tr>';
                }
            } else {
                $out .= '<tr>
                        <td colspan="4" class="text-center">Data Null</td>
                    </tr>';
            }
            $out .= '</tbody></table>';

            $out .= '<br><br>';
            $out .= '<span class="lead mb-0"><strong>PENGALAMAN kERJA</strong> / <i>WORKING EXPERIENCES</i></span><br>';
            $out .= '';
            if (!empty($head->employee_experiences)) {
                foreach ($head->employee_experiences as $rowExperience) {
                    $out .= '<table class="table table-bordered education"  cellspacing="0" cellpadding="3" border="1">
                     <tbody>
                     <tr class="table-row">
                            <td class="table-secondary" style="background-color:#D6D8DB;"><strong><u>Nama Perusahaan</u></strong><br><i>Company Name</i></td>
                            <td colspan="3"><span id="company_name">' . $rowExperience->company . ' </span></td>
                        </tr>
                        <tr class="table-row">
                            <td class="table-secondary" style="background-color:#D6D8DB;"><strong><u>Alamat</u></strong><br><i>Address</i></td>
                            <td colspan="3"><span id="exp_address">' . $rowExperience->address . ' </span></td>
                        </tr>
                        <tr class="table-row">
                            <td class="table-secondary" style="background-color:#D6D8DB;"><strong><u>Jabatan</u></strong><br><i>Position</i></td>
                            <td><span id="position">' . $rowExperience->job_title . ' </span></td>
                            <td class="table-secondary" style="background-color:#D6D8DB;"><strong><u>Gaji</u></strong><br><i>Salary</i></td>
                            <td><span id="salary">' . number_format($rowExperience->salary, 0, ',', '.') . ' </span></td>
                        </tr>
                        <tr class="table-row">
                            <td class="table-secondary" style="background-color:#D6D8DB;"><strong><u>Tanggal Mulai</u></strong><br><i>Start Date</i></td>
                            <td><span id="exp_start_date">' . date('d F Y', strtotime($rowExperience->start_date)) . ' </span></td>
                            <td class="table-secondary" style="background-color:#D6D8DB;"><strong><u>Tanggal Selesai</u></strong><br><i>End Date</i></td>
                            <td><span id="exp_end_date">' . date('d F Y', strtotime($rowExperience->end_date)) . ' </span></td>
                        </tr>
                        <tr class="table-row">
                            <td class="table-secondary" style="background-color:#D6D8DB;"><strong><u>Deskripsi Pekerjaan</u></strong><br><i>Job Description</i></td>
                            <td colspan="3"><span id="job_desc">' . $rowExperience->job_desc . ' </span></td>
                        </tr>
                        <tr class="table-row">
                            <td class="table-secondary" style="background-color:#D6D8DB;"><strong><u>Alasan Berhenti</u></strong><br><i>Reason of Leaving</i></td>
                            <td colspan="3"><span id="reason">' . $rowExperience->reason . ' </span></td>
                        </tr>
                        </tbody>
                 </table>';
                }
            }

            $out .= '<br><br>';
            $out .= '<span class="lead mb-0"><strong>PERNYATAAN</strong> / <i>STATEMENT</i></span><br>';
            $out .= '<table class="table table-bordered" border="1" cellpadding="3">
                            <thead class="text-center" style="">
                                <tr style="background-color:#D6D8DB;text-align:center;">
                                    <th width="5%">No</th>
                                    <th  width="45%">
                                    Pertanyaan
                                    <br>
                                    <i>(Question)</i>
                                    </th>
                                     <th width="10%">Ya
                                        <br>
                                        <i>(Yes)</i>
                                    </th>
                                    <th width="10%">Tidak
                                        <br>
                                        <i>(No)</i>
                                    </th>
                                    <th width="30%">Penjelasan
                                        <br>
                                        <i>(Remarks)</i>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                            ';
            if (!empty($head->employee_questions)) {
                $no = 1;
                foreach ($head->employee_questions as $idx => $rowQuestion) {
                    $isi = '';
                    if ($rowQuestion->bipolar == 'Y') {
                        $isi = 'Yes';
                    } else {
                        $isi = 'No';
                    }
                    $out .= '<tr>
                                                <td width="5%" style="text-align:center;">' . $no . '</td>
                                                <td width="45%"><strong><u>' . $rowQuestion->question_form->question . '</u></strong>
                                                <br>
                                                <i>(' . $rowQuestion->question_form->question_translate . ')</i>
                                                </td>';
                    if ($rowQuestion->question_form->bipolar === 't') {
                        $out .= '<td width="10%" style="text-align:center;">' . $isi . '</td>';
                        $out .= '<td width="10%" style="text-align:center;">' . $isi . '</td>';
                        $out .= '<td width="30%" style="text-align:center;">' . $rowQuestion->remark . '</td>';
                    } else {
                        $out .= '<td colspan="3">' . $rowQuestion->answer . '</td>';
                    }

                    $out .= '</tr>';
                    $no++;
                }
            } else {
            }

            $out .= '</tbody></table>';
            PDF::writeHTML($out, true, false, true, false, '');


            PDF::Output('Application Form - ' . $head->full_name . '.pdf', 'I');
        }
     
    }
}
