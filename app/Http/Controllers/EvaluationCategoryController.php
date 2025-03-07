<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\EvaluationCategory;
// use App\Models\EvaluationCategoryDetail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;

class EvaluationCategoryController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $categories = EvaluationCategory::orderBy('id')->get();

            return DataTables::of($categories)
                ->addIndexColumn()
                ->addColumn('used', function ($row) {
                    return (($row->used == 't') ? 'TRAINER' : 'MANAGEMENT TRAINEE');
                })
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/evaluationcategory') . '/' . $id . '/edit';
                    $par_show = URL::to('/admin/evaluationcategory/view') . '/' . $id;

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

                    // $menu .= "						<button class='btn btn-default view' type='button' onClick=window.location='$par_show'>View</button>";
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

        $data['head_title'] = 'Kategori Penilaian';
        return view('admin.evaluationcategory.index', $data, compact('access_user'));
    }

    public function create()
    {
        $data['head_title'] = 'Kategori Penilaian - Form Add';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/evaluationcategory');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';

        $data['fl_readonly_mulai'] = '';

        return view('admin.evaluationcategory.form', $data);
    }

    public function store(Request $request)
    {
        $dataDetail = array();
        $request->validate(
            [
                'category' => 'required',
                'used' => 'required'
            ],
        );

        try {

             EvaluationCategory::insertGetId([
                'category' => $request->category,
                'used' => $request->used
            ]);

            // if (!empty($request->evaluation_category_details)) {
            //     foreach ($request->evaluation_category_details as $i => $valRow) {
            //         $dataDetail[$i]['evaluation_category_id'] = $head;
            //         $dataDetail[$i]['name'] = $valRow['name'];
            //         $dataDetail[$i]['description'] = $valRow['description'];
            //     }

            //     EvaluationCategoryDetail::insert($dataDetail);
            // }

            // return redirect()->route('evaluationcategory.index')->with('success', 'Data Insert Successfully');
            return response()->json([
                'status' => 'success',
                'message' => 'Data Inserted Successfully',
            ]);
        } catch (Exception $e) {
            // return redirect()->back()->with('error', 'Data Insert Failed : ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Data Inserted Failed : ' . $e->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);
        $evaluationCategory = EvaluationCategory::find($id);
        return response()->json($evaluationCategory);
        // $data['data'] = EvaluationCategory::find($id); 
        // $data['details'] = EvaluationCategoryDetail::where('evaluation_category_id', $id)->get()       ;
        // $data['head_title'] = 'Kategori Evaluasi - Form Edit';
        // $data['method'] = '<input type="hidden" name="_method" value="put">';
        // $data['fl_readonly'] = '';
        // $data['action'] = url('admin/evaluationcategory/'. encrypt($id));
        // $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
        //                             <i class="fas fa-save"></i> Simpan
        //                         </button>';

        // $data['fl_readonly_mulai'] = '';

        // return view('admin.evaluationcategory.form', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $category = EvaluationCategory::find($id);

        // $dataDetail = array();

        try {
            $category->update([
                'category' => $request->category,
                'used' => $request->used
            ]);

            // if (!empty($request->evaluation_category_details)) {
            //     foreach ($request->evaluation_category_details as $i => $valRow) {
            //         $dataDetail[$i]['evaluation_category_id'] = $id;
            //         $dataDetail[$i]['name'] = $valRow['name'];
            //         $dataDetail[$i]['description'] = $valRow['description'];
            //     }
            
            // }

            // if (!empty($dataDetail)) {
            //     EvaluationCategoryDetail::where('evaluation_category_id', $id)->delete();
            //     EvaluationCategoryDetail::insert($dataDetail);
            // }            

            // return redirect()->route('evaluationcategory.index')->with('success', 'Data Insert Successfully');
            return response()->json([
                'status' => 'success',
                'message' => 'Data Updated Successfully'
            ]);
        } catch (Exception $e) {
            // return redirect()->back()->with('error', 'Data Insert Failed : ' . $e->getMessage());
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
            EvaluationCategory::findOrFail($id)->delete();
            // EvaluationCategoryDetail::where('evaluation_category_id', $id)->delete();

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
