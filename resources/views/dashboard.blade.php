@extends('layouts.app')
@include('layouts.action-ajax')
@section('content')

@if((Auth::check()) && (Auth::user()->application_form == 't') && ((empty($employee)) || (count($employee_educations) == 0) || (count($employee_languages) == 0) || (count($employee_relations) == 0) || (count($employee_emergency_calls) == 0) || (count($employee_questions) == 0)))
<div class="jumbotron mr-4 ml-4 bg-danger">
    <h1 class="display-4  ml-4 mr-4">Hello, {{ Auth::user()->name }}</h1>
    <p class="lead  ml-4 mr-4"><i class="fas fa-user"></i> &nbsp; {{ !empty(Auth::user()->username) ? Auth::user()->username : '-'  }}</p>
    <p class="lead ml-4 mr-4"><i class="fas fa-envelope"></i> &nbsp; {{ !empty(Auth::user()->email) ? Auth::user()->email: '-' }}</p>

    <div style="position: absolute; right: 35px;top:40px;flex: none;">
        <img src="{{ asset('foto/pallete.svg') }}" width="435px" style="display: block;object-fit: contain;" alt="">
    </div>
</div>
<div class="pr-4 pl-4 ml-5 mr-5">
    <!-- <form class="form-horizontal form-label-left create" method="POST" name="frmcreate" action="{{ route('store') }}" enctype="multipart/form-data" id="create"> -->
    @csrf
    <h3>Data Pribadi / <i>Personal Information</i></h3>
    @if(empty($employee))
    <p>Tambahkan data pribadi ke profil untuk memperkenalkan diri Anda.</p>
    <button class="btn btn-outline-danger add_personal" type="button" data-toggle="modal" data-target="#modal_aside_left">Tambahkan Data Pribadi</button>
    <br>
    <br>
    @endif

    @if(!empty($employee))
    <div id="personal-data">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <p class="card-title"><strong>DATA PRIBADI /</strong> <i>PERSONAL INFORMATION</i></p>
                <div class="card-tools">
                    <div class="btn-group">
                        <button class="btn btn-warning btn-sm editPerson" type="button" data-toggle="modal" data-target="#modal_aside_left" value="{{$employee->id}}"><i class="fas fa-pencil-alt"></i>&nbsp; Edit</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Nama Lengkap</strong></u>
                                    <br>
                                    <i>Full Name</i>
                                </td>
                                <td>
                                    <span id="full_name">{{$employee->full_name}}</span>
                                    <input type="hidden" class="_full_name" name="full_name">
                                </td>

                                <td class="table-secondary">
                                    <u><strong>Golongan Darah</strong></u>
                                    <br>
                                    <i>Blood Type</i>
                                </td>
                                <td>
                                    <span id="blood_type">{{$employee->blood_type}}</span>
                                    <input type="hidden" class="_blood_type" name="blood_type">
                                </td>
                            </tr>
                            <tr>
                                <td class="table-secondary">
                                    <u><strong>No. KTP</strong></u>
                                    <br>
                                    <i>Identity Number</i>
                                </td>
                                <td>
                                    <span id="nik">{{$employee->nik}}</span>
                                    <input type="hidden" class="_nik" name="nik">
                                </td>

                                <td class="table-secondary">
                                    <u><strong>No. NPWP</strong></u>
                                    <br>
                                    <i>Tax Number</i>
                                </td>
                                <td>
                                    <span id="npwp">{{$employee->npwp}}</span>
                                    <input type="hidden" class="_npwp" name="npwp">
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Jenis Kelamin</strong></u>
                                    <br>
                                    <i>Gender</i>
                                </td>
                                <td>
                                    <span id="gender">{{UserHelper::get_gender_employee($employee->gender)}}</span>
                                    <input type="hidden" class="_gender" name="gender">
                                </td>

                                <td class="table-secondary">
                                    <u><strong>No. Telepon</strong></u>
                                    <br>
                                    <i>Mobile Phone</i>
                                </td>
                                <td>
                                    <span id="phone">{{$employee->phone}}</span>
                                    <input type="hidden" class="_phone" name="phone">
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Tempat Lahir</strong></u>
                                    <br>
                                    <i>Place of Birth</i>
                                </td>
                                <td>
                                    <span id="place_birth">{{$employee->place_birth}}</span>
                                    <input type="hidden" class="_place_birth" name="place_birth">
                                </td>

                                <td class="table-secondary">
                                    <u><strong>Status Pernikahan</strong></u>
                                    <br>
                                    <i>Merital Status</i>
                                </td>
                                <td>
                                    <span id="merital_status">{{$employee->merital_status}}</span>
                                    <input type="hidden" class="_merital_status" name="merital_status">
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Tanggal Lahir</strong></u>
                                    <br>
                                    <i>Date of Birth</i>
                                </td>
                                <td>
                                    <span id="birth_date">{{$employee->birth_date}}</span>
                                    <input type="hidden" class="_birth_date" name="birth_date">
                                </td>

                                <td class="table-secondary">
                                    <u><strong>Agama</strong></u>
                                    <br>
                                    <i>Religion</i>
                                </td>
                                <td>
                                    <span id="religion">{{$employee->religion->religion}}</span>
                                    <input type="hidden" class="_religion" name="religion_id">
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Tinggi Badan</strong></u>
                                    <br>
                                    <i>Height</i>
                                </td>
                                <td>
                                    <span id="height">{{$employee->height}} </span>cm
                                    <input type="hidden" class="_height" name="height">
                                </td>

                                <td class="table-secondary">
                                    <u><strong>Kewarganegaraan</strong></u>
                                    <br>
                                    <i>Nationality</i>
                                </td>
                                <td>
                                    <span id="nationality">{{$employee->nationality->nationality}}</span>
                                    <input type="hidden" class="_nationality_id" name="nationality_id">
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Surat Elektronik</strong></u>
                                    <br>
                                    <i>Email</i>
                                </td>
                                <td>
                                    <span id="email">{{$employee->email}}</span>
                                    <input type="hidden" class="_email" name="email">
                                </td>

                                <td class="table-secondary">
                                    <u><strong>Berat Badan</strong></u>
                                    <br>
                                    <i>Weight</i>
                                </td>
                                <td>
                                    <span id="weight">{{$employee->weight}} </span> kg
                                    <input type="hidden" class="_weight" name="weight">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p><strong>DOMISILI /</strong> <i>DOMICILIE</i></p>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <td class="table-secondary">
                                <u><strong>Alamat sesuai KTP</strong></u>
                                <br>
                                <i>Identity Address</i>
                            </td>
                            <td colspan="5">
                                <span id="identity_address">{{$employee->identity_address}}</span>
                                <input type="hidden" class="_identity_address" name="identity_address">
                            </td>
                        </tr>

                        <tr>
                            <td class="table-secondary">
                                <u><strong>Kota</strong></u>
                                <br>
                                <i>City</i>
                            </td>
                            <td>
                                <span id="identity_city">{{$employee->city->city}} </span>
                                <input type="hidden" class="_city_id" name="city_id">
                            </td>
                            <td class="table-secondary">
                                <u><strong>Provinsi</strong></u>
                                <br>
                                <i>Province</i>
                            </td>
                            <td>
                                <span id="identity_province">{{$employee->province->province}}</span>
                                <input type="hidden" class="_province_id" name="province_id">
                            </td>
                            <td class="table-secondary">
                                <u><strong>Kode Pos</strong></u>
                                <br>
                                <i>Zip Code</i>
                            </td>
                            <td>
                                <span id="identity_postal_code">{{$employee->city->postal_code}} </span>
                            </td>
                        </tr>

                        <tr>
                            <td class="table-secondary">
                                <u><strong>Alamat Saat Ini</strong></u>
                                <br>
                                <i>Current Address</i>
                            </td>
                            <td colspan="5">
                                <span id="current_address">{{$employee->temporary_address}}</span>
                                <input type="hidden" class="_temporary_address" name="temporary_address">
                            </td>
                        </tr>

                        <tr>
                            <td class="table-secondary">
                                <u><strong>Kota</strong></u>
                                <br>
                                <i>City</i>
                            </td>
                            <td>
                                <span id="current_city">{{$employee->currentCity->city}}</span>
                                <input type="hidden" class="_city_id_current" name="city_id_current">
                            </td>
                            <td class="table-secondary">
                                <u><strong>Provinsi</strong></u>
                                <br>
                                <i>Province</i>
                            </td>
                            <td>
                                <span id="current_province">{{$employee->currentProvince->province}}</span>
                                <input type="hidden" class="_province_id_current" name="province_id_current">
                            </td>
                            <td class="table-secondary">
                                <u><strong>Kode Pos</strong></u>
                                <br>
                                <i>Zip Code</i>
                            </td>
                            <td>
                                <span id="current_postal_code">{{$employee->currentCity->postal_code}}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @endif
    <br>
    <h3>Pendidikan / <i>Education</i></h3>
    <p>Tambahkan riwayat pendidikan Anda</p>
    <button class="btn btn-outline-danger add_education" type="button" data-toggle="modal" data-target="#modal_education" {{!empty($employee) ? '' : 'disabled'}}>Tambah Pendidikan</button>
    <br>
    <br>
    <div id="education-data">
        <div class="card card-danger card-outline">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered education">
                        <thead>
                            <tr>
                                <th class="table-secondary">
                                    <strong><u>Tingkat</u></strong>
                                    <br>
                                    <i>Grade</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Sekolah / Universitas</u></strong>
                                    <br>
                                    <i>School / University</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Kota / Lokasi</u></strong>
                                    <br>
                                    <i>City / Location</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Jurusan</u></strong>
                                    <br>
                                    <i>Majoring</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Tanggal Masuk</u></strong>
                                    <br>
                                    <i>Entry Date</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Tanggal Lulus</u></strong>
                                    <br>
                                    <i>Graduate Date</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u></u></strong>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($employee_educations))
                            @foreach($employee_educations as $rowEducation)
                            <tr id="{{$rowEducation->id}}">
                                <td><input type="hidden" id="grade_id{{$rowEducation->id}}" value="{{$rowEducation->education_id}}"><span id="grade{{$rowEducation->id}}">{{$rowEducation->education->education}}</span></td>
                                <td><span id="graduate{{$rowEducation->id}}">{{$rowEducation->graduate}}</span></td>
                                <td><span id="address{{$rowEducation->id}}">{{$rowEducation->location}}</span></td>
                                <td><span id="major{{$rowEducation->id}}">{{$rowEducation->major}}</span></td>
                                <td><span id="start_date{{$rowEducation->id}}">{{$rowEducation->start_date}}</td>
                                <td><span id="end_date{{$rowEducation->id}}">{{$rowEducation->end_date}}</span></td>
                                <td class=" text-center"><button class="btn btn-warning btn-sm editEducation" value="{{$rowEducation->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteEducation" value="{{$rowEducation->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="7" class="text-center">Data Null</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- language  -->
    <br>
    <h3>Bahasa / <i>Language Know</i></h3>
    <p>Pengetahuan berbahasa yang Anda kuasai</p>
    <button class="btn btn-outline-danger add_language" type="button" data-toggle="modal" data-target="#modal_language" {{!empty($employee) ? '' : 'disabled'}}>Tambah Bahasa</button>
    <br>
    <br>
    <div id=" language-data">
        <div class="card card-danger card-outline">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered language">
                        <thead>
                            <tr>
                                <th class="table-secondary">
                                    <strong><u>Bahasa</u></strong>
                                    <br>
                                    <i>Language</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Membaca</u></strong>
                                    <br>
                                    <i>Reading</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Menulis</u></strong>
                                    <br>
                                    <i>Writing</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Berbicara</u></strong>
                                    <br>
                                    <i>Speaking</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Mendengar</u></strong>
                                    <br>
                                    <i>Listening</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u></u></strong>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($employee_languages))
                            @foreach($employee_languages as $rowLanguage)
                            <tr id="{{$rowLanguage->id}}">
                                <td><input type="hidden" id="language_id{{$rowLanguage->id}}" value="{{$rowLanguage->language_id}}"><span id="language{{$rowLanguage->id}}">{{$rowLanguage->language->language}}</span></td>
                                <td><span id="reading{{$rowLanguage->id}}">{{$rowLanguage->reading}}</span></td>
                                <td><span id="writing{{$rowLanguage->id}}">{{$rowLanguage->writing}}</span></td>
                                <td><span id="speaking{{$rowLanguage->id}}">{{$rowLanguage->speaking}}</td>
                                <td><span id="listening{{$rowLanguage->id}}">{{$rowLanguage->listening}}</span></td>
                                <td class=" text-center"><button class="btn btn-warning btn-sm editLanguage" value="{{$rowLanguage->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteLanguage" value="{{$rowLanguage->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="7" class="text-center">Data Null</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- family  -->
    <br>
    <h3>Keluarga / <i>Family</i></h3>
    <p>Silsilah keluarga Anda</p>
    <button class="btn btn-outline-danger add_family" type="button" data-toggle="modal" data-target="#modal_family" {{!empty($employee) ? '' : 'disabled'}}>Tambah Keluarga</button>
    <br>
    <br>
    <div id="family-data">
        <div class="card card-danger card-outline">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered family">
                        <thead>
                            <tr>
                                <th class="table-secondary">
                                    <strong><u>Susunan Keluarga</u></strong>
                                    <br>
                                    <i>Family Hierarcy</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Nama Lengkap</u></strong>
                                    <br>
                                    <i>Full Name</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Tanggal Lahir</u></strong>
                                    <br>
                                    <i>Birth Date</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Jenis Kelamin</u></strong>
                                    <br>
                                    <i>Gender</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Pendidikan</u></strong>
                                    <br>
                                    <i>Education</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Pekerjaan</u></strong>
                                    <br>
                                    <i>Occupation</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u></u></strong>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($employee_relations))
                            @foreach($employee_relations as $rowRelation)
                            <tr id="{{$rowRelation->id}}">
                                <td><input type="hidden" id="relationship_id{{$rowRelation->id}}" value="{{$rowRelation->relationship_id}}"><span id="relationship{{$rowRelation->id}}">{{$rowRelation->relationship->relationship}}</span></td>
                                <td><span id="name{{$rowRelation->id}}">{{$rowRelation->name}}</span></td>
                                <td><span id="birth_date{{$rowRelation->id}}">{{$rowRelation->birth_date}}</td>
                                <td><input type="hidden" id="emp_family_gender{{$rowRelation->id}}" value="{{$rowRelation->gender}}"><span id="gender{{$rowRelation->id}}">{{UserHelper::get_gender_employee($rowRelation->gender)}}</span></td>
                                <td><span id="education{{$rowRelation->id}}">{{$rowRelation->education}}</span></td>
                                <td><span id="occupation{{$rowRelation->id}}">{{$rowRelation->occupation}}</span></td>
                                <td class=" text-center"><button class="btn btn-warning btn-sm editFamily" value="{{$rowRelation->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteFamily" value="{{$rowRelation->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="7" class="text-center">Data Null</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- family  -->
    <br>
    <h3>Kontak Darurat / <i>Emergency Call</i></h3>
    <p>Kontak darurat yang bisa dihubungi dari keluarga Anda</p>
    <button class="btn btn-outline-danger add_emergency" type="button" data-toggle="modal" data-target="#modal_emergency" {{!empty($employee) ? '' : 'disabled'}}>Tambah Kontak Darurat</button>
    <br>
    <br>
    <div id="emergency-data">
        <div class="card card-danger card-outline">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered emergency">
                        <thead>
                            <tr>
                                <th class="table-secondary">
                                    <strong><u>Susunan Keluarga</u></strong>
                                    <br>
                                    <i>Family Hierarcy</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Nama Lengkap</u></strong>
                                    <br>
                                    <i>Full Name</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Alamat</u></strong>
                                    <br>
                                    <i>Address</i>
                                </th>
                                <th class="text-center table-secondary">
                                    <strong><u>Telepon</u></strong>
                                    <br>
                                    <i>Mobile Phone</i>
                                </th>

                                <th class="text-center table-secondary">
                                    <strong><u></u></strong>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($employee_emergency_calls))
                            @foreach($employee_emergency_calls as $rowRelation)
                            <tr id="{{$rowRelation->id}}">
                                <td><input type="hidden" id="emg_family_hierarcy_id{{$rowRelation->id}}" value="{{$rowRelation->relationship_id}}"><span id="emg_family_hierarcy{{$rowRelation->id}}">{{$rowRelation->relationship->relationship}}</span></td>
                                <td><span id="emg_family_name{{$rowRelation->id}}">{{$rowRelation->name}}</span></td>
                                <td><span id="emg_family_address{{$rowRelation->id}}">{{$rowRelation->address}}</span></td>
                                <td><span id="emg_family_phone{{$rowRelation->id}}">{{$rowRelation->phone}}</span></td>
                                <td class=" text-center"><button class="btn btn-warning btn-sm editEmergency" value="{{$rowRelation->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteEmergency" value="{{$rowRelation->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="7" class="text-center">Data Null</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- experience -->
    <br>
    <h3>Pengalaman Kerja / <i>Working Experiences</i></h3>
    <p>Riwayat pengalaman kerja Anda</p>
    <button class="btn btn-outline-danger add_experience" type="button" data-toggle="modal" data-target="#modal_experience" {{!empty($employee) ? '' : 'disabled'}}>Tambah Pengalaman Kerja</button>
    <br>
    <br>
    <div id="experience-data">
        <div class="card card-danger card-outline">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered experience">
                        <tbody>
                            @if(!empty($employee_experiences))
                            @foreach($employee_experiences as $rowExperience)
                            <tr class="table-row exp{{$rowExperience->id}}">
                                <td class="table-secondary"><strong><u>Nama Perusahaan</u></strong><br><i>Company Name</i></td>
                                <td colspan="3"><span id="company_name{{$rowExperience->id}}">{{$rowExperience->company}}</span></td>
                                <td rowspan="6" class="text-center"><button class="btn btn-warning btn-sm editExperience" value="{{$rowExperience->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteExperience" value="{{$rowExperience->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                            </tr>
                            <tr class="table-row exp{{$rowExperience->id}}">
                                <td class="table-secondary"><strong><u>Alamat</u></strong><br><i>Address</i></td>
                                <td colspan="3"><span id="exp_address{{$rowExperience->id}}">{{$rowExperience->address}}</span></td>
                            </tr>
                            <tr class="table-row exp{{$rowExperience->id}}">
                                <td class="table-secondary"><strong><u>Jabatan</u></strong><br><i>Position</i></td>
                                <td><span id="position{{$rowExperience->id}}">{{$rowExperience->job_title}}</span></td>
                                <td class="table-secondary"><strong><u>Gaji</u></strong><br><i>Salary</i></td>
                                <td><input type="hidden" id="nom{{$rowExperience->id}}" value="{{$rowExperience->salary}}"><span id="salary{{$rowExperience->id}}">@currency($rowExperience->salary)</span></td>
                            </tr>
                            <tr class="table-row exp{{$rowExperience->id}}">
                                <td class="table-secondary"><strong><u>Tanggal Mulai</u></strong><br><i>Start Date</i></td>
                                <td><span id="exp_start_date{{$rowExperience->id}}">{{$rowExperience->start_date}}</span></td>
                                <td class="table-secondary"><strong><u>Tanggal Selesai</u></strong><br><i>End Date</i></td>
                                <td><span id="exp_end_date{{$rowExperience->id}}">{{$rowExperience->end_date}}</span></td>
                            </tr>
                            <tr class="table-row exp{{$rowExperience->id}}">
                                <td class="table-secondary"><strong><u>Deskripsi Pekerjaan</u></strong><br><i>Job Description</i></td>
                                <td colspan="3"><span id="job_desc{{$rowExperience->id}}">{{$rowExperience->job_desc}}</span></td>
                            </tr>
                            <tr class="table-row exp{{$rowExperience->id}}">
                                <td class="table-secondary"><strong><u>Alasan Berhenti</u></strong><br><i>Reason of Leaving</i></td>
                                <td colspan="3"><span id="reason{{$rowExperience->id}}">{{$rowExperience->reason}}</span></td>
                            </tr>
                            <tr class="table-row exp{{$rowExperience->id}}">
                                <td colspan="5"></td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="7" class="text-center">Data Null</td>
                            </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <hr>
    @if((!empty($employee)) && (count($employee_educations) > 0) && (count($employee_languages) > 0) && (count($employee_relations) > 0) && (count($employee_emergency_calls) > 0) )
    <form id="frm-addquestion" data-parsley-validate class="form-horizontal form-label-left">
        @csrf
        <div class="card card-danger card-outline card-body">
            <input type="hidden" class="employee_code" name="employee_code" value="{{!empty($employee) ? $employee->nik : ''}}">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="text-center">
                        <tr class="table-secondary">
                            <th width="5%">No</th>
                            <th width="45%">Pertanyaan
                                <br>
                                <i> (Question)</i>
                            </th>
                            <th width="10%">Ya
                                <br>
                                <i>(Yes)</i>
                            </th>
                            <th width="10%">Tidak
                                <br>
                                <i>(No)</i>
                            </th>
                            <th width="30%">Penjelasan
                                <br>
                                <i>(Remarks)</i>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($questions as  $index => $rowQuestion) { ?>
                            <tr>
                                <td class="text-center">{{$no}}</td>
                                <td><input type="hidden" name="employee_question_forms[{{$index}}][question_form_id]" value="{{$rowQuestion->id}}"><strong><u>{{$rowQuestion->question}}</u></strong>
                                    <br>
                                    <i>{{$rowQuestion->question_translate}}</i>
                                </td>
                                @if($rowQuestion->bipolar === 't')
                                <td class="text-center">
                                    <div class="custom-control custom-radio">
                                        <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="y{{$index}}" value="Y" name="employee_question_forms[{{$index}}][bipolar]">
                                        <label for="y{{$index}}" class="custom-control-label"></label>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="custom-control custom-radio">
                                        <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="n{{$index}}" value="N" name="employee_question_forms[{{$index}}][bipolar]">
                                        <label for="n{{$index}}" class="custom-control-label"></label>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <textarea name="employee_question_forms[{{$index}}][remark]" class="form-control" placeholder="Penjelasan/remark..."></textarea>
                                    <input type="hidden" name="employee_question_forms[{{$index}}][answer]">
                                </td>
                                @else
                                <td colspan="3">
                                    <input type="hidden" name="employee_question_forms[{{$index}}][bipolar]">
                                    <input type="hidden" name="employee_question_forms[{{$index}}][remark]">
                                    <textarea name="employee_question_forms[{{$index}}][answer]" class="form-control" placeholder="Jawaban/answer..."></textarea>
                                </td>
                                @endif
                            </tr>
                        <?php
                            $no++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <hr>
        <div class="custom-control custom-checkbox col-lg-8">
            <input class="custom-control-input custom-control-input-danger" type="checkbox" id="customCheckbox4">
            <label for="customCheckbox4" class="custom-control-label" style="font-weight: 500;"><u><strong>Dengan ini saya menyatakan bahwa keterangan yang saya berikan di atas adalah benar. Bilamana terdapat ketidak benaran, saya bertanggung jawab penuh atas akibatnya</strong></u>
                <br>
                <br>
                <i>(Thereby certify the information given above is true & if under any circumstances any misrepresentation of omission of information is tound, I understand that i shall fully be held responsible)</i></label>
        </div>
        <br>
        <button class="btn btn-primary" id="submit" onclick="saveQuestion()" type="button" disabled>Submit Data</button>
        <br>
        <br>
    </form>
    @endif
</div>
@else

<div class="row">
    <div class="col-md-3">
        <div class="card card-widget widget-user">
            <div class="widget-user-header bg-danger">
                <h3 class="widget-user-username">{{ (Auth::check()) ?  Auth::user()->name : session('user')['user']['name'] }}</h3>
                <h5 class="widget-user-desc">{{ (Auth::check()) ? Auth::user()->username : session('user')['user']['username'] }}</h5>
            </div>
            <div class="widget-user-image">
                <!-- <label for="upload"> -->
                <img class=" img-fluid img-circle upload" src="{{ asset('foto/user.png') }}" alt="User profile picture">
                <!-- <input type="file" id="upload" style="display:none">                     -->
                <!-- </label> -->
            </div>
            <div class="card-body box-profile pt-5">
                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>No. KTP</b> <a class="float-right">{{ (Auth::check()) ? Auth::user()->no_ktp : (!empty(session('user')['user']['employee']) ? session('user')['user']['employee']['nik'] : '-')}}</a>
                    </li>

                    <!-- @if (!empty(Auth::user()->id_karyawan))
                    <li class="list-group-item">
                        <b>ID Karyawan</b> <a class="float-right">{{ Auth::user()->id_karyawan }}</a>
                    </li>
                    @endif -->

                    <li class="list-group-item">
                        <b>Email</b> <a class="float-right">{{ (Auth::check()) ? Auth::user()->email : session('user')['user']['email'] }}</a>
                    </li>
                    <li class="list-group-item">
                        <b>No. Hp</b> <a class="float-right">{{ (Auth::check()) ? Auth::user()->phone : (!empty(session('user')['user']['employee']) ? session('user')['user']['employee']['phone'] : '-') }}</a>
                    </li>
                </ul>

            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card card-danger card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                    @if(Auth::check() == false)
                    <li class="nav-item">
                        <a class="nav-link {{ empty(old('tabs_id')) ? 'active' : '' }}" id="custom-tabs-one-mt-tab" data-toggle="pill" href="#custom-tabs-one-mt" role="tab" aria-controls="custom-tabs-one-mt" aria-selected="true">Management Trainee</a>
                    </li>
                    <li class="nav-item" onclick="reloadtable2()">
                        <a class="nav-link {{ old('tabs_id') == 'evaluation' ? 'active' : '' }}" id="custom-tabs-one-evaluation-tab" data-toggle="pill" href="#custom-tabs-one-evaluation" role="tab" aria-controls="custom-tabs-one-evaluation" aria-selected="false">Hasil Evaluasi</a>
                    </li>
                    <li class="nav-item" onclick="reloadtable3()">
                        <a class="nav-link {{ old('tabs_id') == 'evtrainer' ? 'active' : '' }}" id="custom-tabs-one-evtrainer-tab" data-toggle="pill" href="#custom-tabs-one-evtrainer" role="tab" aria-controls="custom-tabs-one-evtrainer" aria-selected="false">Jadwal Evaluasi Trainer</a>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link {{ empty(old('tabs_id')) ? 'active' : '' }}" id="custom-tabs-one-information-tab" data-toggle="pill" href="#custom-tabs-one-information" role="tab" aria-controls="custom-tabs-one-information" aria-selected="false">Personal Info</a>
                    </li>
                    <li class="nav-item" onclick="reloadtable()">
                        <a class="nav-link" id="custom-tabs-one-activity-tab" data-toggle="pill" href="#custom-tabs-one-activity" role="tab" aria-controls="custom-tabs-one-activity" aria-selected="false">Psikotest</a>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ old('tabs_id') == 'settings' ? 'active' : '' }}" id="custom-tabs-one-settings-tab" data-toggle="pill" href="#custom-tabs-one-settings" role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">Settings</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    @if(Auth::check() == false)
                    <div class="tab-pane fade {{ empty(old('tabs_id')) ? 'active show' : '' }}" id="custom-tabs-one-mt" role="tabpanel" aria-labelledby="custom-tabs-one-mt-tab">
                        <div class="table-responsive">
                            <table id="dtMt" class="table table-bordered table-hover table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th style="width:3%;text-align: center">#</th>
                                        <th style="width:20%;text-align: center">Action</th>
                                        <th style="width:20%;text-align: left">Kategori Test</th>
                                        <th style="width:10%;text-align: center">Date Start</th>
                                        <th style="width:10%;text-align: center">End Date</th>
                                        <th style="width:24%;text-align: left">Pilihan Ganda</th>
                                        <th style="width:20%;text-align: left">Esay</th>
                                        <th style="width:3%;text-align: center">Lulus/Tidak</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade {{ old('tabs_id') == 'evaluation' ? 'active show' : '' }}" id="custom-tabs-one-evaluation" role="tabpanel" aria-labelledby="custom-tabs-one-evaluation-tab">
                        <div class="table-responsive">
                            <table id="dtEvaluation" class="table table-bordered table-hover table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th style="width:5%;text-align: center">#</th>
                                        <th style="width:15%;text-align: center">Action</th>
                                        <th style="width:25%;text-align: center">Kategori Evaluasi</th>
                                        <th style="width:35%;text-align: center">Trainer</th>
                                        <th style="width:20%;text-align: center">Date</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade {{ old('tabs_id') == 'evtrainer' ? 'active show' : '' }}" id="custom-tabs-one-evtrainer" role="tabpanel" aria-labelledby="custom-tabs-one-evtrainer-tab">
                        <div class="table-responsive">
                            <table id="dtEvTrainer" class="table table-bordered table-hover table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th style="width:5%;text-align: center">#</th>
                                        <th style="width:15%;text-align: center">Action</th>
                                        <th style="width:15%;text-align: center">Kode Periode</th>
                                        <th style="width:15%;text-align: center">Title</th>
                                        <th style="width:10%;text-align: center">Start Date</th>
                                        <th style="width:10%;text-align: center">End Date</th>
                                        <th style="width:15%;text-align: center">Trainer</th>
                                        <th style="width:15%;text-align: center">Kategori</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="tab-pane fade {{ empty(old('tabs_id')) ? 'active show' : '' }}" id="custom-tabs-one-information" role="tabpanel" aria-labelledby="custom-tabs-one-information-tab">
                        <div class="row">
                            <div class="col-lg-10 mb-2">
                                <p class="card-title"><strong>DATA PRIBADI /</strong> <i>PERSONAL INFORMATION</i></p>
                            </div>
                            <div class="col-lg-2 mb-2 text-right">
                                <button class="btn btn-warning btn-sm editPerson" type="button" data-toggle="modal" data-target="#modal_aside_left" value="{{!empty($employee) ? $employee->id : ''}}"><i class="fas fa-pencil-alt"></i>&nbsp; Edit</button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td class="table-secondary">
                                            <u><strong>Nama Lengkap</strong></u>
                                            <br>
                                            <i>Full Name</i>
                                        </td>
                                        <td>
                                            <span id="full_name">{{!empty($employee) ? $employee->full_name : ''}}</span>
                                            <input type="hidden" class="_full_name" name="full_name">
                                        </td>

                                        <td class="table-secondary">
                                            <u><strong>Golongan Darah</strong></u>
                                            <br>
                                            <i>Blood Type</i>
                                        </td>
                                        <td>
                                            <span id="blood_type">{{!empty($employee) ? $employee->blood_type : ''}}</span>
                                            <input type="hidden" class="_blood_type" name="blood_type">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="table-secondary">
                                            <u><strong>No. KTP</strong></u>
                                            <br>
                                            <i>Identity Number</i>
                                        </td>
                                        <td>
                                            <span id="nik">{{!empty($employee) ? $employee->nik : ''}}</span>
                                            <input type="hidden" class="_nik" name="nik">
                                        </td>

                                        <td class="table-secondary">
                                            <u><strong>No. NPWP</strong></u>
                                            <br>
                                            <i>Tax Number</i>
                                        </td>
                                        <td>
                                            <span id="npwp">{{!empty($employee) ? $employee->npwp : ''}}</span>
                                            <input type="hidden" class="_npwp" name="npwp">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="table-secondary">
                                            <u><strong>Jenis Kelamin</strong></u>
                                            <br>
                                            <i>Gender</i>
                                        </td>
                                        <td>
                                            <span id="gender">{{!empty($employee) ? UserHelper::get_gender_employee($employee->gender) : '' }}</span>
                                            <input type="hidden" class="_gender" name="gender">
                                        </td>

                                        <td class="table-secondary">
                                            <u><strong>No. Telepon</strong></u>
                                            <br>
                                            <i>Mobile Phone</i>
                                        </td>
                                        <td>
                                            <span id="phone">{{!empty($employee) ? $employee->phone : ''}}</span>
                                            <input type="hidden" class="_phone" name="phone">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="table-secondary">
                                            <u><strong>Tempat Lahir</strong></u>
                                            <br>
                                            <i>Place of Birth</i>
                                        </td>
                                        <td>
                                            <span id="place_birth">{{!empty($employee) ? $employee->place_birth : ''}}</span>
                                            <input type="hidden" class="_place_birth" name="place_birth">
                                        </td>

                                        <td class="table-secondary">
                                            <u><strong>Status Pernikahan</strong></u>
                                            <br>
                                            <i>Merital Status</i>
                                        </td>
                                        <td>
                                            <span id="merital_status">{{!empty($employee) ? $employee->merital_status : ''}}</span>
                                            <input type="hidden" class="_merital_status" name="merital_status">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="table-secondary">
                                            <u><strong>Tanggal Lahir</strong></u>
                                            <br>
                                            <i>Date of Birth</i>
                                        </td>
                                        <td>
                                            <span id="birth_date">{{!empty($employee) ? $employee->birth_date : ''}}</span>
                                            <input type="hidden" class="_birth_date" name="birth_date">
                                        </td>

                                        <td class="table-secondary">
                                            <u><strong>Agama</strong></u>
                                            <br>
                                            <i>Religion</i>
                                        </td>
                                        <td>
                                            <span id="religion">{{!empty($employee) ? $employee->religion->religion : ''}}</span>
                                            <input type="hidden" class="_religion" name="religion_id">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="table-secondary">
                                            <u><strong>Tinggi Badan</strong></u>
                                            <br>
                                            <i>Height</i>
                                        </td>
                                        <td>
                                            <span id="height">{{!empty($employee) ? $employee->height : ''}} </span>cm
                                            <input type="hidden" class="_height" name="height">
                                        </td>

                                        <td class="table-secondary">
                                            <u><strong>Kewarganegaraan</strong></u>
                                            <br>
                                            <i>Nationality</i>
                                        </td>
                                        <td>
                                            <span id="nationality">{{!empty($employee) ? $employee->nationality->nationality : ''}}</span>
                                            <input type="hidden" class="_nationality_id" name="nationality_id">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="table-secondary">
                                            <u><strong>Surat Elektronik</strong></u>
                                            <br>
                                            <i>Email</i>
                                        </td>
                                        <td>
                                            <span id="email">{{!empty($employee) ? $employee->email : ''}}</span>
                                            <input type="hidden" class="_email" name="email">
                                        </td>

                                        <td class="table-secondary">
                                            <u><strong>Berat Badan</strong></u>
                                            <br>
                                            <i>Weight</i>
                                        </td>
                                        <td>
                                            <span id="weight">{{!empty($employee) ? $employee->weight : ''}} </span> kg
                                            <input type="hidden" class="_weight" name="weight">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p><strong>DOMISILI /</strong> <i>DOMICILIE</i></p>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>Alamat sesuai KTP</strong></u>
                                        <br>
                                        <i>Identity Address</i>
                                    </td>
                                    <td colspan="5">
                                        <span id="identity_address">{{!empty($employee) ? $employee->identity_address :''}}</span>
                                        <input type="hidden" class="_identity_address" name="identity_address">
                                    </td>
                                </tr>

                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>Kota</strong></u>
                                        <br>
                                        <i>City</i>
                                    </td>
                                    <td>
                                        <span id="identity_city">{{!empty($employee) ? $employee->city->city : ''}} </span>
                                        <input type="hidden" class="_city_id" name="city_id">
                                    </td>
                                    <td class="table-secondary">
                                        <u><strong>Provinsi</strong></u>
                                        <br>
                                        <i>Province</i>
                                    </td>
                                    <td>
                                        <span id="identity_province">{{!empty($employee) ? $employee->province->province: ''}}</span>
                                        <input type="hidden" class="_province_id" name="province_id">
                                    </td>
                                    <td class="table-secondary">
                                        <u><strong>Kode Pos</strong></u>
                                        <br>
                                        <i>Zip Code</i>
                                    </td>
                                    <td>
                                        <span id="identity_postal_code">{{!empty($employee) ? $employee->city->postal_code : ''}} </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>Alamat Saat Ini</strong></u>
                                        <br>
                                        <i>Current Address</i>
                                    </td>
                                    <td colspan="5">
                                        <span id="current_address">{{!empty($employee) ? $employee->temporary_address : ''}}</span>
                                        <input type="hidden" class="_temporary_address" name="temporary_address">
                                    </td>
                                </tr>

                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>Kota</strong></u>
                                        <br>
                                        <i>City</i>
                                    </td>
                                    <td>
                                        <span id="current_city">{{!empty($employee) ? $employee->currentCity->city : ''}}</span>
                                        <input type="hidden" class="_city_id_current" name="city_id_current">
                                    </td>
                                    <td class="table-secondary">
                                        <u><strong>Provinsi</strong></u>
                                        <br>
                                        <i>Province</i>
                                    </td>
                                    <td>
                                        <span id="current_province">{{!empty($employee) ? $employee->currentProvince->province: ''}}</span>
                                        <input type="hidden" class="_province_id_current" name="province_id_current">
                                    </td>
                                    <td class="table-secondary">
                                        <u><strong>Kode Pos</strong></u>
                                        <br>
                                        <i>Zip Code</i>
                                    </td>
                                    <td>
                                        <span id="current_postal_code">{{!empty($employee) ? $employee->currentCity->postal_code: ''}}</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <br>
                        <h3>Pendidikan / <i>Education</i></h3>
                        <p>Tambahkan riwayat pendidikan Anda</p>
                        <button class="btn btn-outline-danger add_education" type="button" data-toggle="modal" data-target="#modal_education" {{!empty($employee) ? '' : 'disabled'}}>Tambah Pendidikan</button>
                        <br>
                        <br>
                        <div id="education-data">

                            <div class="table-responsive">
                                <table class="table table-bordered education">
                                    <thead>
                                        <tr>
                                            <th class="table-secondary">
                                                <strong><u>Tingkat</u></strong>
                                                <br>
                                                <i>Grade</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Sekolah / Universitas</u></strong>
                                                <br>
                                                <i>School / University</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Kota / Lokasi</u></strong>
                                                <br>
                                                <i>City / Location</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Jurusan</u></strong>
                                                <br>
                                                <i>Majoring</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Tanggal Masuk</u></strong>
                                                <br>
                                                <i>Entry Date</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Tanggal Lulus</u></strong>
                                                <br>
                                                <i>Graduate Date</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u></u></strong>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($employee_educations))
                                        @foreach($employee_educations as $rowEducation)
                                        <tr id="{{$rowEducation->id}}">
                                            <td><input type="hidden" id="grade_id{{$rowEducation->id}}" value="{{$rowEducation->education_id}}"><span id="grade{{$rowEducation->id}}">{{$rowEducation->education->education}}</span></td>
                                            <td><span id="graduate{{$rowEducation->id}}">{{$rowEducation->graduate}}</span></td>
                                            <td><span id="address{{$rowEducation->id}}">{{$rowEducation->location}}</span></td>
                                            <td><span id="major{{$rowEducation->id}}">{{$rowEducation->major}}</span></td>
                                            <td><span id="start_date{{$rowEducation->id}}">{{$rowEducation->start_date}}</td>
                                            <td><span id="end_date{{$rowEducation->id}}">{{$rowEducation->end_date}}</span></td>
                                            <td class=" text-center"><button class="btn btn-warning btn-sm editEducation" value="{{$rowEducation->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteEducation" value="{{$rowEducation->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="7" class="text-center">Data Null</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>
                        <!-- language  -->
                        <br>
                        <h3>Bahasa / <i>Language Know</i></h3>
                        <p>Pengetahuan berbahasa yang Anda kuasai</p>
                        <button class="btn btn-outline-danger add_language" type="button" data-toggle="modal" data-target="#modal_language" {{!empty($employee) ? '' : 'disabled'}}>Tambah Bahasa</button>
                        <br>
                        <br>
                        <div id=" language-data">

                            <div class="table-responsive">
                                <table class="table table-bordered language">
                                    <thead>
                                        <tr>
                                            <th class="table-secondary">
                                                <strong><u>Bahasa</u></strong>
                                                <br>
                                                <i>Language</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Membaca</u></strong>
                                                <br>
                                                <i>Reading</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Menulis</u></strong>
                                                <br>
                                                <i>Writing</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Berbicara</u></strong>
                                                <br>
                                                <i>Speaking</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Mendengar</u></strong>
                                                <br>
                                                <i>Listening</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u></u></strong>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($employee_languages))
                                        @foreach($employee_languages as $rowLanguage)
                                        <tr id="{{$rowLanguage->id}}">
                                            <td><input type="hidden" id="language_id{{$rowLanguage->id}}" value="{{$rowLanguage->language_id}}"><span id="language{{$rowLanguage->id}}">{{$rowLanguage->language->language}}</span></td>
                                            <td><span id="reading{{$rowLanguage->id}}">{{$rowLanguage->reading}}</span></td>
                                            <td><span id="writing{{$rowLanguage->id}}">{{$rowLanguage->writing}}</span></td>
                                            <td><span id="speaking{{$rowLanguage->id}}">{{$rowLanguage->speaking}}</td>
                                            <td><span id="listening{{$rowLanguage->id}}">{{$rowLanguage->listening}}</span></td>
                                            <td class=" text-center"><button class="btn btn-warning btn-sm editLanguage" value="{{$rowLanguage->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteLanguage" value="{{$rowLanguage->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="7" class="text-center">Data Null</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <!-- family  -->
                        <br>
                        <h3>Keluarga / <i>Family</i></h3>
                        <p>Silsilah keluarga Anda</p>
                        <button class="btn btn-outline-danger add_family" type="button" data-toggle="modal" data-target="#modal_family" {{!empty($employee) ? '' : 'disabled'}}>Tambah Keluarga</button>
                        <br>
                        <br>
                        <div id="family-data">

                            <div class="table-responsive">
                                <table class="table table-bordered family">
                                    <thead>
                                        <tr>
                                            <th class="table-secondary">
                                                <strong><u>Susunan Keluarga</u></strong>
                                                <br>
                                                <i>Family Hierarcy</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Nama Lengkap</u></strong>
                                                <br>
                                                <i>Full Name</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Tanggal Lahir</u></strong>
                                                <br>
                                                <i>Birth Date</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Jenis Kelamin</u></strong>
                                                <br>
                                                <i>Gender</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Pendidikan</u></strong>
                                                <br>
                                                <i>Education</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Pekerjaan</u></strong>
                                                <br>
                                                <i>Occupation</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u></u></strong>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($employee_relations))
                                        @foreach($employee_relations as $rowRelation)
                                        <tr id="{{$rowRelation->id}}">
                                            <td><input type="hidden" id="relationship_id{{$rowRelation->id}}" value="{{$rowRelation->relationship_id}}"><span id="relationship{{$rowRelation->id}}">{{$rowRelation->relationship->relationship}}</span></td>
                                            <td><span id="name{{$rowRelation->id}}">{{$rowRelation->name}}</span></td>
                                            <td><span id="birth_date{{$rowRelation->id}}">{{$rowRelation->birth_date}}</td>
                                            <td><input type="hidden" id="emp_family_gender{{$rowRelation->id}}" value="{{$rowRelation->gender}}"><span id="gender{{$rowRelation->id}}">{{UserHelper::get_gender_employee($rowRelation->gender)}}</span></td>
                                            <td><span id="education{{$rowRelation->id}}">{{$rowRelation->education}}</span></td>
                                            <td><span id="occupation{{$rowRelation->id}}">{{$rowRelation->occupation}}</span></td>
                                            <td class=" text-center"><button class="btn btn-warning btn-sm editFamily" value="{{$rowRelation->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteFamily" value="{{$rowRelation->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="7" class="text-center">Data Null</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <!-- family  -->
                        <br>
                        <h3>Kontak Darurat / <i>Emergency Call</i></h3>
                        <p>Kontak darurat yang bisa dihubungi dari keluarga Anda</p>
                        <button class="btn btn-outline-danger add_emergency" type="button" data-toggle="modal" data-target="#modal_emergency" {{!empty($employee) ? '' : 'disabled'}}>Tambah Kontak Darurat</button>
                        <br>
                        <br>
                        <div id="emergency-data">

                            <div class="table-responsive">
                                <table class="table table-bordered emergency">
                                    <thead>
                                        <tr>
                                            <th class="table-secondary">
                                                <strong><u>Susunan Keluarga</u></strong>
                                                <br>
                                                <i>Family Hierarcy</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Nama Lengkap</u></strong>
                                                <br>
                                                <i>Full Name</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Alamat</u></strong>
                                                <br>
                                                <i>Address</i>
                                            </th>
                                            <th class="text-center table-secondary">
                                                <strong><u>Telepon</u></strong>
                                                <br>
                                                <i>Mobile Phone</i>
                                            </th>

                                            <th class="text-center table-secondary">
                                                <strong><u></u></strong>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($employee_emergency_calls))
                                        @foreach($employee_emergency_calls as $rowRelation)
                                        <tr id="{{$rowRelation->id}}">
                                            <td><input type="hidden" id="emg_family_hierarcy_id{{$rowRelation->id}}" value="{{$rowRelation->relationship_id}}"><span id="emg_family_hierarcy{{$rowRelation->id}}">{{$rowRelation->relationship->relationship}}</span></td>
                                            <td><span id="emg_family_name{{$rowRelation->id}}">{{$rowRelation->name}}</span></td>
                                            <td><span id="emg_family_address{{$rowRelation->id}}">{{$rowRelation->address}}</span></td>
                                            <td><span id="emg_family_phone{{$rowRelation->id}}">{{$rowRelation->phone}}</span></td>
                                            <td class=" text-center"><button class="btn btn-warning btn-sm editEmergency" value="{{$rowRelation->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteEmergency" value="{{$rowRelation->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="7" class="text-center">Data Null</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <!-- experience -->
                        <br>
                        <h3>Pengalaman Kerja / <i>Working Experiences</i></h3>
                        <p>Riwayat pengalaman kerja Anda</p>
                        <button class="btn btn-outline-danger add_experience" type="button" data-toggle="modal" data-target="#modal_experience" {{!empty($employee) ? '' : 'disabled'}}>Tambah Pengalaman Kerja</button>
                        <br>
                        <br>
                        <div id="experience-data">

                            <div class="table-responsive">
                                <table class="table table-bordered experience">
                                    <tbody>
                                        @if(!empty($employee_experiences))
                                        @foreach($employee_experiences as $rowExperience)
                                        <tr class="table-row exp{{$rowExperience->id}}">
                                            <td class="table-secondary"><strong><u>Nama Perusahaan</u></strong><br><i>Company Name</i></td>
                                            <td colspan="3"><span id="company_name{{$rowExperience->id}}">{{$rowExperience->company}}</span></td>
                                            <td rowspan="6" class="text-center"><button class="btn btn-warning btn-sm editExperience" value="{{$rowExperience->id}}" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteExperience" value="{{$rowExperience->id}}" type="button"><i class="fas fa-trash-alt"></i></button></td>
                                        </tr>
                                        <tr class="table-row exp{{$rowExperience->id}}">
                                            <td class="table-secondary"><strong><u>Alamat</u></strong><br><i>Address</i></td>
                                            <td colspan="3"><span id="exp_address{{$rowExperience->id}}">{{$rowExperience->address}}</span></td>
                                        </tr>
                                        <tr class="table-row exp{{$rowExperience->id}}">
                                            <td class="table-secondary"><strong><u>Jabatan</u></strong><br><i>Position</i></td>
                                            <td><span id="position{{$rowExperience->id}}">{{$rowExperience->job_title}}</span></td>
                                            <td class="table-secondary"><strong><u>Gaji</u></strong><br><i>Salary</i></td>
                                            <td><input type="hidden" id="nom{{$rowExperience->id}}" value="{{$rowExperience->salary}}"><span id="salary{{$rowExperience->id}}">@currency($rowExperience->salary)</span></td>
                                        </tr>
                                        <tr class="table-row exp{{$rowExperience->id}}">
                                            <td class="table-secondary"><strong><u>Tanggal Mulai</u></strong><br><i>Start Date</i></td>
                                            <td><span id="exp_start_date{{$rowExperience->id}}">{{$rowExperience->start_date}}</span></td>
                                            <td class="table-secondary"><strong><u>Tanggal Selesai</u></strong><br><i>End Date</i></td>
                                            <td><span id="exp_end_date{{$rowExperience->id}}">{{$rowExperience->end_date}}</span></td>
                                        </tr>
                                        <tr class="table-row exp{{$rowExperience->id}}">
                                            <td class="table-secondary"><strong><u>Deskripsi Pekerjaan</u></strong><br><i>Job Description</i></td>
                                            <td colspan="3"><span id="job_desc{{$rowExperience->id}}">{{$rowExperience->job_desc}}</span></td>
                                        </tr>
                                        <tr class="table-row exp{{$rowExperience->id}}">
                                            <td class="table-secondary"><strong><u>Alasan Berhenti</u></strong><br><i>Reason of Leaving</i></td>
                                            <td colspan="3"><span id="reason{{$rowExperience->id}}">{{$rowExperience->reason}}</span></td>
                                        </tr>
                                        <tr class="table-row exp{{$rowExperience->id}}">
                                            <td colspan="5"></td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="7" class="text-center">Data Null</td>
                                        </tr>
                                        @endif

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade {{ old('tabs_id') == 'activity' ? 'active show' : '' }}" id="custom-tabs-one-activity" role="tabpanel" aria-labelledby="custom-tabs-one-activity-tab">
                        <div class="table-responsive">
                            <table id="dtActivity" class="table table-bordered table-hover table-sm" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th style="width:3%;text-align: center">#</th>
                                        <th style="width:3%;text-align: center">Action</th>
                                        <th style="width:20%;text-align: left">Position</th>
                                        <th style="width:12%;text-align: center">Date Start</th>
                                        <th style="width:12%;text-align: center">End Date</th>
                                        <th style="width:50%;text-align: left">Description</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    @endif

                    <div class="tab-pane fade {{ old('tabs_id') == 'settings' ? 'active show' : '' }}" id="custom-tabs-one-settings" role="tabpanel" aria-labelledby="custom-tabs-one-settings-tab">

                        <div class="col-md-6">
                            <form id="ResetPwdForm" class="form-horizontal" method="POST" action="{{ route('changepwd') }}">
                                @csrf

                                <input type="hidden" name="tabs_id" id="tabs_id" value="settings">
                                <div class="form-group">
                                    <label for="username">User ID</label>
                                    <input type="text" name="username" class="form-control form-control-sm" id="username" placeholder="Enter User ID" value="{{ (Auth::check()) ? Auth::user()->username : '' }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="password">Old Password</label>
                                    <input type="password" name="password" class="form-control form-control-sm @error('password') is-invalid @enderror" id="password" placeholder="Password" value="{{ old('password') }}">
                                    @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="newpass">New Password</label>
                                    <input type="password" name="newpass" class="form-control form-control-sm @error('newpass') is-invalid @enderror" id="newpass" placeholder="Password" value="{{ old('newpass') }}">

                                    @error('newpass')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-danger btn-sm">Update</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endif

