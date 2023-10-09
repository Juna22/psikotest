<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\Ts_soal1;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;

class Tssoal1Controller extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $datas = Ts_soal1::orderBy('id')->get();

            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_show = URL::to('/soal1') . '/' . $id;

                    $menu = '';
                    $menu .= "<td align='center'>";
                    $menu .= "	<div class='btn-group'>";
                    $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
                    $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
                    $menu .= "				<span class='caret'></span>";
                    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
                    $menu .= '			</button>';
                    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
                    $menu .= '			<li>';
                    $menu .= "				<div class='row'>";
                    $menu .= "					<div class='btn-group-vertical'>";
                    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";
                    if ($access_user->edit == 't') {
                        $menu .= "						<button class='btn btn-default edit' type='button' data-toggle=modal data-target=.formAddPlant data-id='$id'>Edit</button>";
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

        return view('soal1.index', compact('access_user'));
    }

    public function store(Request $request)
    {
        try {
            Ts_soal1::create([
                'soal' => $request->soal,
                'kunci_jawaban' => $request->kunci_jawaban
            ]);

            return response()->json([
                'message' => 'Data Inserted Successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Data Inserted Failed : ' . $e->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);

        $dt = TsSoal1::find($id);

        return response()->json($dt);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $dt = Ts_soal1::find($id);

        if ($request->id != $dt->id) {
            $rules['id'] = 'required|unique:ts_soal1';
        }

        $request->validate($rules);

        try {
            $datas->update([
                'soal' => $request->soal,
                'kunci_jawaban' => $request->kunci_jawaban
            ]);

            return response()->json([
                'message' => 'Data Updated Successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Data Updated Failed : ' . $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        $id = decrypt($id);
        try {
            Ts_soal1::findOrFail($id)->delete();

            return response()->json([
                'message' => 'Data Deleted Successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Data Deleted Failed :' . $e->getMessage()
            ]);
        }
    }
}