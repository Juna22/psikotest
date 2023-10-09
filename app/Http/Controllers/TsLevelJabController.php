<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\Ts_leveljab;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;

class TsLevelJabController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $datas = Ts_leveljab::orderBy('lvl_seq', 'asc')->get();

            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_show = URL::to('/leveljabs') . '/' . $id;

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

                    $menu .= "						<button class='btn btn-default view' type='button' data-id='$id'>View</button>";
                    if ($access_user->edit == 't') {
                        $menu .= "						<button class='btn btn-default edit' type='button' data-id='$id'>Edit</button>";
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

        $data['head_title'] = 'Level Jabatan';
        return view('admin.leveljabs.index', $data, compact('access_user'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'lvl_kode' => 'required|unique:ts_leveljabs',
                'lvl_nama' => 'required|unique:ts_leveljabs',
                'lvl_seq' => 'required|integer'
            ],
            [
                'lvl_kode.required'   => 'Level Code is Required',
                'lvl_kode.unique'   => 'Level Code is Already Used',
                'lvl_kode.min'   => 'Level Code must be 2 digits',
                'lvl_kode.max'   => 'Level Code must be 2 digits',
                'lvl_nama.required'   => 'Level Name is Required',
                'lvl_nama.unique'   => 'Level Name is Already Used',
                'lvl_seq.required'   => 'Ordering is Required',
                'lvl_seq.integer'   => 'Ordering must be a number',
            ]
        );

        try {

            Ts_leveljab::create([
                'lvl_kode' => $request->lvl_kode,
                'lvl_nama' => strtoupper($request->lvl_nama),
                'lvl_seq' => $request->lvl_seq
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Inserted Successfully',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Inserted Failed : ' . $e->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);

        $datas = Ts_leveljab::find($id);

        return response()->json($datas);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $Leveljabs = Ts_leveljab::find($id);

        if ($request->lvl_nama != $Leveljabs->lvl_nama) {
            $request->validate(
                [
                    'lvl_nama' => 'required|unique:ts_leveljabs'
                ],
                [
                    'lvl_nama.required'   => 'Level Name is Required',
                    'lvl_nama.unique'   => 'Level Name is Already Used',
                ]
            );
        }

        $request->validate(
            [
                'lvl_seq' => 'required|integer',
            ],
            [
                'lvl_seq.required'   => 'Ordering is Required',
                'lvl_seq.required'   => 'Ordering must be a number',
            ]
        );

        try {

            $Leveljabs->update([
                'lvl_kode' => $request->lvl_kode,
                'lvl_nama' => strtoupper($request->lvl_nama),
                'lvl_seq' => $request->lvl_seq
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data Updated Successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Updated Failed : ' . $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        $id = decrypt($id);
        try {
            Ts_leveljab::findOrFail($id)->delete();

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