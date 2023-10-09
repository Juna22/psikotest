<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\User;
use App\Models\Plant;
use App\Models\Ts_test_header;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class TsPesertaController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $peserta = User::orderBy('plant')->orderBy('name')->where('is_admin', false)->whereIn('plant', UserHelper::checkPlantAccess())->get();

            return DataTables::of($peserta)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/peserta') . '/' . $id . '/edit';
                    $par_show = URL::to('/admin/peserta') . '/' . $id;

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

        $data['head_title'] = 'List Peserta';
        return view('admin.peserta.index', $data, compact('access_user'));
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
        return view('admin.peserta.form_add', $data);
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
                    'password' => bcrypt($request->password),
                    'reset_password_date' => now(),
                    'remember_token' => Str::random(10),
                    'is_admin' => 0,
                )
            );
        }

        if (!empty($errormsg)) {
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

        $data['arr_plants'] = Plant::orderBy('plant_code')->whereIn('plant_code', UserHelper::checkPlantAccess())->get();
        $data['arr_genders'] = UserHelper::get_genders();

        return view('admin.peserta.form_edit', $data);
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
}