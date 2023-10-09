<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\Plant;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;

class PlantController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $plants = Plant::orderBy('plant_code')->get();

            return DataTables::of($plants)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_show = URL::to('/plants') . '/' . $id;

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

        $data['head_title'] = 'Plant';
        return view('admin.plants.index', $data, compact('access_user'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'plant_code' => 'required|unique:plants',
                'plant' => 'required|unique:plants'
            ],
            [
                'plant_code.required'   => 'Plant Code is Required',
                'plant_code.unique'   => 'Plant Code is Already Used',
                'plant.required'   => 'Plant Name is Required',
                'plant.unique'   => 'Plant Name is Already Used',
            ]
        );

        try {
            Plant::create([
                'plant_code' => $request->plant_code,
                'plant' => $request->plant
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

        $plant = Plant::find($id);

        return response()->json($plant);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $plant = Plant::find($id);

        if ($request->plant_code != $plant->plant_code) {
            // $rules['plant_code'] = 'required|unique:plants';

            $request->validate(
                [
                    'plant_code' => 'required|unique:plants'
                ],
                [
                    'plant_code.required'   => 'Plant Code is Required',
                    'plant_code.unique'   => 'Plant Code is Already Used',
                ]
            );
        }


        if ($request->plant != $plant->plant) {
            // $rules['plant'] = 'required|unique:plants';

            $request->validate(
                [
                    'plant' => 'required|unique:plants'
                ],
                [
                    'plant.required'   => 'Plant Name is Required',
                    'plant.unique'   => 'Plant Name is Already Used',
                ]
            );
        }

        // $request->validate($rules);

        try {
            $plant->update([
                'plant_code' => $request->plant_code,
                'plant' => $request->plant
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
            Plant::findOrFail($id)->delete();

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
