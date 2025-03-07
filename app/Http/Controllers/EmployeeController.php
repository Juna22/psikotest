<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\City;
use App\Models\Department;
use App\Models\Division;
use App\Models\Education;
use App\Models\Employee;
use App\Models\EmployeeEducation;
use App\Models\EmployeeEmergencyCall;
use App\Models\EmployeeExperience;
use App\Models\EmployeeFile;
use App\Models\EmployeeLanguage;
use App\Models\EmployeeRelation;
use App\Models\EmployeeType;
use App\Models\Language;
use App\Models\Nationality;
use App\Models\Plant;
use App\Models\Position;
use App\Models\Province;
use App\Models\Relationship;
use App\Models\Religion;
use App\Models\UserPlant;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{

    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri(), Auth::user()->access_group_id);
        // $employees = Employee::orderBy('code')->get();
        // dd($employees[0]);
        $userPlant = Plant::select('plant_code')->whereIn('id', Auth::user()->user_plant->map(function ($value) {
            return $value->plant_id;
        }))->get();


        if (request()->ajax()) {

            $employees = Employee::whereNotIn('employee_type_id',[5,6,8])->whereIn('plant_id', $userPlant->map(function ($value) {
                return $value->plant_code;
            }));

            $colOrder = request()->order[0]['column'];
            if ($colOrder > 0) {
                $employees->orderBy(request()->columns[$colOrder]['name'], request()->order[0]['dir']);
            }else{
                $employees->orderBy('code');
            }

            return DataTables::of($employees)
                ->addIndexColumn()
                ->addColumn('department_id', function ($row) {
                    return $row->department->department;
                })
                ->addColumn('division_id', function ($row) {
                    return $row->division->division;
                })
                ->addColumn('plant_id', function ($row) {
                    return $row->plant->plant;
                })
                ->addColumn('employee_type_id', function ($row) {
                    return $row->employee_type->employee_type;
                })
                ->addColumn('position_id', function ($row) {
                    return $row->position->position;
                })
                ->addColumn('action', function ($row) {

                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri(), Auth::user()->access_group_id);
                    $id = encrypt($row->id);

                    $par_show = URL::to('/employees') . '/' . $id;
                    $par_edit = URL::to('/employees') . '/' . $id . '/edit';
                    $par_edit_file = URL::to('/employees') . '/' . $id . '/edit_file';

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
                    if ($access_user->view == 't') {
                        $menu .= "						<button class='btn btn-default' type='button' onClick=window.open('$par_show','_blank')>View</button>";
                    }
                    if ($access_user->edit == 't') {
                        $menu .= "						<button class='btn btn-default' type='button' onClick=window.open('$par_edit','_blank')>Edit</button>";
                        $menu .= "						<button class='btn btn-default' type='button' formtarget=_blank onClick=window.open('$par_edit_file','_blank')>File</button>";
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
        return view('employees.index', compact('access_user'));
    }

    public function employees()
    {
        $key = request()->get('api_key');
        $id = request()->get('id');

        $response = array();
        $data = array();

        if (!empty($key)) {
            if ($key == 'arwanacitra') {
                if (!empty($id)) {
                    $employees = Employee::where('code', $id)->first();

                    $data = array(
                        'code' => $employees->code,
                        'nik' => $employees->nik,
                        'birth_date' => $employees->birth_date,
                        'identity_address' => $employees->identity_address,
                        'join_date' => $employees->join_date,
                        'title' => $employees->title,
                        'plant' => $employees->plant_id,
                        'department' => $employees->department->department,
                        'division' => $employees->division->division,
                        'position' => $employees->position->position,
                    );
                } else {
                    $employees = Employee::all();

                    foreach ($employees as $key => $employee) {
                        $data[$key] = array(
                            'code' => $employee->code,
                            'nik' => $employee->nik,
                            'birth_date' => $employee->birth_date,
                            'identity_address' => $employee->identity_address,
                            'join_date' => $employee->join_date,
                            'title' => $employee->title,
                            'plant' => $employee->plant_id,
                            'department' => $employee->department->department,
                            'division' => $employee->division->division,
                            'position' => $employee->position->position,
                        );
                    }
                }

                if ($employees) {
                    $response = array(
                        'success' => true,
                        'message' => 'Get successfull',
                        'data' => $data
                    );
                } else {
                    $response = array(
                        'success' => true,
                        'message' => 'No employees found',
                    );
                }

                return json_encode($response);
            } else {
                $response = array(
                    'success' => false,
                    'message' => 'Get failed, not authorized'
                );
            }
        } else {
            $response = array(
                'success' => false,
                'message' => 'Get failed, not authorized'
            );
        }


        return json_encode($response);
    }

    public function create()
    {
        try {
            // $plants = Plant::orderBy('plant_code')->get();
            // $departments = Department::orderBy('department')->get();
            // $divisions = Division::orderBy('division')->get();
            // $positions = Position::orderBy('position')->get();
            // $employee_types = EmployeeType::orderBy('employee_type')->get();
            $nationalities = Nationality::orderBy('nationality')->get();
            $provinces = Province::orderBy('province')->get();
            $cities = City::orderBy('city')->get();
            $educations = Education::orderBy('education')->get();
            $religions = Religion::orderBy('religion')->get();
            $languages = Language::all();
            $relationships = Relationship::all();

            return view('employees.create', compact(
                // 'plants',
                // 'departments',
                // 'divisions',
                // 'positions',
                // 'employee_types',
                'nationalities',
                'provinces',
                'cities',
                'educations',
                'religions',
                'languages',
                'relationships'
            ));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to open create page : ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $education_data = array();
        $lang_data = array();
        $experience_data = array();
        $relationship_data = array();
        $emergency_data = array();

        $file_name = '';

        try {
            $validateData = $request->validate([
                'code' => 'required|unique:employees',
                'nik' => 'required|unique:employees',
                'full_name' => 'required',
                // 'email' => 'required|email|unique:employees',
                'title' => 'required',
                'birth_date' => 'required',
                'place_birth' => 'required',
                'gender' => 'required',
                'plant_id' => 'required',
                'department_id' => 'required',
                'nationality_id' => 'required',
                'division_id' => 'required',
                'position_id' => 'required',
                'employee_type_id' => 'required',
                'religion_id' => 'required',
                'province_id' => 'required',
                'city_id' => 'required',
            ]);

            $validateData['temporary_address'] = $request->temporary_address;
            $validateData['identity_address'] = $request->identity_address;
            $validateData['phone'] = $request->phone;
            $validateData['height'] = $request->height;
            $validateData['weight'] = $request->weight;
            $validateData['join_date'] = UserHelper::date_ft($request->join_date);
            $validateData['birth_date'] = UserHelper::date_ft($request->birth_date);
            $validateData['education_desc'] = $request->education_desc;
            $validateData['resign_jobs'] = $request->resign_jobs;
            $validateData['salary'] = $request->salary;
            $validateData['job_id'] = $request->job_id;
            $validateData['location_id'] = $request->location_id;
            $validateData['merital_status'] = $request->merital_status;
            $validateData['organization_hobbies'] = $request->organization_hobbies;
            $validateData['illness'] = $request->illness;
            $validateData['created_by'] = Auth::user()->username;
            // dd($request);

            if ($request->education0 != "" && $request->education0 != "0") {
                for ($i = 0; $i <= $request->edu_count; $i++) {
                    if ($request['education' . $i] != "") {
                        $education_data[] = array(
                            'employee_code' => $request->code,
                            'education_id' => $request['education' . $i],
                            'graduate' => $request['graduates' . $i],
                            'location' => $request['lokasi_belajar' . $i],
                            'major' => $request['jurusan_belajar' . $i],
                            'start_date' => UserHelper::date_ft($request['edumf' . $i]),
                            'end_date' => UserHelper::date_ft($request['edumt' . $i]),
                        );
                    }
                }
            }

            if ($request->lang0 != "" && $request->lang0 != "0" ) {
                for ($i = 0; $i <= $request->language_count; $i++) {
                    if ($request['lang' . $i]  != "") {
                        $lang_data[] = array(
                            'employee_code' => $request->code,
                            'language_id' => $request['lang' . $i],
                            'reading' => $request['reading' . $i],
                            'writing' => $request['writing' . $i],
                            'speaking' => $request['speaking' . $i],
                        );
                    }
                }
            }

            if ($request->job_title0 != "" && $request->job_title0 != "0") {
                for ($i = 0; $i <= $request->empprec_count; $i++) {
                    if ($request['job_title' . $i] != "") {
                        $experience_data[] = array(
                            'employee_code' => $request->code,
                            'start_date' => UserHelper::date_ft($request['empprecf' . $i]),
                            'end_date' => UserHelper::date_ft($request['empprect' . $i]),
                            'job_title' => $request['job_title' . $i],
                            'company' => $request['nmperusahaan' . $i],
                            'boss' => $request['nmposisi' . $i],
                            'salary' => $request['historygaji' . $i]
                        );
                    }
                }
            }

            if ($request->relationship0 != "" && $request->relationship0 != "0") {
                for ($i = 0; $i <= $request->family_call; $i++) {
                    if ($request['relationship' . $i] != "") {
                        $relationship_data[] = array(
                            'employee_code' => $request->code,
                            'relationship_id' => $request['relationship' . $i],
                            'name' => $request['nmkeluarga' . $i],
                            'gender' => $request['jeniskel' . $i],
                            'birth_date' => UserHelper::date_ft($request['tglkel' . $i]),
                            'address' => $request['alamatkel' . $i]
                        );
                    }
                }
            }

            if ($request->nmkelemergency0 != "" && $request->nmkelemergency0 != "0") {
                for ($i = 0; $i <= $request->empprec_family; $i++) {
                    if ($request['nmkelemergency' . $i] != "") {
                        $emergency_data[] = array(
                            'employee_code' => $request->code,
                            'relationship_id' => $request['emer_call' . $i],
                            'name' => $request['nmkelemergency' . $i],
                            'address' => $request['alamat_emer' . $i],
                            'phone' => $request['tlp_emg' . $i]
                        );
                    }
                }
            }

            if ($request->file('photo')) {
                $image = $request->photo;
                $file_name = $request->code  . '.' . $image->getClientOriginalExtension(); //generating unique file name;
                $validateData['photo'] = $file_name;
                $destinationPath = public_path('/photos');
                $image->move($destinationPath, $file_name);
            }

            if(!empty(Employee::where('code', $request->code)->first())){
                return redirect()->back()->with('error', 'Data Inserted Failed : User already exist');
            }else{
                try{
                    Employee::create($validateData);  
                } catch (Exception $e){
                    return redirect()->back()->with('error', 'Data Employee Inserted Failed : ' . $e->getMessage());
                }
            }
                // Employee::create($validateData);


            if (!empty($education_data)) {
                try{
                    EmployeeEducation::insert($education_data);   
                } catch (Exception $e){
                    return redirect()->back()->with('error', 'Data Employee Education Inserted Failed : ' . $e->getMessage());
                }
            }
            if (!empty($lang_data)) {
                try{
                    EmployeeLanguage::insert($lang_data);
                } catch (Exception $e){
                    return redirect()->back()->with('error', 'Data Employee Language Inserted Failed : ' . $e->getMessage());
                }
            }
            if (!empty($experience_data)) {
                try{
                    EmployeeExperience::insert($experience_data);
                } catch (Exception $e){
                    return redirect()->back()->with('error', 'Data Employee Experience Inserted Failed : ' . $e->getMessage());
                }
                
            }
            if (!empty($relationship_data)) {
                try{
                    EmployeeRelation::insert($relationship_data);
                } catch (Exception $e){
                    return redirect()->back()->with('error', 'Data Employee Relation Inserted Failed : ' . $e->getMessage());
                }
            }
            if (!empty($emergency_data)) {
                try{
                    EmployeeEmergencyCall::insert($emergency_data);
                } catch (Exception $e){
                    return redirect()->back()->with('error', 'Data Employee Emergency Call Inserted Failed : ' . $e->getMessage());
                }
                
            }

            return redirect()->route('employees.index')->with('success', 'Data Inserted Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Inserted Failed : ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $id = decrypt($id);

        try {
            $employee = Employee::with([
                'employee_educations', 'employee_emergency_calls',
                'employee_experiences',
                'employee_languages',
                'employee_relations'
            ])->findOrFail($id);

            $plants = Plant::orderBy('plant_code')->get();
            // $departments = Department::orderBy('department')->where('plant_code', $employee->plant_id)->get();
            // $divisions = Division::orderBy('division')->where('department_id', $employee->department_id)->get();
            // $positions = Position::orderBy('position')->get();
            // $employee_types = EmployeeType::orderBy('employee_type')->get();
            $nationalities = Nationality::orderBy('nationality')->get();
            $provinces = Province::orderBy('province')->get();
            $cities = City::orderBy('city')->get();
            $educations = Education::orderBy('education')->get();
            $religions = Religion::orderBy('religion')->get();
            $languages = Language::all();
            $relationships = Relationship::all();

            return view('employees.edit', compact(
                'employee',
                // 'plants',
                // 'departments',
                // 'divisions',
                // 'positions',
                // 'employee_types',
                'nationalities',
                'provinces',
                'cities',
                'educations',
                'religions',
                'languages',
                'relationships'
            ));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to open edit page : ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);


        $education_data = array();
        $lang_data = array();
        $experience_data = array();
        $relationship_data = array();
        $emergency_data = array();

        $file_name = '';
        $rules = [];



        try {
            $employee = Employee::find($id);

            if ($request->nik != $employee->nik) {
                $rules['nik'] = 'required|unique:employees';
            }

            if ($request->code != $employee->code) {
                $rules['code'] = 'required|unique:employees';
            }

            // if ($request->email != $employee->email) {
            //     $rules['email'] = 'required|unique:employees';
            // }

            $rules['full_name'] = 'required';
            $rules['title'] = 'required';
            $rules['birth_date'] = 'required';
            $rules['place_birth'] = 'required';
            $rules['gender'] = 'required';
            $rules['plant_id'] = 'required';
            $rules['department_id'] = 'required';
            $rules['nationality_id'] = 'required';
            $rules['division_id'] = 'required';
            $rules['position_id'] = 'required';
            $rules['employee_type_id'] = 'required';
            $rules['religion_id'] = 'required';
            $rules['province_id'] = 'required';
            $rules['city_id'] = 'required';

            $validateData = $request->validate($rules);


            $validateData['temporary_address'] = $request->temporary_address;
            $validateData['identity_address'] = $request->identity_address;
            $validateData['phone'] = $request->phone;
            $validateData['height'] = $request->height;
            $validateData['weight'] = $request->weight;
            $validateData['join_date'] = UserHelper::date_ft($request->join_date);
            $validateData['birth_date'] = UserHelper::date_ft($request->birth_date);
            $validateData['education_desc'] = $request->education_desc;
            $validateData['resign_jobs'] = $request->resign_jobs;
            $validateData['salary'] = $request->salary;
            $validateData['job_id'] = $request->job_id;
            $validateData['location_id'] = $request->location_id;
            $validateData['merital_status'] = $request->merital_status;
            $validateData['organization_hobbies'] = $request->organization_hobbies;
            $validateData['illness'] = $request->illness;
            $validateData['created_by'] = Auth::user()->username;


            if ($request->education0 != 0) {
                for ($i = 0; $i <= $request->edu_count; $i++) {
                    if ($request['education' . $i] != 0 ) {
                        $education_data[] = array(
                            'employee_code' => $request->code,
                            'education_id' => $request['education' . $i],
                            'graduate' => $request['graduates' . $i],
                            'location' => $request['lokasi_belajar' . $i],
                            'major' => $request['jurusan_belajar' . $i],
                            'start_date' => UserHelper::date_ft($request['edumf' . $i]),
                            'end_date' => UserHelper::date_ft($request['edumt' . $i]),
                        );
                    }
                }
            }

            if ($request->lang0 != "") {
                for ($i = 0; $i <= $request->language_count; $i++) {
                    if ($request['lang' . $i]  != "") {
                        $lang_data[] = array(
                            'employee_code' => $request->code,
                            'language_id' => $request['lang' . $i],
                            'reading' => $request['reading' . $i],
                            'writing' => $request['writing' . $i],
                            'speaking' => $request['speaking' . $i],
                        );
                    }
                }
            }

            if ($request->job_title0 != "") {
                for ($i = 0; $i <= $request->empprec_count; $i++) {
                    if ($request['job_title' . $i] != "") {
                        $experience_data[] = array(
                            'employee_code' => $request->code,
                            'start_date' => UserHelper::date_ft($request['empprecf' . $i]),
                            'end_date' => UserHelper::date_ft($request['empprect' . $i]),
                            'job_title' => $request['job_title' . $i],
                            'company' => $request['nmperusahaan' . $i],
                            'boss' => $request['nmposisi' . $i],
                            'salary' => $request['historygaji' . $i]
                        );
                    }
                }
            }

            if ($request->relationship0 != "0") {
                for ($i = 0; $i <= $request->family_call; $i++) {
                    if ($request['relationship' . $i] != "") {
                        $relationship_data[] = array(
                            'employee_code' => $request->code,
                            'relationship_id' => $request['relationship' . $i],
                            'name' => $request['nmkeluarga' . $i],
                            'gender' => $request['jeniskel' . $i],
                            'birth_date' => UserHelper::date_ft($request['tglkel' . $i]),
                            'address' => $request['alamatkel' . $i]
                        );
                    }
                }
            }

            if ($request->nmkelemergency0 != "") {
                for ($i = 0; $i <= $request->empprec_family; $i++) {
                    if ($request['nmkelemergency' . $i] != "") {
                        $emergency_data[] = array(
                            'employee_code' => $request->code,
                            'relationship_id' => $request['emer_call' . $i],
                            'name' => $request['nmkelemergency' . $i],
                            'address' => $request['alamat_emer' . $i],
                            'phone' => $request['tlp_emg' . $i]
                        );
                    }
                }
            }

            if ($request->file('photo')) {
                $image = $request->photo;
                $file_name = $request->code  . '.' . $image->getClientOriginalExtension(); //generating unique file name;
                $validateData['photo'] = $file_name;
                $destinationPath = public_path('/photos');
                if (File::exists(public_path("/photos/$employee->photo"))) {
                    File::delete(public_path("/photos/$employee->photo"));
                }
                $image->move($destinationPath, $file_name);
            }

            $employee->update($validateData);

            if (!empty($education_data)) {
                EmployeeEducation::where('employee_code', $employee->code)->delete();
                EmployeeEducation::insert($education_data);
            }
            if (!empty($lang_data)) {
                EmployeeLanguage::where('employee_code', $employee->code)->delete();
                EmployeeLanguage::insert($lang_data);
            }
            if (!empty($experience_data)) {
                EmployeeExperience::where('employee_code', $employee->code)->delete();
                EmployeeExperience::insert($experience_data);
            }
            if (!empty($relationship_data)) {
                EmployeeRelation::where('employee_code', $employee->code)->delete();
                EmployeeRelation::insert($relationship_data);
            }
            if (!empty($emergency_data)) {
                EmployeeEmergencyCall::where('employee_code', $employee->code)->delete();
                EmployeeEmergencyCall::insert($emergency_data);
            }

            return redirect()->route('employees.index')->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
        }
    }

    public function edit_file($id)
    {
        $id = decrypt($id);

        try {
            $employee = Employee::with([
                'employee_files',
            ])->findOrFail($id);

            return view('employees.edit_file', compact(
                'employee',
            ));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to open edit page : ' . $e->getMessage());
        }
    }

    public function update_file(Request $request, $id)
    {
        $id = decrypt($id);
        $file_data = array();

        try {
            $employee = Employee::with('employee_files')->find($id);
            $destinationPath = public_path('/employee_file');

            // //Validate each data
            // for ($i = 0; $i <= $request->count_file; $i++) {
            //     if ($request->file('file_name' . $i)) {
            //         $request->validate([
            //             'file_name' . $i => 'size:2000'
            //         ]);
            //     }
            // }

            // Assign file
            for ($i = 0; $i <= $request->count_file; $i++) {
                $file_name = '';

                if (!empty($request['file_name' . $i]) || !empty($request['desc' . $i])) {
                    if ($request->file('file_name' . $i)) {
                        $image = $request['file_name' . $i];
                        $file_name = $employee->code . $image->getClientOriginalName(); //generating unique file name;

                        $image->move($destinationPath, $file_name);

                        $file_data[] = array(
                            'employee_code' => $employee->code,
                            'file_name' => $file_name,
                            'desc' => $request['desc' . $i],
                        );
                    } else {
                        $image = $request['file_name' . $i];
                        $file_name = $image; //generating unique file name;

                        // $image->move($destinationPath, $file_name);

                        $file_data[] = array(
                            'employee_code' => $employee->code,
                            'file_name' => $file_name,
                            'desc' => $request['desc' . $i],
                        );
                    }
                }
            }

            // dd($file_data);
            if (!empty($file_data)) {
                EmployeeFile::where('employee_code', $employee->code)->delete();
                EmployeeFile::insert($file_data);
            }

            return redirect()->back()->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
        }
    }

    public function destroy_file($id)
    {
        $id = decrypt($id);
        try {

            $file = EmployeeFile::find($id);

            if (File::exists(public_path("/employee_file/$file->file_name"))) {
                File::delete(public_path("/employee_file/$file->file_name"));
            }

            $file->delete();

            return response()->json([
                'message' => 'File Deleted Successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'File Deleted Failed :' . $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        $id = decrypt($id);
        try {
            $employee = Employee::findOrFail($id);
            EmployeeEducation::where('employee_code', $employee->code)->delete();
            EmployeeLanguage::where('employee_code', $employee->code)->delete();
            EmployeeExperience::where('employee_code', $employee->code)->delete();
            EmployeeRelation::where('employee_code', $employee->code)->delete();
            EmployeeEmergencyCall::where('employee_code', $employee->code)->delete();

            if (File::exists(public_path("/photos/$employee->photo"))) {
                File::delete(public_path("/photos/$employee->photo"));
            }

            $employee->delete();

            return response()->json([
                'message' => 'Data Deleted Successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Data Deleted Failed :' . $e->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        $id = decrypt($id);
        $employee = Employee::with([
            'employee_educations', 'employee_emergency_calls',
            'employee_experiences',
            'employee_languages',
            'employee_relations'
        ])->findOrFail($id);

        return view('employees.show', compact('employee'));
    }

    public function print($id)
    {
        $id = decrypt($id);
        $employee = Employee::with([
            'employee_educations', 'employee_emergency_calls',
            'employee_experiences',
            'employee_languages',
            'employee_relations'
        ])->findOrFail($id);

        return view('employees.print', compact('employee'));
    }

    public function pdf($id)
    {
        $id = decrypt($id);
        $employee = Employee::with([
            'employee_educations', 'employee_emergency_calls',
            'employee_experiences',
            'employee_languages',
            'employee_relations'
        ])->findOrFail($id);

        Pdf::loadView('employees/pdf', ['employee' => $employee])->stream($employee->code . 'pdf');
    }

    // public function fetchDepartment(Request $request)
    // {
    //     if (is_array($request->plant_code)) {
    //         $arrIn[] = [];

    //         foreach ($request->plant_code as $key => $value) {
    //             $plant = Plant::where('id', $value)->first();

    //             $arrIn[$key] =  $plant->plant_code;
    //         }

    //         $departments = Department::orderBy('department')->whereIn('plant_code', $arrIn)->get();
    //     } else {
    //         $departments = Department::orderBy('department')->where('plant_code', $request->plant_code)->get();
    //     }

    //     return response()->json($departments);
    // }

    // public function fetchDivision(Request $request)
    // {
    //     if (is_array($request->department_id)) {
    //         $arrIn[] = [];

    //         foreach ($request->department_id as $key => $value) {
    //             $arrIn[$key] =  $value;
    //         }

    //         $divisions = Division::with(['department'])->orderBy('division')->whereIn('department_id', $arrIn)->get();
    //     } else {
    //         $divisions = Division::with(['department'])->orderBy('division')->where('department_id', $request->department_id)->get();
    //     }


    //     return response()->json($divisions);
    // }
}
