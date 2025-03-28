<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\Evaluation;
use App\Models\EvaluationCategory;
use App\Models\EvaluationDetail;
use App\Models\EvaluationIndicatorDetail;
use App\Models\EvaluationSchedule;
use App\Models\EvaluationScheduleDetail;
use App\Models\ExternalUser;
use App\Models\MtCategories;
use App\Models\MtTestHeader;
use App\Models\User;
// use App\Models\EvaluationCategoryDetail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $date_from = isset($_REQUEST['date_from']) ? $_REQUEST['date_from'] : date('Y-m-01');
            $date_to = isset($_REQUEST['date_to']) ? $_REQUEST['date_to'] : date('Y-m-d');

            $evaluation = EvaluationSchedule::where('evaluation_schedules.date_start', '>=', $date_from)
            ->where('evaluation_schedules.date_start', '<=', $date_to)->orderBy('id')->get();
            $users = DB::connection('external_pgsql')->table('users')->get();
            // dd($evaluation);
            return DataTables::of($evaluation)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/evaluation') . '/' . $id . '/edit';
                    // $par_form = URL::to('/admin/evaluation/form') . '/' . $id;

                    $menu = '';
                    $menu .= "<td align='center'>";
                    // $menu .= "						<button class='btn btn-xs btn-default view' type='button' onClick=window.location='$par_form'><i class='fas fa-clipboard-list'></i> Form</button>";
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

        $data['head_title'] = 'Jadwal Evaluasi';
        return view('admin.evaluation.index', $data, compact('access_user'));
    }

    public function create()
    {

        $data['head_title'] = 'Jadwal Evaluasi - Form Add';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/evaluation/store');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';

        $data['fl_readonly_mulai'] = '';

        $param = date('y');
        $kode = Evaluation::get()->sortByDesc('code')->first();

        if (empty($kode->code)) {
            $kode = 'EVL' . $param . '001';
        } else {
            $kode = substr($kode->code, 6, 3);
            $kode = $kode + 1;
            $kode = "EVL" . $param . sprintf('%03s', $kode);
        }

        $data['kode'] = $kode;
        $data['categories'] = MtCategories::get();
        $data['users'] = User::where('status', 'Y')->where('is_admin', 'f')->get();

        return view('admin.evaluation.schedule', $data);
    }

    public function store(Request $request)
    {
        $schedule_details = [];
        try {
            $head = EvaluationSchedule::insertGetId([
                'code' => $request->code,
                'title' => $request->title,
                'date_start' => $request->date_start,
                'date_end' => $request->date_end,
                'description' => $request->description,
                'trainer_id' => $request->trainer_id,
                'mt_category_id' => $request->mt_category_id
            ]);

            if (!empty($request->evaluation_schedule_details)) {
                foreach ($request->evaluation_schedule_details as $idx => $val) {
                    $schedule_details[$idx]['evaluation_schedule_id'] = $head;
                    // $schedule_details[$idx]['trainer_id'] = $request->trainer_id;
                    // $schedule_details[$idx]['mt_category_id'] = $request->mt_category_id;
                    $schedule_details[$idx]['user_id'] = $val['user_id'];
                    $schedule_details[$idx]['created_at'] = date('Y-m-d H:i:s');
                    $schedule_details[$idx]['updated_at'] = date('Y-m-d H:i:s');
                }
            }

            // dd($schedule_details);

            EvaluationScheduleDetail::insert($schedule_details);
            return redirect()->route('evaluation.index')->with('success', 'Data save Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Insert Failed : ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);
        $data['data'] = EvaluationSchedule::where('id', $id)->with(['trainer', 'mtCategory', 'scheduleDetail'])->first();
        $data['head_title'] = 'Jadwal Evaluasi - Form Edit';
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/evaluation/' . encrypt($id));
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';

        $data['fl_readonly_mulai'] = '';
        $data['users'] = User::where('status', 'Y')->where('is_admin', 'f')->get();

        return view('admin.evaluation.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $schedule = EvaluationSchedule::find($id);
        $schedule_details = [];

        try {
            $schedule->update([
                'code' => $request->code,
                'date_start' => $request->date_start,
                'date_end' => $request->date_end,
                'description' => $request->description
            ]);

            if (!empty($request->evaluation_schedule_details)) {
                foreach ($request->evaluation_schedule_details as $idx => $val) {
                    $schedule_details[$idx]['evaluation_schedule_id'] = $id;
                    // $schedule_details[$idx]['trainer_id'] = $request->trainer_id;
                    // $schedule_details[$idx]['mt_category_id'] = $request->mt_category_id;
                    $schedule_details[$idx]['user_id'] = $val['user_id'];
                    $schedule_details[$idx]['created_at'] = date('Y-m-d H:i:s');
                    $schedule_details[$idx]['updated_at'] = date('Y-m-d H:i:s');
                }
            }


            if (!empty($schedule_details)) {
                EvaluationScheduleDetail::where('evaluation_schedule_id', $id)->delete();
                EvaluationScheduleDetail::insert($schedule_details);
            }

            return redirect()->route('evaluation.index')->with('success', 'Data save Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Insert Failed : ' . $e->getMessage());
        }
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
        // dd($data['jadwal']);
        return view('admin.evaluation.form', $data);
    }

    public function formstore(Request $request)
    {

        try {
            $dataArr = array();
            $_arr = array();

            $head = Evaluation::insertGetId([
                'review_id' => $request->review_id,
                'evaluation_schedule_id' => $request->evaluation_schedule_id,
                'used' => 'mt'
            ]);

            if (!empty($request->evaluation_details)) {
                for ($i = 1; $i < count(($request->evaluation_details)); $i++) {
                    for ($j = 0; $j < count(($request->evaluation_details[$i])); $j++) {
                        $dataArr[] = $request->evaluation_details[$i][$j];
                    }
                }

                foreach ($dataArr as $index => $valDetail) {
                    $_arr[$index]['evaluation_id'] = $head;
                    $_arr[$index]['offer'] = $valDetail['offer'];
                    $_arr[$index]['value'] = $valDetail['value'];
                    $_arr[$index]['user_id'] = $valDetail['user_id'];
                    $_arr[$index]['evaluation_indicator_detail_id'] = $valDetail['evaluation_indicator_detail_id'];
                }
            }
            // dd($_arr);
            EvaluationDetail::insert($_arr);
            return response()->json([
                'status' => 200,
                'message' => 'Data Create Successfully'
            ]);
            // return redirect()->route('evaluation.index')->with('success', 'Data Updated Successfully');
        } catch (Exception $err) {
            return response()->json([
                'status' => $err,
                'message' => $err->getMessage()
            ]);
            // return redirect()->back()->with('error', 'Data Insert Failed : ' . $err->getMessage());
        }
    }

    public function report()
    {
        if (request()->ajax()) {
            $date_from = isset($_REQUEST['date_from']) ? $_REQUEST['date_from'] : date('Y-m-01');
            $date_to = isset($_REQUEST['date_to']) ? $_REQUEST['date_to'] : date('Y-m-d');

            $evaluation = Evaluation::where('evaluations.date', '>=', $date_from)
            ->where('evaluations.date', '<=', $date_to)->with(['schedule'])->orderBy('date', 'Desc')->get();

            return DataTables::of($evaluation)
                ->addIndexColumn()
                ->addColumn('nik', function ($row) {
                    $nik = '';
                    if ($row->used == 'mt') {
                        $users = DB::connection('external_pgsql')->table('users')->get();
                        $user = $users->firstWhere('id', $row->user_id);
                        $nik = $user->employee_code;
                    } else {
                        $user = User::where('id', $row->user_id)->first();
                        $nik = $user->id_karyawan;
                    }

                    return $nik;
                })
                ->addColumn('name', function ($row) {
                    $name = '';
                    if ($row->used == 'mt') {
                        $users = DB::connection('external_pgsql')->table('users')->get();
                        $user = $users->firstWhere('id', $row->user_id);
                        $name = $user->name;
                    } else {
                        $user = User::where('id', $row->user_id)->first();
                        $name = $user->name;
                    }

                    return $name;
                })
                ->addColumn('category', function ($row) {
                    return $row->schedule->mtCategory->name;
                })
                ->addColumn('date', function ($row) {
                    return date('d-m-Y', strtotime($row->date));
                })
                ->addColumn('action', function ($row) {

                    $id = encrypt($row->id);

                    // $par_edit = URL::to('/admin/evaluation') . '/' . $id . '/edit';
                    $report = URL::to('/admin/showreport') . '/' . $id;

                    $menu = '';
                    $menu .= "<td align='center'>";
                    $menu .= "	<button class='btn btn-xs btn-info view' type='button' onClick=window.location='$report'><i class='fas fa-eye'></i> Report</button>";
                    $menu .= ' </td>';
                    return $menu;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        $data['head_title'] = 'Report';

        return view('admin.evaluation.report', $data);
    }


    public function showreport($id)
    {
        $id = decrypt($id);
        $data['head_title'] = 'Report Evaluasi';

        $data['evaluation'] = Evaluation::where('id', $id)->with(['detail', 'schedule'])->first();
        $data['categories'] = EvaluationCategory::get();
        if ($data['evaluation']->used == 'mt') {
            $users = DB::connection('external_pgsql')->table('users')->get();
            $user = $users->firstWhere('id', $data['evaluation']->user_id);
            $trainer = User::where('id', $data['evaluation']->review_id)->first();
            $data['code'] = $user->employee_code;
            $data['user'] = $user->name;
            $data['trainer'] = $trainer->name;
        } else {
            $user = User::where('id', $data['evaluation']->user_id)->first();
            $trainers = DB::connection('external_pgsql')->table('users')->get();
            $trainer = $trainers->firstWhere('id', $data['evaluation']->review_id);
            $data['code'] = $user->nik;
            $data['user'] = $user->name;
            $data['trainer'] = $trainer->name;
        }
        
        return view('admin.evaluation.showreport', $data);
    }

    public function destroy($id)
    {
        $id = decrypt($id);
        try {
            EvaluationSchedule::findOrFail($id)->delete();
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

    public function gettrainer(Request $request)
    {
        // if ($request()->ajax()) {
        $trainer = User::where('mentor', 't')->where('question_access', 'LIKE', '%'  . $request->id . '%')->get();
        $mt_headers = MtTestHeader::where('group_kode', $request->id)->select('no_ktp')->groupBy('no_ktp')->get();

        $users = DB::connection('external_pgsql')->table('users')->get();
        $dataUser = $mt_headers->map(function ($post) use ($users) {
            $user = $users->firstWhere('employee_code', $post->no_ktp);
            $post->user_name = $user ? $user->name : 'Unknown';
            $post->user_id = $user ? $user->id : 'Unknown';
            return $post;
        });

        return response()->json([
            'status' => 'success',
            'trainers' => $trainer,
            'users' => $dataUser
        ]);
        // }
    }
}
