<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\User;
use App\Models\User_access;
use App\Models\User_access_plant;
use App\Models\Menu;
use App\Models\Plant;
use App\Models\MtCategories;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $datas = User::orderBy('name')->where('is_admin', true)->get();            
            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('plant_access', function ($row) {
                    $out = '';
                    if (!empty($row->plant_akses)) {
                        foreach ($row->plant_akses as $ak) {
                            $out .= $out == '' ? '' : ', ';
                            $out .= $ak['plant'];
                        }

                    }
                    return $out;
                })
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/users') . '/' . $id . '/edit';
                    $par_show = URL::to('/admin/users') . '/' . $id;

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

        $data['head_title'] = 'List User Admin';

        return view('admin.users.index', $data, compact('access_user'));
    }

    public function create()
    {
        $data['head_title'] = 'User Admin - Form Add';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['lbl_pass'] = 'Password';
        $data['action'] = url('admin/users');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';
        $data['arr_plants'] = Plant::orderBy('plant_code')->get();
        $data['arr_menus'] = Menu::all();
        $data['data_menu'] = [];
        $data['question_access'] = MtCategories::orderBy('id')->get();
        return view('admin.users.form', $data);
    }

    public function store(Request $request)
    {
        
        $request->validate(
            [
                'username' => 'required|unique:users',
                'name' => 'required',
                'plant' => 'required',
                'status' => 'required',
                'password' => 'required|min:6',
                'view' => 'required',
            ]
        );

        $fdetail = array();
        foreach ($request->view as $seq => $val) {
            $menu = decrypt($request->menu[$seq]);
            $view = $val;
            $add = !empty($request->add[$seq]) ? $request->add[$seq] : 'f';
            $edit = !empty($request->edit[$seq]) ? $request->edit[$seq] : 'f';
            $del = !empty($request->del[$seq]) ? $request->del[$seq] : 'f';

            array_push(
                $fdetail,
                array(
                    'username' => $request->username,
                    'menuid' => $menu,
                    'view' => $view,
                    'add' => $add,
                    'edit' => $edit,
                    'delete' => $del,
                )
            );
        }

        $fplants = array();
        foreach ($request->plant as $plkode) {
            array_push(
                $fplants,
                array(
                    'username' => $request->username,
                    'plant' => $plkode,
                )
            );
        }

        try {
            User::create([
                'username' => $request->username,
                'no_ktp' => strtotime("now"),
                'name' => $request->name,
                'email' => $request->username,
                'email_verified_at' => now(),
                'status' => $request->status,
                'password' => bcrypt($request->password),
                'reset_password_date' => now(),
                'remember_token' => Str::random(10),
                'is_admin' => 1,
                'mentor' => $request->mentor,
                'question_access' => (!empty($request->questions_access) ? implode(',', $request->questions_access) : '')
            ]);

            User_access_plant::where('username', $request->username)->delete();
            User_access_plant::insert($fplants);

            User_access::where('username', $request->username)->delete();
            User_access::insert($fdetail);

            return redirect(url('admin/users'))->with('success', 'Data Inserted Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Inserted Failed : ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);

        $data['data'] = User::find($id);

        $menus = User_access::where('username', $data['data']->username)->get();

        $arr_access = [];
        if (isset($menus)) {
            foreach ($menus as $mkval) {
                $arr_access[$mkval->menuid]['view'] = $mkval->view == 't' ? 'checked' : '';
                $arr_access[$mkval->menuid]['add'] = $mkval->add == 't' ? 'checked' : '';
                $arr_access[$mkval->menuid]['edit'] = $mkval->edit == 't' ? 'checked' : '';
                $arr_access[$mkval->menuid]['delete'] = $mkval->delete == 't' ? 'checked' : '';
            }
        }

        $data['data_menu'] = $arr_access;

        $data['head_title'] = 'User Admin - Form Edit';
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['fl_readonly'] = 'readonly';
        $data['lbl_pass'] = '*Biarkan kosong jika tidak diubah';
        $data['action'] = url('admin/users/' . encrypt($id));
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';
        $data['arr_plants'] = Plant::orderBy('plant_code')->get();
        $data['arr_menus'] = Menu::all();
        $data['question_access'] = MtCategories::orderBy('id')->get();
        return view('admin.users.form', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $datas = User::find($id);

        if ($request->username != $datas->username) {
            $request->validate(
                [
                    'username' => 'required|unique:users',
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
                'view' => 'required',
            ]
        );

        $fdetail = array();
        foreach ($request->view as $seq => $val) {
            $menu = decrypt($request->menu[$seq]);
            $view = $val;
            $add = !empty($request->add[$seq]) ? $request->add[$seq] : 'f';
            $edit = !empty($request->edit[$seq]) ? $request->edit[$seq] : 'f';
            $del = !empty($request->del[$seq]) ? $request->del[$seq] : 'f';

            array_push(
                $fdetail,
                array(
                    'username' => $request->username,
                    'menuid' => $menu,
                    'view' => $view,
                    'add' => $add,
                    'edit' => $edit,
                    'delete' => $del,
                )
            );
        }

        $fplants = array();
        foreach ($request->plant as $plkode) {
            array_push(
                $fplants,
                array(
                    'username' => $request->username,
                    'plant' => $plkode,
                )
            );
        }


        try {
            $datas->update([
                'name' => $request->name,
                'status' => $request->status
            ]);

            if (!empty($request->password)) {
                $datas->update([
                    'password' => bcrypt($request->password),
                    'reset_password_date' => now(),
                ]);
            }


            User_access_plant::where('username', $request->username)->delete();
            User_access_plant::insert($fplants);

            User_access::where('username', $request->username)->delete();
            User_access::insert($fdetail);

            return redirect(url('admin/users'))->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $id = decrypt($id);

        $data['data'] = User::find($id);

        $menus = User_access::where('username', $data['data']->username)->get();

        $arr_access = [];
        if (isset($menus)) {
            foreach ($menus as $mkval) {
                $arr_access[$mkval->menuid]['view'] = $mkval->view == 't' ? 'checked' : '';
                $arr_access[$mkval->menuid]['add'] = $mkval->add == 't' ? 'checked' : '';
                $arr_access[$mkval->menuid]['edit'] = $mkval->edit == 't' ? 'checked' : '';
                $arr_access[$mkval->menuid]['delete'] = $mkval->delete == 't' ? 'checked' : '';
            }
        }

        $data['data_menu'] = $arr_access;

        $data['head_title'] = 'User Admin - Form Show';
        $data['method'] = '';
        $data['fl_readonly'] = 'readonly';
        $data['lbl_pass'] = '******';
        $data['action'] = '#';
        $data['button_aksi'] = '';
        $data['arr_plants'] = Plant::orderBy('plant_code')->get();
        $data['arr_menus'] = Menu::all();
        $data['question_access'] = MtCategories::orderBy('id')->get();
        return view('admin.users.form', $data);
    }

    public function destroy($id)
    {
        $id = decrypt($id);

        $df = User::find($id);

        try {

            User_access::where('username', $df->username)->delete();
            User_access_plant::where('username', $df->username)->delete();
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