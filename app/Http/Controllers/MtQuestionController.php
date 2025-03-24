<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\MtCategories;
use App\Models\MtQuestion;
use App\Models\MtQuestionEsay;
use App\Models\MtQuestionDetail;
use Exception;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class MtQuestionController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        if (request()->ajax()) {
            $mtQuestions = MtCategories::orderBy('id')->get();

            return DataTables::of($mtQuestions)
                ->addIndexColumn()
                ->addColumn('duration', function ($row) {
                    return !empty($row->duration) ? $row->duration . ' mnt' : 0 . ' mnt';
                })
                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/mtsoal') . '/' . $id . '/edit';
                    $par_soal = URL::to('/admin/mtsoal/soal') . '/' . $id;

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

                    $menu .= "						<button class='btn btn-default view' type='button' onClick=window.location='$par_soal'>Soal</button>";
                    if ($access_user->edit == 't') {
                        $menu .= "						<button class='btn btn-default edit' type='button'  onClick=window.location='$par_edit'>Edit</button>";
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

        $data['head_title'] = 'Bank Soal MT';
        return view('admin.mtsoal.index', $data, compact('access_user'));
    }

    public function create(){
        $data['head_title'] = 'Bank Soal MT - Form Add';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/mtsoal');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';
        return view('admin.mtsoal.form_add', $data);
    }

    public function store(Request $request)
    {
        dd($request);
       $validated =  $request->validate(
            [
                'name' => 'required',
                'duration' => 'required'
            ]
        );
        $validated['ordering'] = $request->ordering;
        $validated['instruction'] = $request->instruction;
    //    dd($request);
        try {
            MtCategories::create($validated);
            // dd($validated);
            return redirect(url('admin/mtsoal'))->with('success', 'Data Inserted Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Inserted Failed : ' . $e->getMessage());
            // dd($e);
        }
    }


    public function edit($id)
    {
        $id = decrypt($id);
        $data['data'] = MtCategories::find($id);
        $data['head_title'] = 'Soal Test - Form Edit';
        $data['action'] = url('admin/mtsoal/' . encrypt($id));
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';
        return view('admin.mtsoal.form_add', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $olds = MtCategories::find($id);
        $validated =  $request->validate(
            [
                'name' => 'required',
                'duration' => 'required'
            ]
        );
        $validated['ordering'] = $request->ordering;
        $validated['instruction'] = $request->instruction;
// dd($validated);
        try {
            $olds->update($validated);
            return redirect(url('admin/mtsoal'))->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
        }
    }


    public function destroy($id)
    {
        $id = decrypt($id);
        try {

            // User_access::where('username', $df->username)->delete();
            // User_access_plant::where('username', $df->username)->delete();
            MtCategories::findOrFail($id)->delete();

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

    public function soal($id) {
        $id = decrypt($id);
        $data['head_title'] = 'Bank Soal MT - Soal Test';
        $data['category'] = MtCategories::find($id);
        $data['questions'] = MtQuestion::where('mt_category_id', $id)->get();
        $data['question_esays'] = MtQuestionEsay::where('mt_category_id', $id)->get();
        // dd($data);
        return view('admin.mtsoal.soal', $data);
    }

    public function soalmtsave(Request $request){        
        if (!empty($request->id)) {
            $questionData = MtQuestion::find($request->id);
            $validatedData = $request->validate(['question' => 'required',
                'score' => 'required',
                'mt_category_id' => 'required',
            ]);

            $data = $questionData->update($validatedData);

            $question_detail = array();
            foreach ($request->mt_question_details as $index => $rowDetail) {
                $question_detail[$index]['mt_question_id'] = $request->id;
                $question_detail[$index]['answer'] = $rowDetail['answer'];
                $question_detail[$index]['status'] = (($request->status === strval($index)) ? 't' : 'f');
            }

            if (!empty($question_detail)) {
                MtQuestionDetail::where('mt_question_id', $request->id)->delete();
                MtQuestionDetail::insert($question_detail);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Data Inserted successfully',
                'data' => $data
            ]);

        } else {

            $validatedData = $request->validate([
                'question' => 'required',
                'score' => 'required',
                'mt_category_id' => 'required',
            ]);

            $data = MtQuestion::create($validatedData);
            $data_id = $data->id;

            $question_detail = array();
            foreach ($request->mt_question_details as $index => $rowDetail) {
                $question_detail[$index]['mt_question_id'] = $data_id;
                $question_detail[$index]['answer'] = $rowDetail['answer'];
                $question_detail[$index]['status'] = (($request->status === strval($index)) ? 't' : 'f' );

            }

            MtQuestionDetail::insert($question_detail);
           
            return response()->json([
                'status' => 200,
                'message' => 'Data Inserted successfully',
                'data' => $data
            ]);
        }
    }

    public function savebobot(Request $request)
    {
        if (!empty($request->id)) {
            $category = MtCategories::find($request->id);
            $category->bobot_pilihan = $request->bobot_pilihan;
            $category->bobot_esay = $request->bobot_esay;
            
            $category->save();

            return response()->json([
                'status' => 200,
                'message' => 'Data Inserted successfully'
            ]);
        }else{
            return response()->json([
                'status' => 500,
                'message' => 'Data bobot harus diisi'
            ]);
        }
    }

    public function deletemtsoal(Request $request)
    {
        $id = $request->id;
        try {

            MtQuestion::findOrFail($id)->delete();
            MtQuestionDetail::where('mt_question_id', $id)->delete();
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

     public function detailmtsoal(Request $request)
    {

       $id = $request->id;
       $data = MtQuestion::where('id',$id)->with(['mtDetails'])->first();

        return response()->json([
            'status' => 200,
            'message' => 'Get data successfully',
            'data' => $data
        ]);
    }


    public function soalmtsaveesay(Request $request)
    {
        // dd($request);
        if (!empty($request->id)) {
            $experience = MtQuestionEsay::find($request->id);
            $validatedData = $request->validate([
                'question' => 'required',
                'max_score' => 'required',
                'mt_category_id' => 'required',
            ]);

            $data = $experience->update($validatedData);
            return response()->json([
                'status' => 200,
                'message' => 'Data Inserted successfully',
                'data' => $data
            ]);
        } else {


        $validatedData = $request->validate([
            'question' => 'required',
            'max_score' => 'required',
            'mt_category_id' => 'required',
        ]);

        $data = MtQuestionEsay::create($validatedData);
      
        return response()->json([
            'status' => 200,
            'message' => 'Data Inserted successfully',
            'data' => $data
        ]);
        }
    }

    public function deletedetailsoal(Request $request)
    {
        $id = $request->id;
        try {

            MtQuestionEsay::findOrFail($id)->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data Deleted Successfully',
                'data' => $id
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Deleted Failed :' . $e->getMessage()
            ]);
        }
    }
    
}
