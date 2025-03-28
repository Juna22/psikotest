<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\MtCategories;
use App\Models\MtTestDetail;
use App\Models\MtTestHeader;
use App\Models\User;
use App\Models\MtAnswer;
use App\Models\MtAnswerEsay;
use App\Models\MtAnswerComment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use PhpOffice\PhpSpreadsheet\Reader\Xml\Style\Alignment;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use PDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MonitoringMtController extends Controller
{
    public function index()
    {       
        $exp = !empty(Auth::user()->question_access) ? explode(',', Auth::user()->question_access) : array();
        $mtCategories = MtCategories::whereIn('id',$exp)->get();
        
        if (request()->ajax()) {
            $date_from = isset($_REQUEST['date_from']) ? $_REQUEST['date_from']  . ' 00:00:00' : date('Y-m-d 00:00:00', strtotime('-1 week'));
            $date_to = isset($_REQUEST['date_to']) ? $_REQUEST['date_to'] . ' 23:59:59'  : date('Y-m-d 23:59:59');
 
            if (isset($_REQUEST['category'])) {
            $datas = MtAnswer::whereBetween('date_start', [$date_from, $date_to])->where('mt_category_id', $_REQUEST['category'])->with(['MtHeader', 'MtCategory'])->orderBy('date_start', 'Desc')->get();        
            } else {
            $datas = MtAnswer::whereBetween('date_start', [$date_from, $date_to])->with(['MtHeader', 'MtCategory'])->orderBy('date_start', 'Desc')->get();        
            }  
            
            $users = DB::connection('external_pgsql')->table('users')->get();

            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('mt_user', function ($row) use ($users) {
                    $user = $users->firstWhere('employee_code', $row->MtHeader->no_ktp);                    
                    return $user->name;
                })
                ->addColumn('category', function ($row) {
                    return $row->MtCategory->name;
                })
                ->addColumn('status', function ($row) {
                    $status = '';

                    if ($row->status == 't') {
                        $status = '<span class="badge bg-success">LULUS</span>';
                    } else if($row->status == 'f') {
                        $status = '<span class="badge bg-danger">TIDAK LULUS</span>';
                    }else{
                        $status = '<span class="badge bg-secondary">Correct</span>';
                    }
                    
                    return $status;
                })
                ->addColumn('action', function ($row) {
                    $id = encrypt($row->id);

                    $par_soal = URL::to('/admin/monitoringmt/showanswer') . '/' . $id;
                    $par_view = URL::to('/admin/monitoringmt/showanswer') . '/' . $id;

                    $menu = '';
                    $menu .= "<td align='center'>";
                 
                    $menu .= "						<button class='btn btn-danger btn-sm view' type='button' onClick=window.location='$par_soal'><i class='fas fa-paper-plane'></i></button>";
                  
                 
                    $menu .= ' </td>';
                    return $menu;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('admin.monitoringmt.index', compact('mtCategories'));
    }


    public function showanswer($id)
    {
        $id = decrypt($id);
        $data['head_title'] = 'Penilaian Mentor';
        $data['answers'] = MtAnswer::with(['MtHeader', 'MtCategory','mtAnswerEsay', 'MtAnswerComment'])->find($id); 
        $users = DB::connection('external_pgsql')->table('users')->where('employee_code', $data['answers']['MtHeader']['no_ktp'])->first();       
  
        return view('admin.monitoringmt.showanswer', $data, compact('users'));
    }


    public function store(Request $request)
    {
        $answerEsay = array();        
        try {
            $answer = MtAnswer::find($request->id);
            $answer->esay_point = $request->esay_point;
            $answer->is_correct = Auth::user()->id;
            $answer->date_correct = date('Y-m-d H:i:s');
            $answer->status = $request->status;

            if (!empty($request->mt_answer_esays)) {
                foreach ($request->mt_answer_esays as $idx => $valAnswer) {
                    $answerEsay[$idx]['mt_question_esay_id'] = $valAnswer['mt_question_esay_id'];
                    $answerEsay[$idx]['max_score'] = $valAnswer['max_score'];
                    $answerEsay[$idx]['score'] = $valAnswer['score'];
                    $answerEsay[$idx]['mt_test_header_id'] = $valAnswer['mt_test_header_id'];
                    $answerEsay[$idx]['date_start'] = $valAnswer['date_start'];
                    $answerEsay[$idx]['date_finish'] = $valAnswer['date_finish'];
                    $answerEsay[$idx]['mt_answer_id'] = $valAnswer['mt_answer_id'];
                    $answerEsay[$idx]['answer'] = $valAnswer['answer'];
                   
                }
            }
                        
            $answer->save();

            if (!empty($request->comment)) {
                MtAnswerComment::create([
                    'mt_answer_id' => $request->id,
                    'is_comment' => Auth::user()->id,
                    'comment' => $request->comment,
                    'date_comment' => date('Y-m-d H:i:s'),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);                
            }

            if (!empty($answerEsay)) {
                MtAnswerEsay::where('mt_answer_id', $request->id)->delete();
                MtAnswerEsay::insert($answerEsay);
            }

            return redirect()->route('monitoringmt.index')->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
        }
    }
}