<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\Evaluation;
use App\Models\EvaluationCategory;
use App\Models\EvaluationDetail;
use App\Models\EvaluationIndicatorDetail;
use App\Models\EvaluationSchedule;
use App\Models\EvaluationScheduleDetail;
use App\Models\MtCategories;
use App\Models\User;
// use App\Models\EvaluationCategoryDetail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;

class EvaluationMtController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $date_from = isset($_REQUEST['date_from']) ? $_REQUEST['date_from'] : date('Y-m-01');
            $date_to = isset($_REQUEST['date_to']) ? $_REQUEST['date_to'] : date('Y-m-d');

            $evaluation = EvaluationSchedule::orderBy('id')->where('trainer_id', Auth::user()->id)->where('evaluation_schedules.date_start', '>=', $date_from)
            ->where('evaluation_schedules.date_start', '<=', $date_to)->get();

            return DataTables::of($evaluation)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/evaluation') . '/' . $id . '/edit';
                    $par_form = URL::to('/admin/evaluationmt/form') . '/' . $id;

                    $menu = '';
                    $menu .= "<td align='center'>";

                    if (strtotime($row->date_end) >= strtotime(date('Y-m-d'))) {
                        if (($row->status != 'f') ) {
                            $menu .= "	<button class='btn btn-xs btn-default view' type='button' onClick=window.location='$par_form'><i class='fas fa-clipboard-list'></i> Form</button>";
                        } else {
                            $menu .= "<span class='badge bg-success'>Finish</span>";
                        }
                        
                    } else {
                        $menu .= "<span class='badge bg-secondary'>expired</span>";
                    }
                    
                    // if ($row->status != 'f') {
                    //     $menu .= "	<button class='btn btn-xs btn-default view' type='button' onClick=window.location='$par_form'><i class='fas fa-clipboard-list'></i> Form</button>";
                    // } else if($row->date_end < date('Y-m-d')) {
                    //     $menu .= "<span class='badge bg-secondary'>expired</span>";
                    // }else{
                    //     $menu .= "<span class='badge bg-success'>Finish</span>";
                    // }

                    $menu .= ' </td>';
                    return $menu;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $data['head_title'] = 'Evaluasi MT';
        return view('admin.evaluationmt.index', $data, compact('access_user'));
    }

    public function show($id)
    {
        $id = decrypt($id);
        $data['head_title'] = 'Evaluasi - Management Trainee';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/evaluation/' . encrypt($id));
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';

        $data['fl_readonly_mulai'] = '';
        $data['jadwal'] = EvaluationSchedule::where('id', $id)->with(['scheduleDetail'])->first();
        $data['indicators'] = EvaluationIndicatorDetail::where('used', 'mt')->orderBy('evaluation_category_id', 'asc')->get();
        $data['old'] = Evaluation::where('evaluation_schedule_id', $id)->with(['detail'])->first();
        // dd('test');
        return view('admin.evaluationmt.form', $data);
    }

    public function formstore(Request $request)
    {

        try {
            $dataArr = array();           

            $schedule = EvaluationSchedule::find($request->evaluation[0]['evaluation_schedule_id']);
            $schedule->status = 'f';
            $schedule->save();

            if (!empty($request)) {

                // for ($i = 1; $i < count(($request->evaluation_details)); $i++) {
                //     for ($j = 0; $j < count(($request->evaluation_details[$i])); $j++) {
                //         $dataArr[] = $request->evaluation_details[$i][$j];
                //     }
                // }

                for ($i = 0; $i < count(($request->evaluation)); $i++) {
                    for ($e = 1; $e < count(($request->evaluation_details)) + 1; $e++) {
                        for ($j = 0; $j < count(($request->evaluation_details[$e])); $j++) {
                            if ($i === $j) {
                                $dataArr[$i]['review_id'] = $request->evaluation[$i]['review_id'];
                                $dataArr[$i]['user_id'] = $request->evaluation[$i]['user_id'];
                                $dataArr[$i]['evaluation_schedule_id'] = $request->evaluation[$i]['evaluation_schedule_id'];
                                $dataArr[$i]['evaluation_details'][] = $request->evaluation_details[$e][$j];
                            }
                            // $dataArr[] = $request->evaluation_details[$e][$j];
                        }
                    }
                }

                // dd($dataArr);

                foreach ($dataArr as $idx => $valArr) {
                    $_arr = array();
                    $head = Evaluation::insertGetId([
                        'review_id' => $valArr['review_id'],
                        'evaluation_schedule_id' => $valArr['evaluation_schedule_id'],
                        'user_id' => $valArr['user_id'],
                        'used' => 'mt',
                        'created_at' => date('Y-m-d'),
                        'date' => date('Y-m-d')
                    ]);

                    foreach ($valArr['evaluation_details'] as $i => $valDetail) {
                        $_arr[$i]['evaluation_id'] = $head;
                        $_arr[$i]['offer'] = $valDetail['offer'];
                        $_arr[$i]['value'] = $valDetail['value'];
                        $_arr[$i]['user_id'] = $valArr['user_id'];
                        $_arr[$i]['evaluation_indicator_detail_id'] = $valDetail['evaluation_indicator_detail_id'];
                    }

                    EvaluationDetail::insert($_arr);
                }

              

                //     foreach ($dataArr as $index => $valDetail) {
                // $_arr[$index]['evaluation_id'] = $head;
                // $_arr[$index]['offer'] = $valDetail['offer'];
                // $_arr[$index]['value'] = $valDetail['value'];
                // $_arr[$index]['user_id'] = $valDetail['user_id'];
                // $_arr[$index]['evaluation_indicator_detail_id'] = $valDetail['evaluation_indicator_detail_id'];           
                //     }               
            }

            // EvaluationDetail::insert($_arr);
            return response()->json([
                'status' => 200,
                'message' => 'Data Create Successfully'
            ]);

        } catch (Exception $err) {
            return response()->json([
                'status' => $err,
                'message' => $err->getMessage()
            ]);
            // return redirect()->back()->with('error', 'Data Insert Failed : ' . $err->getMessage());
        }
    }
}
