<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\Ts_grouptest_header;
use App\Models\Ts_kategori_test;
use App\Models\Ts_grouptest_detail;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

use Yajra\DataTables\Facades\DataTables;

class AccessGroupController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $datas = Ts_grouptest_header::orderBy('gth_seq')->get();

            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/accessgroups') . '/' . $id . '/edit';
                    $par_show = URL::to('/admin/accessgroups') . '/' . $id;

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

        $data['head_title'] = 'List Group Test';

        $data['arr_kategori'] = Ts_kategori_test::orderBy('id')->get();

        return view('admin.accessgroups.index', $data, compact('access_user'));
    }

    public function create()
    {
        $data['head_title']  = 'Group Test - Form Add';
        $data['method']      = '';
        $data['fl_readonly'] = '';
        $data['action']      = url('admin/accessgroups');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';
        $data['arr_kategori'] = Ts_kategori_test::orderBy('id')->get();
        return view('admin.accessgroups.form', $data);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'gth_kode' => 'required|min:3|max:3|unique:ts_grouptest_headers',
                'gth_nama' => 'required|unique:ts_grouptest_headers',
                'gth_seq' => 'required|integer',
                'chk'     => 'required',
            ],
            [
                'gth_kode.required'   => 'Group Code is Required',
                'gth_kode.unique'   => 'Group Code is Already Used',
                'gth_kode.min'   => 'Group Code must be 3 digits',
                'gth_kode.max'   => 'Group Code must be 3 digits',
                'gth_nama.required'   => 'Group Name is Required',
                'gth_nama.unique'   => 'Group Name is Already Used',
                'gth_seq.required'   => 'Ordering is Required',
                'gth_seq.integer'   => 'Ordering must be a number',
                'chk.required'   => 'Jenis Test is Required',
            ]
        );

        $errormsg = '';
        $fdetail  = array();
        foreach ($request->chk as $chkval) {

            $idkat      = decrypt($request->kat[$chkval]);
            $katnama    = $request->katnama[$chkval];
            $kat_times  = $request->kat_times[$chkval];
            $kat_seq    = $request->kat_seq[$chkval];

            if (!is_numeric($kat_times)) {
                $errormsg .= '- ' . $katnama . ', Durasi harus angka.<br>';
            }

            if (!is_numeric($kat_seq)) {
                $errormsg .= '- ' . $katnama . ', Urutan harus angka.<br>';
            }

            array_push(
                $fdetail,
                array(
                    'gtd_kode'      => $request->gth_kode,
                    'gtd_kat'       => $idkat,
                    'gtd_times'     => $kat_times,
                    'gtd_seq'       => $kat_seq,
                )
            );
        }

        if (!empty($errormsg)) {
            return redirect()->back()->with('error', $errormsg);
        } else {

            try {
                Ts_grouptest_header::create([
                    'gth_kode' => $request->gth_kode,
                    'gth_nama' => strtoupper($request->gth_nama),
                    'gth_seq' => $request->gth_seq
                ]);

                Ts_grouptest_detail::insert($fdetail);

                return redirect(url('admin/accessgroups'))->with('success', 'Data Inserted Successfully');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Data Inserted Failed : ' . $e->getMessage());
            }
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);

        $data['data'] = Ts_grouptest_header::find($id);
        $data['head_title']  = 'Group Test - Form Edit';
        $data['action']      = url('admin/accessgroups/' . encrypt($id));
        $data['method']      = '<input type="hidden" name="_method" value="put">';
        $data['fl_readonly'] = 'readonly';
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';
        $data['arr_kategori'] = Ts_kategori_test::orderBy('id')->get();
        return view('admin.accessgroups.form', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $grouptest = Ts_grouptest_header::find($id);




        if ($request->gth_nama != $grouptest->gth_nama) {
            $request->validate(
                [
                    'gth_nama' => 'required|unique:ts_grouptest_header'
                ],
                [
                    'gth_nama.required'   => 'Group Name is Required',
                    'gth_nama.unique'   => 'Group Name is Already Used',
                ]
            );
        }

        $request->validate(
            [
                'gth_seq' => 'required|integer',
                'chk' => 'required',
            ],
            [
                'gth_seq.required'   => 'Ordering is Required',
                'gth_seq.required'   => 'Ordering must be a number',
                'chk.required'   => 'Jenis Test is Required',
            ]
        );

        $errormsg = '';
        $fdetail  = array();
        foreach ($request->chk as $chkval) {
            $idkat      = decrypt($request->kat[$chkval]);
            $katnama    = $request->katnama[$chkval];
            $kat_times  = $request->kat_times[$chkval];
            $kat_seq    = $request->kat_seq[$chkval];

            if (!is_numeric($kat_times)) {
                $errormsg .= '- ' . $katnama . ', Durasi harus angka.<br>';
            }

            if (!is_numeric($kat_seq)) {
                $errormsg .= '- ' . $katnama . ', Urutan harus angka.<br>';
            }

            array_push(
                $fdetail,
                array(
                    'gtd_kode'      => $request->gth_kode,
                    'gtd_kat'       => $idkat,
                    'gtd_times'     => $kat_times,
                    'gtd_seq'       => $kat_seq,
                )
            );
        }


        if (!empty($errormsg)) {
            return redirect()->back()->with('error', $errormsg);
        } else {

            try {
                $grouptest->update([
                    'gth_kode' => $request->gth_kode,
                    'gth_nama' => strtoupper($request->gth_nama),
                    'gth_seq' => $request->gth_seq
                ]);

                Ts_grouptest_detail::where('gtd_kode', $request->gth_kode)->delete();

                Ts_grouptest_detail::insert($fdetail);

                return redirect(url('admin/accessgroups'))->with('success', 'Data Updated Successfully');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
            }
        }
    }

    public function show($id)
    {
        $id = decrypt($id);

        $data['data'] = Ts_grouptest_header::find($id);
        $data['head_title']  = 'Group Test - Form Show';
        $data['action']      = '#';
        $data['method']      = '';
        $data['fl_readonly'] = 'readonly';
        $data['button_aksi'] = '';
        $lvlkode = $data['data']->gth_kode;

        $data['arr_kategori'] = Ts_grouptest_detail::join('ts_kategori_tests', 'gtd_kat', '=', 'ts_kategori_tests.id')->where('ts_grouptest_details.gtd_kode', $lvlkode)->orderBy('gtd_seq')->get(['ts_kategori_tests.*', 'ts_grouptest_details.gtd_seq']);

        return view('admin.accessgroups.form', $data);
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
}