<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\EvaluationCategory;
use App\Models\EvaluationIndicator;
use App\Models\EvaluationIndicatorDetail;
use Error;
// use App\Models\EvaluationCategoryDetail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;

class EvaluationIndicatorController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $categories = EvaluationIndicator::orderBy('id')->get();

            return DataTables::of($categories)
                ->addIndexColumn()
                ->addColumn('used', function ($row) {
                    return (($row->used == 't') ? 'TRAINER' : 'MANAGEMENT TRAINEE');
                })
                ->addColumn('status', function ($row) {
                    return (($row->status == 't') ? 'Aktif' : 'Non-Aktif');
                })
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/evaluationindicator') . '/' . $id . '/edit';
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
                        $menu .= "						<button class='btn btn-default edit' type='button' onClick=window.location='$par_edit'>Edit</button>";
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

        $data['head_title'] = 'Indikator Penilaian';
        return view('admin.evaluationindicator.index', $data, compact('access_user'));
    }

    public function create()
    {
        $data['head_title'] = 'Indikator Penilaian - Form Add';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/evaluationindicator');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';

        $data['fl_readonly_mulai'] = '';

        return view('admin.evaluationindicator.form', $data);
    }

    public function store(Request $request)
    {

        try {
            $indicatorDetail = array();
            $indicator = EvaluationIndicator::insertGetId([
                'status' => 't',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'used' => $request->used
            ]);

            if (!empty($request->evaluation_indicator_details)) {
                foreach ($request->evaluation_indicator_details as $idx => $valData) {
                    $indicatorDetail[$idx]['used'] = $request->used;
                    $indicatorDetail[$idx]['evaluation_indicator_id'] = $indicator;
                    $indicatorDetail[$idx]['evaluation_category_id'] = $valData['evaluation_category_id'];
                    $indicatorDetail[$idx]['sub_indicator'] = $valData['sub_indicator'];
                    $indicatorDetail[$idx]['weight'] = $valData['weight'];
                    $indicatorDetail[$idx]['description'] = $valData['description'];
                }
            }

            EvaluationIndicatorDetail::insert($indicatorDetail);

            return redirect()->route('evaluationindicator.index')->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Insert Failed : ' . $e->getMessage());
        }
    }


    public function newstore(Request $request)
    {
        if (!empty($request->id)) {
            $dataIndicator = EvaluationIndicatorDetail::find($request->id);

            $dataIndicator->evaluation_indicator_id = $request->evaluation_indicator_id;
            $dataIndicator->used = $request->used;
            $dataIndicator->evaluation_category_id = $request->evaluation_category_id;
            $dataIndicator->sub_indicator = $request->sub_indicator;
            $dataIndicator->weight = $request->weight;
            $dataIndicator->description = $request->description;

            $dataIndicator->save();

            return response()->json([
                'status' => 200,
                'message' => 'Data Create Successfully'
            ]);
        } else {
            try {
                EvaluationIndicatorDetail::insert([
                    'evaluation_indicator_id' => $request->evaluation_indicator_id,
                    'used' => $request->used,
                    'evaluation_category_id' => $request->evaluation_category_id,
                    'sub_indicator' => $request->sub_indicator,
                    'weight' => $request->weight,
                    'description' => $request->description
                ]);

                return response()->json([
                    'status' => 200,
                    'message' => 'Data Create Successfully'
                ]);
            } catch (Exception $error) {
                return response()->json([
                    'status' => $error,
                    'message' => $error->getMessage()
                ]);
            }
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);
        $data['data'] = EvaluationIndicator::where('id', $id)->with(['indicatorDetail'])->first();
        $data['categories'] = EvaluationCategory::where('used', $data['data']['used'])->get();
        $data['head_title'] = 'Indikator Penilaian - Form Edit';
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/evaluationindicator/' . encrypt($id));
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';

        $data['fl_readonly_mulai'] = '';

        return view('admin.evaluationindicator.edit', $data);
    }

    public function update(Request $request, $id)
    {

        $id = decrypt($id);

        try {
            $indicatorDetail = array();
            $evaluationIndicator = EvaluationIndicator::find($id);
            // dd($evaluationIndicator);
            if (!empty($request->evaluation_indicator_details)) {
                foreach ($request->evaluation_indicator_details as $idx => $valData) {
                    $indicatorDetail[$idx]['used'] = $evaluationIndicator->used;
                    $indicatorDetail[$idx]['evaluation_indicator_id'] = $id;
                    $indicatorDetail[$idx]['evaluation_category_id'] = $valData['evaluation_category_id'];
                    $indicatorDetail[$idx]['sub_indicator'] = $valData['sub_indicator'];
                    $indicatorDetail[$idx]['weight'] = $valData['weight'];
                    $indicatorDetail[$idx]['description'] = $valData['description'];
                }
            }

            if (!empty($indicatorDetail)) {
                EvaluationIndicatorDetail::where('evaluation_indicator_id', $id)->delete();
                EvaluationIndicatorDetail::insert($indicatorDetail);
            }

            return redirect()->route('evaluationindicator.index')->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Insert Failed : ' . $e->getMessage());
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

    public function getcategory(Request $request)
    {
        // if ($request()->ajax()) {
        $categories = EvaluationCategory::where('used', $request->id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $categories
        ]);
        // }
    }
}