@if((Auth::check()))
<!-- batas modal  -->
<div id="modal_aside_left" class="modal modal-right  fade" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header p-5 bg-danger">
                <h5 class="modal-title">Data Pribadi / <i>Personal Information</i></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-5">
                <form id="frm-addperson" data-parsley-validate class="form-horizontal form-label-left">
                    @csrf
                    <div class="row">
                        <div class="col-lg-3">
                            <h5>Data Pribadi / <i>Personal Data</i></h5>
                        </div>
                        <div class="col-lg-9">
                            <div class="row">
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Nama Lengkap / <i>Full Name</i> *</label>
                                        <input type="hidden" id="user_id" class="form-control col-md-7 col-xs-12" name="user_id" value="{{Auth::user()->id}}" required="required">
                                        <input type="hidden" name="id" class="id" value="{{!empty($employee) ? $employee->id : ''}}">
                                        <input type="text" class="form-control full_name" placeholder="Nama Lengkap/Full Name..." name="full_name" value="{{ Auth::user()->name }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">NIK / <i>Identity Number</i> *</label>
                                        <input type="text" class="form-control nik" placeholder="NIK/Identity Number..." name="nik" value="{{!empty($employee) ? $employee->nik : ''}}" autofocus required>

                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">NPWP / <i>Tax Number</i></label>
                                        <input type="text" class="form-control npwp" placeholder="NPWP/Tax Number..." name="npwp" value="{{!empty($employee) ? $employee->npwp : ''}}" required>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Tempat Lahir / <i>Place of Birth</i> *</label>
                                        <input type="text" class="form-control place_birth" placeholder="Tempat Lahir/Place of Birth..." name="place_birth" value="{{!empty($employee) ? $employee->place_birth : ''}}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Tanggal Lahir / <i>Date of Birth</i> *</label>
                                        <input type="date" name="birth_date" class="form-control birth_date" id="birth_date" placeholder="Tgl Lahir/Date of Birth..." value="{{!empty($employee) ? $employee->birth_date : ''}}" required>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Tinggi Badan / <i>Height</i> *</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control height" name="height" value="{{!empty($employee) ? $employee->height : ''}}" placeholder="Tinggi Badan/Height...">
                                            <div class="input-group-append">
                                                <span class="input-group-text">Cm</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Berat Badan / <i>Weight</i> *</label>
                                        <div class="input-group mb-3">
                                            <input type="number" class="form-control weight" name="weight" value="{{!empty($employee) ? $employee->weight : ''}}" placeholder="Berat Badan/Weight...">
                                            <div class="input-group-append">
                                                <span class="input-group-text">Kg</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-4">
                                    <label>Jenis Kelamin / <i>Gender</i> *:</label>
                                    <div class="col-sm-12 pl-0">
                                        <label class="form-check-label">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="optionsRadios1" {{(Auth::user()->jns_kelamin) === 'L' ? 'checked' : ''}} value="M" name="gender">
                                                <label for="optionsRadios1" class="custom-control-label" style="font-weight: 500;">Laki-laki (Male)</label>
                                            </div>
                                        </label>
                                        &nbsp;
                                        <label class="form-check-label">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="optionsRadios2" {{(Auth::user()->jns_kelamin) === 'P' ? 'checked' : ''}} value="F" name="gender">
                                                <label for="optionsRadios2" class="custom-control-label" style="font-weight: 500;">Perempuan (Female)</label>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-4">
                                    <label for="">Status Pernikahan / <i>Marital Status</i> *</label>
                                    <div class="col-sm-12 pl-0">
                                        <label class="form-check-label">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="optionsRadios3" value="SINGLE" name="merital_status" {{(!empty($employee) ? (($employee->merital_status == 'SINGLE') ? 'checked' : '' ) : '')}}>
                                                <label for="optionsRadios3" class="custom-control-label" style="font-weight: 500;">Single</label>
                                            </div>
                                        </label>
                                        &nbsp;
                                        <label class="form-check-label">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="optionsRadios4" value="MARRIED" name="merital_status" {{(!empty($employee) ? (($employee->merital_status == 'MARRIED') ? 'checked' : '' ) : '')}}>
                                                <label for="optionsRadios4" class="custom-control-label" style="font-weight: 500;">Married</label>
                                            </div>
                                        </label>
                                        &nbsp;
                                        <label class="form-check-label">
                                            <div class="custom-control custom-radio">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="optionsRadios5" value="DIVORCE" name="merital_status" {{(!empty($employee) ? (($employee->merital_status == 'DIVORCE') ? 'checked' : '' ) : '')}}>
                                                <label for="optionsRadios5" class="custom-control-label" style="font-weight: 500;">Divorce</label>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="">Golongan Darah / <i>Blood Type</i> </label>
                                        <select class="js-example-basic-single form-control blood_type" style="width: 100%;" name="blood_type" data-placeholder="Golongan Darah/Blood Type...">
                                            <option value=""></option>
                                            <option value="A" {{(!empty($employee) ? (($employee->blood_type == 'A') ? 'selected' : '' ) : '')}}>A</option>
                                            <option value="B" value="A" {{(!empty($employee) ? (($employee->blood_type == 'B') ? 'selected' : '' ) : '')}}>B</option>
                                            <option value="AB" value="A" {{(!empty($employee) ? (($employee->blood_type == 'AB') ? 'selected' : '' ) : '')}}>AB</option>
                                            <option value="O" value="A" {{(!empty($employee) ? (($employee->blood_type == 'O') ? 'selected' : '' ) : '')}}>O</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="">Agama / <i>Religion</i> *</label>
                                        <select class="js-example-basic-single form-control religion" style="width: 100%;" name="religion_id" data-placeholder="Agama/Religion...">
                                            <option value=""></option>
                                            @foreach ($religions as $item)
                                            <option {{(!empty($employee) ? (($employee->religion_id == $item->id) ? 'selected' : '' ) : '')}} value="{{ $item->id }}">{{ $item->religion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Email *</label>
                                        <input type="text" class="form-control email" name="email" value="{{Auth::user()->email }}" placeholder="Email...">
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Telephone *</label>
                                        <input type="text" class="form-control phone" name="phone" value="{{Auth::user()->phone }}" placeholder="Telephone...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-lg-3">
                            <h5>Kewarganegaraan / <i>Nationality</i></h5>
                        </div>
                        <div class="col-lg-9">
                            <div class="form-group">
                                <label for="" class="form-label">Kewarganegaraan / <i>Nationality</i> *</label>
                                <select class="js-example-basic-single form-control nationality" style="width: 100%;" name="nationality_id" data-placeholder="Kewarganegaraan/Nationality...">
                                    <option value=""></option>
                                    @foreach ($nationalities as $item)
                                    <option {{(!empty($employee) ? (($employee->nationality_id == $item->id) ? 'selected' : '' ) : '')}} value="{{ $item->id }}">{{ $item->nationality }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-lg-3">
                            <h5>Alamat Sesuai KTP / <i>Identity Address</i></h5>
                        </div>
                        <div class="col-lg-9">
                            <div class="row">

                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Alamat Sesuai KTP / <i>Identity Address</i> *</label>
                                        <textarea name="identity_address" class="form-control identity_address" placeholder="Alamat Sesuai KTP/Identity Address">{{!empty($employee) ? $employee->identity_address : ''}}</textarea>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Provinsi / <i>Province</i> *</label>
                                        <select class="js-example-basic-single form-control identity_province" style="width: 100%;" name="province_id" data-placeholder="Provinsi/Province...">
                                            <option value=""></option>
                                            @foreach ($provinces as $item)
                                            <option {{(!empty($employee) ? (($employee->province_id == $item->id) ? 'selected' : '' ) : '')}} value="{{ $item->id }}">{{ $item->province }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Kota / <i>City</i> *</label>
                                        <select class="js-example-basic-single form-control identity_city" style="width: 100%;" name="city_id" data-placeholder="Kota/City...">
                                            <option value=""></option>
                                            @foreach ($cities as $item)
                                            <option {{(!empty($employee) ? (($employee->city_id == $item->id) ? 'selected' : '' ) : '')}} value="{{ $item->id }}">{{ $item->city }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-lg-3">
                            <h5>Alamat Sekarang / <i>Current Address</i></h5>
                        </div>
                        <div class="col-lg-9">
                            <div class="row">
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Alamat Sekarang / <i>Current Address</i> *</label>
                                        <textarea name="temporary_address" class="form-control current_address" placeholder="Alamat Sekarang/Current Address">{{!empty($employee) ? $employee->temporary_address : ''}}</textarea>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Provinsi / <i>Province</i> *</label>
                                        <select class="js-example-basic-single form-control current_province" style="width: 100%;" name="province_id_current" data-placeholder="Kota/Province...">
                                            <option value=""></option>
                                            @foreach ($provinces as $item)
                                            <option {{(!empty($employee) ? (($employee->province_id_current == $item->id) ? 'selected' : '' ) : '')}} value="{{ $item->id }}">{{ $item->province }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Kota / <i>City</i> *</label>
                                        <select class="js-example-basic-single form-control current_city" style="width: 100%;" name="city_id_current" data-placeholder="Kota/City...">
                                            <option value=""></option>
                                            @foreach ($cities as $item)
                                            <option {{(!empty($employee) ? (($employee->city_id_current == $item->id) ? 'selected' : '' ) : '')}} value="{{ $item->id }}">{{ $item->city }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-5">
                <button type="button" class="btn btn-primary" onclick="savePersonal()" value="">Tambahkan</button>
                <button type="button" class="btn" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div> <!-- modal-bialog .// -->
</div> <!-- modal.// -->


<!-- photo -->
<div id="modal_photo" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <!-- <div class="modal-header p-5 bg-danger">
                    <h5 class="modal-title">Data Pendidikan / <i>Education</i></h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div> -->
            <div class="modal-body">
                <form id="frm-addphoto" class="form-horizontal form-label-left">
                    @csrf
                    <input type="hidden" name="nik" id="p_nik" value="{{!empty($employee) ? $employee->nik : ''}}">
                    <div class="text-center">
                        <img src="" class="file-preview-image mb-3" id="blah" width="300">
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Upload Photo</label>
                        <input type="file" class="form-control" onchange="readURL(this);" id="image" name="image" accept="image/png, image/jpeg">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" onclick="savePhoto()" value="">Upload</button>
                <button type="button" class="btn" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- education -->
<div id="modal_education" class="modal modal-right fade" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header  p-5 bg-danger">
                <h5 class="modal-title">Data Pendidikan / <i>Education</i></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-5">
                <form id="frm-addeducation" data-parsley-validate class="form-horizontal form-label-left">
                    @csrf
                    <div class="row">
                        <div class="col-lg-3">
                            <h5>Data Pendidikan / <i>Education</i></h5>
                        </div>
                        <div class="col-lg-9">
                            <div class="row">
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <input type="hidden" class="id" name="id">
                                        <input type="hidden" class="employee_code" name="employee_code" value="{{!empty($employee) ? $employee->nik : ''}}">
                                        <label for="" class="form-label">Tingkat / <i>Grade</i> *</label>
                                        <select class="js-example-basic-single form-control grade" style="width: 100%;" name="education_id" data-placeholder="Tingkat/Grade...">
                                            <option value=""></option>
                                            @foreach ($educations as $item)
                                            <option {{ old('city_id_current') == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->education }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Lulusan / <i>Graduate</i> *</label>
                                        <input type="text" name="graduate" class="form-control graduate" placeholder="Nama Pendidikan/Graduate...">
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Jurusan / <i>Major</i> *</label>
                                        <input type="text" name="major" class="form-control major" placeholder="Jurusan/Major...">
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Alamat / <i>Address</i> *</label>
                                        <input type="text" name="address" class="form-control address" placeholder="Alamat/Address...">
                                    </div>
                                </div>

                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Tanggal Masuk / <i>Entry Date</i> *</label>
                                        <input type="date" name="start_date" class="form-control start_date" placeholder="Tanggal Masuk/Entry Date...">
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Tanggal Lulus / <i>Graduate Date</i> *</label>
                                        <input type="date" name="end_date" class="form-control end_date" placeholder="Tanggal Lulus/Graduate Date...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-5">
                <button type="button" class="btn btn-primary saveEducation" value="">Tambahkan</button>
                <button type="button" class="btn" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>


<!-- language -->
<div id="modal_language" class="modal modal-right fade" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header  p-5 bg-danger">
                <h5 class="modal-title">Bahasa / <i>Language Know</i></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-5">
                <form id="frm-addlanguage" data-parsley-validate class="form-horizontal form-label-left">
                    @csrf
                    <div class="row">
                        <div class="col-lg-3">
                            <h5>Bahasa / <i>Language Know</i></h5>
                        </div>
                        <div class="col-lg-9">
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Bahasa / <i>Language</i> *</label>
                                <input type="hidden" class="emp_lang_id" name="id">
                                <input type="hidden" class="employee_code" name="employee_code" value="{{!empty($employee) ? $employee->nik : ''}}">
                                <select class="js-example-basic-single form-control language" style="width: 100%;" name="language_id" data-placeholder="Bahasa/Language...">
                                    <option value=""></option>
                                    @foreach ($languages as $item)
                                    <option {{ old('language_id') == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->language }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Membaca / <i>Reading</i> *</label>
                                <select class="js-example-basic-single form-control reading" style="width: 100%;" name="reading" data-placeholder="Membaca/Reading...">
                                    <option value=""></option>
                                    <option value="Good">Baik (Good)</option>
                                    <option value="Enough">Cukup (Enough)</option>
                                    <option value="Bad">Buruk (Bad)</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Menulis / <i>Writing</i> *</label>
                                <select class="js-example-basic-single form-control writing" style="width: 100%;" name="writing" data-placeholder="Menulis/Writing...">
                                    <option value=""></option>
                                    <option value="Good">Baik (Good)</option>
                                    <option value="Enough">Cukup (Enough)</option>
                                    <option value="Bad">Buruk (Bad)</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Berbicara / <i>Speaking</i> *</label>
                                <select class="js-example-basic-single form-control speaking" style="width: 100%;" name="speaking" data-placeholder="Berbicara/Speaking...">
                                    <option value=""></option>
                                    <option value="Good">Baik (Good)</option>
                                    <option value="Enough">Cukup (Enough)</option>
                                    <option value="Bad">Buruk (Bad)</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Mendengar / <i>Listening</i> *</label>
                                <select class="js-example-basic-single form-control listening" style="width: 100%;" name="listening" data-placeholder="Mendengar/Listening...">
                                    <option value=""></option>
                                    <option value="Good">Baik (Good)</option>
                                    <option value="Enough">Cukup (Enough)</option>
                                    <option value="Bad">Buruk (Bad)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-5">
                <button type="button" class="btn btn-primary saveLanguage" value="">Tambahkan</button>
                <button type="button" class="btn" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div> <!-- modal-bialog .// -->
</div> <!-- modal.// -->

<!-- experience modal  -->
<div id="modal_experience" class="modal modal-right fade" role="dialog">
    <div class="modal-dialog modal-xl role=" document">
        <div class="modal-content">
            <div class="modal-header  p-5 bg-danger">
                <h5 class="modal-title">Pengalaman Kerja / <i>Working Experience</i></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-5">
                <form id="frm-addexperience" data-parsley-validate class="form-horizontal form-label-left">
                    @csrf
                    <input type="hidden" class="exp_id" name="id">
                    <input type="hidden" class="employee_code" name="employee_code" value="{{!empty($employee) ? $employee->nik : ''}}">
                    <div class="row">
                        <div class="col-lg-3">
                            <h5>Pengalaman Kerja / <i>Working Experience</i></h5>
                        </div>
                        <div class="col-lg-9">
                            <div class="row">
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Nama Perusahaan / <i>Company Name</i> *</label>
                                        <input type="text" class="form-control company_name" placeholder="Nama Perusahaan/Company Name..." name="company" required>
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Alamat / <i>Address</i> *</label>
                                        <input type="text" class="form-control exp_address" placeholder="Alamat/Address..." name="address" required>
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Jabatan / <i>Position</i> *</label>
                                        <input type="text" class="form-control position" placeholder="Jabatan/Position..." name="job_title" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Tanggal Mulai / <i>Start Date</i> *</label>
                                        <input type="date" class="form-control exp_start_date" placeholder="Tanggal Mulai/Start Date..." name="start_date" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Tanggal Selesai / <i>End Date</i> *</label>
                                        <input type="date" class="form-control exp_end_date" placeholder="Tanggal Selesai/End Date..." name="end_date" required>
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Gaji / <i>Salary</i> *</label>
                                        <input type="text" class="form-control salary" placeholder="Gaji/Salary..." name="salary" required>
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Deskripsi Pekerjaan / <i>Job Description</i> *</label>
                                        <textarea name="job_desc" class="form-control job_desc" placeholder="Deskripsi Pekerjaan/Job Description..." id=""></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12 mb-2">
                                    <div class="form-group">
                                        <label for="" class="form-label">Alasan Berhenti / <i>Reason of Leaving</i> *</label>
                                        <input type="text" name="reason" class="form-control reason" placeholder="Alasan Berhenti/Reason of Leaving...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-5">
                <button type="button" class="btn btn-primary saveExperience" value="">Tambahkan</button>
                <button type="button" class="btn" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div> <!-- modal-bialog .// -->
</div> <!-- modal.// -->


<!-- family -->
<div id="modal_family" class="modal modal-right fade" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header p-5 bg-danger">
                <h5 class="modal-title">Keluarga / <i>Family</i></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-5">
                <form id="frm-addfamily" data-parsley-validate class="form-horizontal form-label-left">
                    @csrf
                    <div class="row">
                        <div class="col-lg-3">
                            <h5>Keluarga / <i>Family</i></h5>
                        </div>
                        <div class="col-lg-9">
                            <div class="form-group mb-3">
                                <input type="hidden" class="emp_family_id" name="id">
                                <input type="hidden" class="employee_code" name="employee_code" value="{{!empty($employee) ? $employee->nik : ''}}">
                                <label for="" class="form-label">Susunan Keluarga / <i>Family Hierarcy</i> *</label>
                                <select class="js-example-basic-single form-control relationship_id" style="width: 100%;" name="relationship_id" data-placeholder="Susunan Keluarga/Family Hierarcy...">
                                    <option value=""></option>
                                    @foreach ($relationships as $item)
                                    <option {{ old('relationship_id') == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->relationship }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Nama Lengkap / <i>Full Name</i> *</label>
                                <input type="text" class="form-control name" placeholder="Nama Lengkap/Full Name..." name="name">
                            </div>
                            <div class="form-group mb-3">
                                <label for="" class="">Jenis Kelamin / <i>Gender</i> *</label>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="custom-control custom-radio radio-inline">
                                            <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="optionsRadiosFamily1" value="M" name="gender">
                                            <label for="optionsRadiosFamily1" class="custom-control-label">Laki-laki (Male)</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="custom-control custom-radio radio-inline">
                                            <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="optionsRadiosFamily2" value="F" name="gender">
                                            <label for="optionsRadiosFamily2" class="custom-control-label">Perempuan (Female)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Tanggal Lahir / <i>Birth Date</i> *</label>
                                <input type="date" class="form-control relation_birth_date" placeholder="Tanggal Lahir/Birth Date..." name="birth_date">
                            </div>
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Pendidikan / <i>Education</i> *</label>
                                <input type="text" class="form-control relation_education" placeholder="Pendidikan/Education..." name="education">
                            </div>
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Pekerjaan / <i>Occupation</i> *</label>
                                <input type="text" class="form-control occupation" placeholder="Pekerjaan/Occupation..." name="occupation">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-5">
                <button type="button" class="btn btn-primary saveFamily" value="">Tambahkan</button>
                <button type="button" class="btn" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div> <!-- modal-bialog .// -->
</div> <!-- modal.// -->

<!-- family -->
<div id="modal_emergency" class="modal modal-right fade" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header p-5 bg-danger">
                <h5 class="modal-title">Kontak Darurat / <i>Emergency Call</i></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-5">
                <form id="frm-addemergency" data-parsley-validate class="form-horizontal form-label-left">
                    @csrf
                    <div class="row">
                        <div class="col-lg-3">
                            <h5>Kontak Darurat / <i>Emergency Call</i></h5>
                        </div>
                        <div class="col-lg-9">
                            <div class="form-group mb-2">
                                <input type="hidden" class="emg_family_id" name="id">
                                <input type="hidden" class="employee_code" name="employee_code" value="{{!empty($employee) ? $employee->nik : ''}}">
                                <label for="" class="form-label">Susunan Keluarga / <i>Family Hierarcy</i> *</label>
                                <select class="js-example-basic-single form-control emg_family_hierarcy" style="width: 100%;" name="relationship_id" data-placeholder="Susunan Keluarga/Family Hierarcy...">
                                    <option value=""></option>
                                    @foreach ($relationships as $item)
                                    <option {{ old('relationship_id') == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->relationship }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label for="" class="form-label">Nama Lengkap / <i>Full Name</i> *</label>
                                <input type="text" class="form-control emg_family_name" placeholder="Nama Lengkap/Full Name..." name="name">
                            </div>
                            <div class="form-group mb-2">
                                <label for="" class="form-label">Alamat / <i>Address</i> *</label>
                                <input type="text" class="form-control emg_family_address" placeholder="Alamat/Address..." name="address">
                            </div>
                            <div class="form-group mb-2">
                                <label for="" class="form-label">Telepon / <i>Mobile Phone</i> *</label>
                                <input type="" class="form-control emg_family_phone" placeholder="Telepon/Phone Number..." name="phone">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-5">
                <button type="button" class="btn btn-primary saveEmergency" value="">Tambahkan</button>
                <button type="button" class="btn" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div> <!-- modal-bialog .// -->
</div> <!-- modal.// -->
@endif
@endsection

@push('js')
<script type="text/javascript">
    let i_education = 0;
    let i_language = 0;
    let i_experience = 0;
    let i_family = 0;
    let i_emergency = 0;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function() {
        var collapsedGroups = {};

        var table = $('#dtActivity').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: "{{ route('getactivity') }}",
                type: 'GET',
            },
            columns: [{
                    className: "text-center",
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    className: "text-center",
                    name: 'action',
                    data: 'action'
                },
                {
                    className: "text-left",
                    data: 'lvl_nama',
                    name: 'lvl_nama'
                },
                {
                    className: "text-center",
                    data: 'tgl_mulai',
                    name: 'tgl_mulai'
                },
                {
                    className: "text-center",
                    data: 'tgl_selesai',
                    name: 'tgl_selesai'
                },
                {
                    className: "text-left",
                    data: 'keterangan',
                    name: 'keterangan'
                },
            ]
        });


        var table = $('#dtMt').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: "{{ route('getmttest') }}",
                type: 'GET',
            },
            columns: [{
                    className: "text-center",
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    className: "text-center",
                    name: 'action',
                    data: 'action'
                },
                {
                    className: "text-left",
                    data: 'category',
                    name: 'category'
                },
                {
                    className: "text-center",
                    data: 'tgl_mulai',
                    name: 'tgl_mulai'
                },
                {
                    className: "text-center",
                    data: 'tgl_selesai',
                    name: 'tgl_selesai'
                },
                {
                    className: "text-center",
                    data: 'pilgan',
                    name: 'pilgan'
                },
                {
                    className: "text-center",
                    data: 'esay',
                    name: 'esay'
                },
                {
                    className: "text-center",
                    data: 'status',
                    name: 'status'
                },
            ],
        });

        var table = $('#dtEvaluation').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: "{{ route('report') }}",
                type: 'GET',
            },
            columns: [{
                    className: "text-center",
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    className: "text-center",
                    name: 'action',
                    data: 'action'
                },
                {
                    className: "text-center",
                    data: 'category',
                    name: 'category'
                },
                {
                    className: "text-center",
                    data: 'trainer',
                    name: 'trainer'
                },                
                {
                    className: "text-center",
                    data: 'date',
                    name: 'date'
                },                
            ]
        });


        var table = $('#dtEvTrainer').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: "{{ route('evtrainer') }}",
                type: 'GET',
            },
            columns: [{
                    className: "text-center",
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    className: "text-center",
                    name: 'action',
                    data: 'action'
                },
                {
                    className: "text-left",
                    data: 'periode',
                    name: 'periode'
                },
                {
                    className: "text-left",
                    data: 'title',
                    name: 'title'
                },
                {
                    className: "text-center",
                    data: 'start',
                    name: 'start'
                },
                {
                    className: "text-center",
                    data: 'end',
                    name: 'end'
                },
                {
                    className: "text-center",
                    data: 'trainer',
                    name: 'trainer'
                },
                {
                    className: "text-center",
                    data: 'category',
                    name: 'category'
                },
                
            ],           
        });

        $('#dtMt tbody').on('click', 'tr.dtrg-start', function() {
            var name = $(this).data('name');
            collapsedGroups[name] = !collapsedGroups[name];
            table.draw(false);
        });

        $('.js-example-basic-single').select2();

        $('.salary').mask('000.000.000.000', {
            reverse: true
        });

        $('.nik').mask('99999999999999999', {
            reverse: true
        });

        $('.npwp').mask('00.000.000.0-000.000');
        $('#customCheckbox4').change(function() {
            if (this.checked) {
                $('#submit').prop('disabled', false);
            } else {
                $('#submit').prop('disabled', true);
            }
        });
    });

    function reloadtable() {
        $('#dtActivity').DataTable().ajax.reload();
    }

    function saveQuestion() {
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ url('question') }}",
            data: $('#frm-addquestion').serialize(),
            success: function(response) {
                if (response.status == 200) {
                    toastr.success(response.message);
                    location.reload();
                } else {
                    toastr.error(response.message);
                    console.log(response.responseJSON);
                }
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });
                }
            }
        });
    }

    function savePersonal() {

        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ url('personal') }}",
            data: $('#frm-addperson').serialize(),
            success: function(response) {
                if (response.status == 200) {
                    toastr.success(response.message);
                    location.reload();
                    // $('#modal_aside_left').modal('hide');
                    // $('#personal-data').show();
                    // $('.add_personal').hide();

                    // $('.id').val(response.data.id);
                    // $('.employee_code').val(response.data.id);

                    // $('#full_name').text(full_name);
                    // $('#nik').text(nik);
                    // $('#npwp').text(npwp);
                    // $('#place_birth').text(place_birth);
                    // $('#phone').text(phone);
                    // $('#gender').text((gender === 'M') ? 'Laki-laki' : 'Perempuan');
                    // $('#religion').text(religion);
                    // $('#height').text(height);
                    // $('#weight').text(weight);
                    // $('#email').text(email);
                    // $('#blood_type').text(blood_type);
                    // $('#merital_status').text(merital_status);
                    // $('#birth_date').text(birth_date);
                    // $('#nationality').text(nationality);
                    // $('#identity_address').text(identity_address);
                    // $('#identity_city').text(identity_city);
                    // $('#identity_province').text(identity_province);
                    // $('#identity_postal_code').text(identity_postal_code);

                    // $('#current_address').text(current_address);
                    // $('#current_city').text(current_city);
                    // $('#current_province').text(current_province);
                    // $('#current_postal_code').text(current_postal_code);

                    // $('.add_education').prop('disabled', false);
                    // $('.add_family').prop('disabled', false);
                    // $('.add_emergency').prop('disabled', false);
                    // $('.add_experience').prop('disabled', false);
                    // $('.add_language').prop('disabled', false);
                    // $('.question').show();
                } else {
                    toastr.error(response.message);
                    // console.log(response.responseJSON);
                }
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });
                }
            }
        });

    }

    function savePhoto() {
        var formData = new FormData();
        let nik = $("#p_nik").val();
        let _token = $('meta[name="csrf-token"]').attr('content');
        var image = $('#image').prop('files')[0];

        formData.append('image', image);
        formData.append('nik', nik);
        console.log(formData);
        // $.ajax({
        //     type: "POST",
        //     contentType: 'multipart/form-data',          
        //     url: "{{ url('photo') }}",
        //     data: formData,
        //     success: function(response) {
        //         if (response.status == 200) {
        //             toastr.success(response.message);
        //             location.reload();                   
        //         } else {
        //             toastr.error(response.message);                   
        //         }
        //     },
        //     error: function(err) {
        //         if (err.status == 422) { // when status code is 422, it's a validation issue
        //             $('#success_message').fadeIn().html(err.responseJSON.message);

        //             $.each(err.responseJSON.errors, function(i, error) {
        //                 $(document).find('[name="' + i + '"]').addClass('is-invalid')

        //             });
        //         }
        //     }
        // });
    }

    // $(document).on('click', '.editPerson', function() {
    //     var id = $(this).val();

    //     var full_name = $('#full_name').text();
    //     var nik = $('#nik').text();
    //     var npwp = $('#npwp').text();
    //     var place_birth = $('#place_birth').text();
    //     var phone = $('#phone').text();
    //     var gender = $('#gender').text();
    //     var religion = $('#religion').text();
    //     var height = $('#height').text();
    //     var weight = $('#weight').text();
    //     var email = $('#email').text();
    //     var blood_type = $('#blood_type').text();
    //     var merital_status = $('#merital_status').text();
    //     var birth_date = $('#birth_date').text();
    //     var nationality = $('#nationality').text();
    //     var identity_address = $('#identity_address').text();
    //     var identity_city = $('#identity_city').text();
    //     $('#identity_province').text();
    //     $('#identity_postal_code').text();
    //     // // console.log(grade);
    //     // $('#modal_education').modal('show');
    //     // $('.id').val(id);
    //     // $('.grade').val(grade).trigger('change');
    //     // $('.graduate').val(graduate);
    //     // $('.major').val(major);
    //     // $('.address').val(address);
    //     // $('.start_date').val(start_date);
    //     // $('.end_date').val(end_date);
    //     // $('.saveEducation').val(id);
    // });



    $(document).on('click', '.saveEducation', function() {
        var id = $(this).val();

        let grade = $(".grade option:selected").text();
        let grade_id = $(".grade option:selected").val();
        let major = $('.major').val();
        let graduate = $('.graduate').val();
        let start_date = $('.start_date').val();
        let end_date = $('.end_date').val();
        let address = $('.address').val();

        $('#education-data').show();
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ url('education') }}",
            data: $('#frm-addeducation').serialize(),
            success: function(response) {
                toastr.success(response.message);
                location.reload();
                // $('#modal_education').modal('hide');

                // if (id !== '') {
                //     $('#grade' + id).text(grade);
                //     $('#graduate' + id).text(graduate);
                //     $('#major' + id).text(major);
                //     $('#address' + id).text(address);
                //     $('#start_date' + id).text(start_date);
                //     $('#end_date' + id).text(end_date);

                //     $('.saveEducation').val('');
                // } else {
                //     $('.education>tbody').append('<tr class="table-row" id="' + response.data.id + '"><td><input type="hidden" id="grade_id' + response.data.id + '" value="' + grade_id + '"><span id="grade' + response.data.id + '">' + grade + '</span></td><td><span id="graduate' + response.data.id + '">' + graduate + '</span></td><td><span id="address' + response.data.id + '">' + address + '</span></td><td><span id="major' + response.data.id + '">' + major + '</span></td><td><span id="start_date' + response.data.id + '">' + start_date + '</span></td><td><span id="end_date' + response.data.id + '">' + end_date + '</span></td><td class="text-center"><button class="btn btn-warning btn-sm editEducation" value="' + response.data.id + '" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteEducation" value="' + response.data.id + '" type="button"><i class="fas fa-trash-alt"></i></button></td></tr>');
                // }
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });

                }
            }
        });

        $(".grade").val('').trigger('change');
        $('.major').val('');
        $('.graduate').val('');
        $('.start_date').val('');
        $('.end_date').val('');
        $('.address').val('');

    });

    $(".education").on("click", ".deleteEducation", function() {
        var id = $(this).val();
        Swal.fire({
            title: 'Anda Yakin ?',
            text: "hapus Data ini !",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete it!'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "{{ route('dashboard.deleteEducation') }}",
                    data: {
                        id: id
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            toastr.success(response.message);
                            location.reload();
                            // $("#" + id).remove();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        toastr.error(errors.message);
                    }
                });
            }
        });

    });

    $(document).on('click', '.editEducation', function() {
        var id = $(this).val();
        var grade = $('#grade_id' + id).val();
        var graduate = $('#graduate' + id).text();
        var major = $('#major' + id).text();
        var address = $('#address' + id).text();
        var start_date = $('#start_date' + id).text();
        var end_date = $('#end_date' + id).text();
        // console.log(grade);
        $('#modal_education').modal('show');
        $('.id').val(id);
        $('.grade').val(grade).trigger('change');
        $('.graduate').val(graduate);
        $('.major').val(major);
        $('.address').val(address);
        $('.start_date').val(start_date);
        $('.end_date').val(end_date);
        $('.saveEducation').val(id);
    });


    // language 
    $(document).on('click', '.saveLanguage', function() {
        var id = $(this).val();

        let language = $(".language option:selected").text();
        let language_id = $(".language option:selected").val();
        let reading = $('.reading').val();
        let writing = $('.writing').val();
        let speaking = $('.speaking').val();
        let listening = $('.listening').val();

        $('#language-data').show();
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ url('language') }}",
            data: $('#frm-addlanguage').serialize(),
            success: function(response) {
                toastr.success(response.message);
                location.reload();
                // $('#modal_language').modal('hide');

                // if (id !== '') {
                //     $('#language' + id).text(language);
                //     $('#reading' + id).text(reading);
                //     $('#writing' + id).text(writing);
                //     $('#speaking' + id).text(speaking);
                //     $('#listening' + id).text(listening);

                //     $('.saveLanguage').val('');
                // } else {
                //     $('.language>tbody').append('<tr class="table-row" id="' + response.data.id + '"><td><input type="hidden" id="language_id' + response.data.id + '" name="employee_languages[' + response.data.id + '][language_id]" value="' + language_id + '"><span id="language' + response.data.id + '">' + language + '</span></td><td><span id="reading' + response.data.id + '">' + reading + '</span></td><td><span id="writing' + response.data.id + '">' + writing + '</span></td><td><span id="speaking' + response.data.id + '">' + speaking + '</span></td><td><span id="listening' + response.data.id + '">' + listening + '</span></td><td class="text-center"><button class="btn btn-warning btn-sm editLanguage" value="' + response.data.id + '" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteLanguage" value="' + response.data.id + '" type="button"><i class="fas fa-trash-alt"></i></button></td></tr>');
                // }
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });

                }
            }
        });

        $(".language").val('').trigger('change');
        $(".reading").val('').trigger('change');
        $(".writing").val('').trigger('change');
        $(".speaking").val('').trigger('change');
        $(".listening").val('').trigger('change');

    });

    $(".language").on("click", ".deleteLanguage", function() {
        var id = $(this).val();
        Swal.fire({
            title: 'Anda Yakin ?',
            text: "hapus Data ini !",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete it!'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "{{ route('dashboard.deleteLanguage') }}",
                    data: {
                        id: id
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            toastr.success(response.message);
                            location.reload();
                            // $("#" + id).remove();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        // console.log(errors.message);
                        toastr.error(errors.message);
                    }
                });
            }
        });
    });

    $(document).on('click', '.editLanguage', function() {
        var id = $(this).val();
        var language = $('#language_id' + id).val();
        var reading = $('#reading' + id).text();
        var writing = $('#writing' + id).text();
        var speaking = $('#speaking' + id).text();
        var listening = $('#listening' + id).text();

        $('#modal_language').modal('show');
        $('.emp_lang_id').val(id);
        $('.language').val(language).trigger('change');
        $('.reading').val(reading).trigger('change');
        $('.writing').val(writing).trigger('change');
        $('.speaking').val(speaking).trigger('change');
        $('.listening').val(listening).trigger('change');

        $('.saveLanguage').val(id);
    });


    // experience 
    $(document).on('click', '.saveExperience', function() {
        var id = $(this).val();

        let company_name = $('.company_name').val();
        let position = $('.position').val();
        let exp_address = $('.exp_address').val();
        let salary = $('.salary').val();
        let exp_start_date = $('.exp_start_date').val();
        let exp_end_date = $('.exp_end_date').val();
        let reason = $('.reason').val();
        let job_desc = $('.job_desc').val();

        $('#experience-data').show();

        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ url('experience') }}",
            data: $('#frm-addexperience').serialize(),
            success: function(response) {
                // console.log(response);
                toastr.success(response.message);
                location.reload();
                // $('#modal_experience').modal('hide');

                // if (id !== '') {
                //     $('#company_name' + id).text(company_name);
                //     $('#position' + id).text(position);
                //     $('#exp_address' + id).text(exp_address);
                //     $('#salary' + id).text(salary);
                //     $('#exp_start_date' + id).text(exp_start_date);
                //     $('#exp_end_date' + id).text(exp_end_date);
                //     $('#reason' + id).text(reason);
                //     $('#job_desc' + id).text(job_desc);

                //     $('.saveFamily').val('');
                // } else {
                //     $('.experience>tbody').append('<tr class="table-row exp' + response.data.id + '"><td class="table-secondary"><strong><u>Nama Perusahaan</u></strong><br><i>Company Name</i></td><td colspan="3"><span id="company_name' + response.data.id + '">' + company_name + '</span></td><td rowspan="6" class="text-center"><button class="btn btn-warning btn-sm editExperience" value="' + response.data.id + '" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteExperience" value="' + response.data.id + '" type="button"><i class="fas fa-trash-alt"></i></button></td></tr><tr class="table-row exp' + response.data.id + '"><td class="table-secondary"><strong><u>Alamat</u></strong><br><i>Address</i></td><td colspan="3"><span id="exp_address' + response.data.id + '">' + exp_address + '</span></td></tr><tr class="table-row exp' + response.data.id + '"><td class="table-secondary"><strong><u>Jabatan</u></strong><br><i>Position</i></td><td><span id="position' + response.data.id + '">' + position + '</span></td><td class="table-secondary"><strong><u>Gaji</u></strong><br><i>Salary</i></td><td><span id="salary' + response.data.id + '">' + salary + '</span></td></tr><tr class="table-row exp' + response.data.id + '"><td class="table-secondary"><strong><u>Tanggal Mulai</u></strong><br><i>Start Date</i></td><td><span id="exp_start_date' + response.data.id + '">' + exp_start_date + '</span></td><td class="table-secondary"><strong><u>Tanggal Selesai</u></strong><br><i>End Date</i></td><td><span id="exp_end_date' + response.data.id + '">' + exp_end_date + '</span></td></tr><tr class="table-row exp' + response.data.id + '"><td class="table-secondary"><strong><u>Deskripsi Pekerjaan</u></strong><br><i>Job Description</i></td><td colspan="3"><span id="job_desc' + response.data.id + '">' + job_desc + '</span></td></tr><tr class="table-row exp' + response.data.id + '"><td class="table-secondary"><strong><u>Alasan Berhenti</u></strong><br><i>Reason of Leaving</i></td><td colspan="3"><span id="reason' + response.data.id + '">' + reason + '</span></td></tr><tr class="table-row exp' + response.data.id + '"><td colspan="5"></td></tr>');
                // }
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });

                }
            }
        });

        $('.company_name').val('');
        $('.position').val('');
        $('.exp_address').val('');
        $('.salary').val('');
        $('.exp_start_date').val('');
        $('.exp_end_date').val('');
        $('.reason').val('');
        $('.job_desc').val('');

    });

    $(".experience").on("click", ".deleteExperience", function() {
        // var id = $(this).val();
        // $('.exp' + id).remove();
        var id = $(this).val();
        Swal.fire({
            title: 'Anda Yakin ?',
            text: "hapus Data ini !",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete it!'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "{{ route('dashboard.deleteExperience') }}",
                    data: {
                        id: id
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            toastr.success(response.message);
                            // $('.exp' + id).remove();
                            location.reload();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        // console.log(errors.message);
                        toastr.error(errors.message);
                    }
                });
            }
        });
    });


    $(document).on('click', '.editExperience', function() {
        var id = $(this).val();
        var company_name = $('#company_name' + id).text();
        var exp_address = $('#exp_address' + id).text();
        var position = $('#position' + id).text();
        var exp_start_date = $('#exp_start_date' + id).text();
        var exp_end_date = $('#exp_end_date' + id).text();
        var salary = $('#nom' + id).val();
        var reason = $('#reason' + id).text();
        var job_desc = $('#job_desc' + id).text();

        $('#modal_experience').modal('show');
        $(".company_name").val(company_name);
        $('.position').val(position);
        $('.exp_address').val(exp_address);
        $('.salary').val(salary);
        $('.exp_start_date').val(exp_start_date);
        $('.exp_end_date').val(exp_end_date);
        $('.reason').val(reason);
        $('.job_desc').val(job_desc);
        $('.exp_id').val(id);
        $('.saveExperience').val(id);
    });

    // family 
    $(document).on('click', '.saveFamily', function() {
        var id = $(this).val();

        let family_hierarcy = $(".relationship_id option:selected").text();
        let family_hierarcy_id = $(".relationship_id option:selected").val();
        let family_name = $('.name').val();
        let family_gender = $('input[name="gender"]:checked').val();
        let family_birth_date = $('.relation_birth_date').val();
        let family_education = $('.relation_education').val();
        let family_occupation = $('.occupation').val();

        $('#family-data').show();

        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ url('family') }}",
            data: $('#frm-addfamily').serialize(),
            success: function(response) {
                toastr.success(response.message);
                location.reload();
                // $('#modal_family').modal('hide');

                // if (id !== '') {
                //     $('#hierarcy' + id).text(family_hierarcy);
                //     $('#name' + id).text(family_name);
                //     $('#gender' + id).text(((family_gender === 'M') ? "Laki-laki" : "Perempuan"));
                //     $('#birth_date' + id).text(family_birth_date);
                //     $('#education' + id).text(family_education);
                //     $('#occupation' + id).text(family_occupation);

                //     $('.saveFamily').val('');
                // } else {
                //     $('.family>tbody').append('<tr class="table-row" id="' + response.data.id + '"><td><input type="hidden" id="relationship_id' + response.data.id + '" value="' + family_hierarcy_id + '"><span id="relationship' + response.data.id + '">' + family_hierarcy + '</span></td><td><span id="name' + response.data.id + '">' + family_name + '</span></td><td><span id="birth_date' + response.data.id + '">' + family_birth_date + '</span></td><td><span id="gender' + response.data.id + '">' + ((family_gender === 'M') ? "Laki-laki" : "Perempuan") + '</span></td><td><span id="education' + response.data.id + '">' + family_education + '</span></td><td><span id="occupation' + response.data.id + '">' + family_occupation + '</span></td><td class="text-center"><button class="btn btn-warning btn-sm editFamily" value="' + response.data.id + '" type="button"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteFamily" type="button" value="' + response.data.id + '"><i class="fas fa-trash-alt"></i></button></td></tr>');
                // }
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });

                }
            }
        });

        $(".realtionship").val('').trigger('change');
        $(".gender").val('');
        $(".name").val('');
        $(".birth_date").val('');
        $(".education").val('');
        $(".occupation").val('');

    });

    $(".family").on("click", ".deleteFamily", function() {
        var id = $(this).val();
        Swal.fire({
            title: 'Anda Yakin ?',
            text: "hapus Data ini !",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete it!'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "{{ route('dashboard.deleteFamily') }}",
                    data: {
                        id: id
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            toastr.success(response.message);
                            // $("#" + id).remove();
                            location.reload();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        // console.log(errors.message);
                        toastr.error(errors.message);
                    }
                });
            }
        });
    });

    $(document).on('click', '.editFamily', function() {
        var id = $(this).val();

        var family_hierarcy_id = $('#relationship_id' + id).val();
        let family_name = $('#name' + id).text();
        let family_gender = $('#emp_family_gender' + id).val();
        let family_birth_date = $('#birth_date' + id).text();
        let family_education = $('#education' + id).text();
        let family_occupation = $('#occupation' + id).text();

        $('#modal_family').modal('show');
        $('.relationship_id').val(family_hierarcy_id).trigger('change');
        $('.name').val(family_name);
        $('input[name="gender"]:checked').val(family_gender);
        $('.relation_birth_date').val(family_birth_date);
        $('.relation_education').val(family_education);
        $('.occupation').val(family_occupation);
        $('.emp_family_id').val(id);
        $('.saveFamily').val(id);
    });


    // emergency 
    $(document).on('click', '.saveEmergency', function() {
        var id = $(this).val();

        let emg_family_hierarcy = $(".emg_family_hierarcy option:selected").text();
        let emg_family_hierarcy_id = $(".emg_family_hierarcy option:selected").val();
        let emg_family_name = $('.emg_family_name').val();
        let emg_family_address = $('.emg_family_address').val();
        let emg_family_phone = $('.emg_family_phone').val();

        $('#emergency-data').show();
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ url('emergency') }}",
            data: $('#frm-addemergency').serialize(),
            success: function(response) {
                toastr.success(response.message);
                location.reload();
                // $('#modal_emergency').modal('hide');

                // if (id !== '') {
                //     $('#emg_family_hierarcy' + id).text(emg_family_hierarcy);
                //     $('#emg_family_name' + id).text(emg_family_name);
                //     $('#emg_family_address' + id).text(emg_family_address);
                //     $('#emg_family_phone' + id).text(emg_family_phone);

                //     $('.saveEmergency').val('');
                // } else {
                //     $('.emergency>tbody').append('<tr class="table-row" class="table-row" id="' + response.data.id + '"><td><input type="hidden" id="emg_family_hierarcy_id' + response.data.id + '" name="employee_emergency_calls[' + response.data.id + '][relationship_id]" value="' + emg_family_hierarcy_id + '"><span id="emg_family_hierarcy' + response.data.id + '">' + emg_family_hierarcy + '</span></td><td><span id="emg_family_name' + response.data.id + '">' + emg_family_name + '</span></td><td><span id="emg_family_address' + response.data.id + '">' + emg_family_address + '</span></td><td><span id="emg_family_phone' + response.data.id + '">' + emg_family_phone + '</span></td><td class="text-center"><button class="btn btn-warning btn-sm editEmergency" type="button" value="' + response.data.id + '"><i class="fas fa-pencil-alt"></i></button> <button class="btn btn-danger btn-sm deleteEmergency" type="button" value="' + response.data.id + '"><i class="fas fa-trash-alt"></i></button></td></tr>');
                // }
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });

                }
            }
        });

        $(".emg_family_hierarcy").val('').trigger('change');
        $(".emg_family_name").val('');
        $(".emg_family_address").val('');
        $(".emg_family_phone").val('');

        // i_emergency++;
    });

    $(".emergency").on("click", ".deleteEmergency", function() {
        var id = $(this).val();
        Swal.fire({
            title: 'Anda Yakin ?',
            text: "hapus Data ini !",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete it!'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "{{ route('dashboard.deleteEmergancy') }}",
                    data: {
                        id: id
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            toastr.success(response.message);
                            // $("#" + id).remove();
                            location.reload();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        // console.log(errors.message);
                        toastr.error(errors.message);
                    }
                });
            }
        });
    });

    $(document).on('click', '.editEmergency', function() {
        var id = $(this).val();

        var emg_family_hierarcy_id = $('#emg_family_hierarcy_id' + id).val();
        let emg_family_name = $('#emg_family_name' + id).text();
        let emg_family_address = $('#emg_family_address' + id).text();
        let emg_family_phone = $('#emg_family_phone' + id).text();
        // console.log(emg_family_hierarcy_id);
        $('#modal_emergency').modal('show');
        $('.emg_family_hierarcy').val(emg_family_hierarcy_id).trigger('change');
        $('.emg_family_name').val(emg_family_name);
        $('.emg_family_address').val(emg_family_address);
        $('.emg_family_phone').val(emg_family_phone);
        $('.emg_family_id').val(id);
        $('.saveEmergency').val(id);
    });

    $(document).on('click', '.upload', function() {
        $('#modal_photo').modal('show');
        // alert('tes')
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('#blah').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush