@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')

<div class="container-fluid">
    <div class="info-box">
        <span class="info-box-icon bg-danger"><i class="far fa-user"></i></span>
        <div class="info-box-content">
            <h3>{{$data->name}}</h3>
        </div>

    </div>
    <div class="card card-danger card-tabs">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs " id="custom-tabs-two-tab">
                <li class="nav-item"><a class="nav-link active" href="#application" data-toggle="tab">Application Form</a></li>
                <li class="nav-item"><a class="nav-link" href="#psikotest" data-toggle="tab">Psikotest</a></li>
                <li class="nav-item"><a class="nav-link" href="#interview" data-toggle="tab">Review Interview</a></li>
                @if($data->management_train == 't')
                <li class="nav-item"><a class="nav-link" href="#mt-test" data-toggle="tab">Management Train</a></li>
                @endif
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <div class="tab-pane active" id="application">
                    <a class="btn btn-danger btn-sm btnPdf" type="button" href="javascript:void(0)" ><i class="fas fa-file-pdf"></i> Download File
                    </a>
                    <br>
                    <br>
                    <p class="lead mb-0">DATA PRIBADI / <i>PERSONAL INFORMATION</i></p>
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
                                        <span id="full_name">{{empty($employee) ? '-' : $employee->full_name}}</span>
                                    </td>

                                    <td class="table-secondary">
                                        <u><strong>Golongan Darah</strong></u>
                                        <br>
                                        <i>Blood Type</i>
                                    </td>
                                    <td>
                                        <span id="blood_type">{{empty($employee) ? '-' : $employee->blood_type}}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>No. KTP</strong></u>
                                        <br>
                                        <i>Identity Number</i>
                                    </td>
                                    <td>
                                        <span id="nik">{{empty($employee) ? '-' : $employee->nik}}</span>
                                    </td>

                                    <td class="table-secondary">
                                        <u><strong>No. NPWP</strong></u>
                                        <br>
                                        <i>Tax Number</i>
                                    </td>
                                    <td>
                                        <span id="npwp">{{empty($employee) ? '-' : $employee->npwp}}</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>Jenis Kelamin</strong></u>
                                        <br>
                                        <i>Gender</i>
                                    </td>
                                    <td>
                                        <span id="gender">{{empty($employee) ? '-' : UserHelper::get_gender_employee($employee->gender)}}</span>
                                    </td>

                                    <td class="table-secondary">
                                        <u><strong>No. Telepon</strong></u>
                                        <br>
                                        <i>Mobile Phone</i>
                                    </td>
                                    <td>
                                        <span id="phone">{{empty($employee) ? '-' : $employee->phone}}</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>Tempat Lahir</strong></u>
                                        <br>
                                        <i>Place of Birth</i>
                                    </td>
                                    <td>
                                        <span id="place_birth">{{empty($employee) ? '-' : $employee->place_birth}}</span>
                                    </td>

                                    <td class="table-secondary">
                                        <u><strong>Status Pernikahan</strong></u>
                                        <br>
                                        <i>Merital Status</i>
                                    </td>
                                    <td>
                                        <span id="merital_status">{{empty($employee) ? '-' : $employee->merital_status}}</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>Tanggal Lahir</strong></u>
                                        <br>
                                        <i>Date of Birth</i>
                                    </td>
                                    <td>
                                        <span id="birth_date">{{empty($employee) ? '-' : date('d F Y', strtotime($employee->birth_date))}}</span>
                                    </td>

                                    <td class="table-secondary">
                                        <u><strong>Agama</strong></u>
                                        <br>
                                        <i>Religion</i>
                                    </td>
                                    <td>
                                        <span id="religion">{{empty($employee) ? '-' : $employee->religion->religion}}</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>Tinggi Badan</strong></u>
                                        <br>
                                        <i>Height</i>
                                    </td>
                                    <td>
                                        <span id="height">{{empty($employee) ? '-' : $employee->height}} </span>cm
                                    </td>

                                    <td class="table-secondary">
                                        <u><strong>Kewarganegaraan</strong></u>
                                        <br>
                                        <i>Nationality</i>
                                    </td>
                                    <td>
                                        <span id="nationality">{{empty($employee) ? '-' : $employee->nationality->nationality}}</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="table-secondary">
                                        <u><strong>Surat Elektronik</strong></u>
                                        <br>
                                        <i>Email</i>
                                    </td>
                                    <td>
                                        <span id="email">{{empty($employee) ? '-' : $employee->email}}</span>
                                    </td>

                                    <td class="table-secondary">
                                        <u><strong>Berat Badan</strong></u>
                                        <br>
                                        <i>Weight</i>
                                    </td>
                                    <td>
                                        <span id="weight">{{empty($employee) ? '-' : $employee->weight}} </span> kg
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <p class="lead mb-0">DOMISILI / <i>DOMICILIE</i></p>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Alamat sesuai KTP</strong></u>
                                    <br>
                                    <i>Identity Address</i>
                                </td>
                                <td colspan="5">
                                    <span id="identity_address">{{empty($employee) ? '-' : $employee->identity_address}}</span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Kota</strong></u>
                                    <br>
                                    <i>City</i>
                                </td>
                                <td>
                                    <span id="identity_city">{{empty($employee) ? '-' : $employee->city->city}}</span>
                                </td>
                                <td class="table-secondary">
                                    <u><strong>Provinsi</strong></u>
                                    <br>
                                    <i>Province</i>
                                </td>
                                <td>
                                    <span id="identity_province">{{empty($employee) ? '-' : $employee->province->province}}</span>
                                </td>
                                <td class="table-secondary">
                                    <u><strong>Kode Pos</strong></u>
                                    <br>
                                    <i>Zip Code</i>
                                </td>
                                <td>
                                    <span id="identity_postal_code"> {{empty($employee) ? '-' : $employee->city->postal_code}}</span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Alamat Saat Ini</strong></u>
                                    <br>
                                    <i>Current Address</i>
                                </td>
                                <td colspan="5">
                                    <span id="current_address">{{empty($employee) ? '-' : $employee->temporary_address}}</span>
                                </td>
                            </tr>

                            <tr>
                                <td class="table-secondary">
                                    <u><strong>Kota</strong></u>
                                    <br>
                                    <i>City</i>
                                </td>
                                <td>
                                    <span id="current_city">{{empty($employee) ? '-' : $employee->currentCity->city}}</span>
                                </td>
                                <td class="table-secondary">
                                    <u><strong>Provinsi</strong></u>
                                    <br>
                                    <i>Province</i>
                                </td>
                                <td>
                                    <span id="current_province">{{empty($employee) ? '-' : $employee->currentProvince->province}}</span>
                                </td>
                                <td class="table-secondary">
                                    <u><strong>Kode Pos</strong></u>
                                    <br>
                                    <i>Zip Code</i>
                                </td>
                                <td>
                                    <span id="current_postal_code">{{empty($employee) ? '-' : $employee->currentCity->postal_code}}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <br>
                    <p class="lead mb-0">PENDIDIKAN / <i>EDUCATION</i></p>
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
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($employee->employee_educations)) {
                                    foreach ($employee->employee_educations as $rowEducation) { ?>
                                        <tr class="table-row">
                                            <td><span>{{$rowEducation->education->education}}</span></td>
                                            <td><span>{{$rowEducation->graduate}}</span></td>
                                            <td><span>{{$rowEducation->location}}</span></td>
                                            <td><span>{{$rowEducation->major}}</span></td>
                                            <td><span>{{date('d F Y', strtotime($rowEducation->start_date))}}</span></td>
                                            <td><span>{{date('d F Y', strtotime($rowEducation->end_date))}}</span></td>
                                        </tr>
                                    <?php
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Data Null</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <p class="lead mb-0">BAHASA / <i>LANGUAGE KNOW</i></p>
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
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($employee->employee_languages)) {
                                    foreach ($employee->employee_languages as $rowLanguage) {  ?>
                                        <tr class="table-row">
                                            <td>{{$rowLanguage->language->language}}</td>
                                            <td class="text-center">{{$rowLanguage->reading}}</td>
                                            <td class="text-center">{{$rowLanguage->writing}}</td>
                                            <td class="text-center">{{$rowLanguage->speaking}}</td>
                                            <td class="text-center">{{$rowLanguage->listening}}</td>
                                        </tr>
                                    <?php
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Data Null</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <p class="lead mb-0">KELUARGA / <i>FAMILY</i></p>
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
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($employee->employee_relations)) {
                                    foreach ($employee->employee_relations as $rowRelation) {  ?>
                                        <tr class="table-row">
                                            <td>{{$rowRelation->relationship->relationship}}</td>
                                            <td>{{$rowRelation->name}}</td>
                                            <td>{{date('d F Y', strtotime($rowRelation->birth_date))}}</td>
                                            <td>{{UserHelper::get_gender_employee($rowRelation->gender)}}</td>
                                            <td>{{$rowRelation->education}}</td>
                                            <td>{{$rowRelation->occupation}}</td>
                                        </tr>
                                    <?php
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Data Null</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <p class="lead mb-0">KONTAK DARURAT / <i>EMERGENCY CALL</i></p>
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

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($employee->employee_emergency_calls)) {
                                    foreach ($employee->employee_emergency_calls as $rowRelation) {  ?>
                                        <tr class="table-row">
                                            <td>{{$rowRelation->relationship->relationship}}</td>
                                            <td>{{$rowRelation->name}}</td>
                                            <td>{{$rowRelation->address}}</td>
                                            <td>{{$rowRelation->phone}}</td>
                                        </tr>
                                    <?php
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Data Null</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <p class="lead mb-0">PENGALAMAN KERJA / <i>WORKING EXPERIENCES</i></p>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <?php
                                if (!empty($employee->employee_experiences)) {
                                    foreach ($employee->employee_experiences as $rowExperience) {  ?>
                                        <tr class="table-row">
                                            <td class="table-secondary"><strong><u>Nama Perusahaan</u></strong><br><i>Company Name</i></td>
                                            <td colspan="3"><span id="company_name">{{$rowExperience->company}} </span></td>
                                        </tr>
                                        <tr class="table-row">
                                            <td class="table-secondary"><strong><u>Alamat</u></strong><br><i>Address</i></td>
                                            <td colspan="3"><span id="exp_address">{{$rowExperience->address}} </span></td>
                                        </tr>
                                        <tr class="table-row">
                                            <td class="table-secondary"><strong><u>Jabatan</u></strong><br><i>Position</i></td>
                                            <td><span id="position">{{$rowExperience->job_title}} </span></td>
                                            <td class="table-secondary"><strong><u>Gaji</u></strong><br><i>Salary</i></td>
                                            <td><span id="salary">@currency($rowExperience->salary) </span></td>
                                        </tr>
                                        <tr class="table-row">
                                            <td class="table-secondary"><strong><u>Tanggal Mulai</u></strong><br><i>Start Date</i></td>
                                            <td><span id="exp_start_date">{{date('d F Y', strtotime($rowExperience->start_date))}} </span></td>
                                            <td class="table-secondary"><strong><u>Tanggal Selesai</u></strong><br><i>End Date</i></td>
                                            <td><span id="exp_end_date">{{date('d F Y', strtotime($rowExperience->end_date))}} </span></td>
                                        </tr>
                                        <tr class="table-row">
                                            <td class="table-secondary"><strong><u>Deskripsi Pekerjaan</u></strong><br><i>Job Description</i></td>
                                            <td colspan="3"><span id="job_desc">{{$rowExperience->job_desc}} </span></td>
                                        </tr>
                                        <tr class="table-row">
                                            <td class="table-secondary"><strong><u>Alasan Berhenti</u></strong><br><i>Reason of Leaving</i></td>
                                            <td colspan="3"><span id="reason">{{$rowExperience->reason}} </span></td>
                                        </tr>
                                        <tr class="table-row">
                                            <td colspan="5"></td>
                                        </tr>
                                    <?php
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Data Null</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <p class="lead mb-0">PERNYATAAN / <i>STATEMENT</i></p>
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
                                if (!empty($employee->employee_questions)) {
                                    $no = 1;
                                    foreach ($employee->employee_questions as $rowQuestion) {  ?>
                                        <tr>
                                            <td class="text-center">{{$no}}</td>
                                            <td><strong><u>{{$rowQuestion->question_form->question}}</u></strong>
                                                <br>
                                                <i>{{$rowQuestion->question_form->question_translate}}</i>
                                            </td>
                                            @if($rowQuestion->question_form->bipolar === 't')
                                            <td class="text-center">
                                                @if($rowQuestion->bipolar == 'Y')
                                                <i class="fas fa-check"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($rowQuestion->bipolar == 'N')
                                                <i class="fas fa-check"></i>
                                                @endif
                                            </td>
                                            <td>
                                                {{$rowQuestion->remark}}
                                            </td>
                                            @else
                                            <td colspan="3">
                                                {{$rowQuestion->answer}}
                                            </td>
                                            @endif
                                        </tr>
                                    <?php
                                        $no++;
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Data Null</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane" id="psikotest">


                </div>

                <div class="tab-pane" id="interview">


                </div>

                <div class="tab-pane" id="mt-test">
                    <form class="form-horizontal" id="frm-search">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="" class="form-label">Date</label>
                                    <div class="input-group input-daterange" id="datepicker">
                                        <input type="date" class="form-control form-control-sm  start" name="date_from" placeholder="start date" value="{{date('Y-m-d', strtotime('-1 week'))}}">
                                        <span class="input-group-text form-control-sm ">to</span>
                                        <input type="date" class="form-control form-control-sm  end" name="date_to" placeholder="end date" value="{{date('Y-m-d')}}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="" class="form-label">Category</label>
                                    <select name="category" class="form-control form-control-sm  category" style="width: 100%;" data-placeholder="Category...">
                                        <option value=""></option>
                                        <?php
                                        foreach ($mtCategories as $key => $valCategory) { ?>
                                            <option value="{{$valCategory->id}}">{{$valCategory->name}}</option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-danger btn-sm" type="button" style="margin-top: 32px;" href="javascript:void(0)" onclick="showData()">
                                    Search
                                </button>
                            </div>
                    </form>
                    <div class="table-responsive pl-2 pr-2">
                        <table class="table table-sm table-bordered mtreport">
                            <thead>
                                <tr class="table-secondary">
                                    <th class="text-center">No</th>
                                    <th>Kategori Soal</th>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Nilai Pilihan Ganda</th>
                                    <th class="text-center">Nilai Esay</th>
                                    <th class="text-center">Lulus/Tidak</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (count($mtAnswers)) {
                                    foreach ($mtAnswers as $key => $valAnswer) {
                                        $status = '';
                                        $text = '';

                                        if ($valAnswer->mtAnswer->status == 't') {
                                            $status = 'bg-success';
                                            $text = 'LULUS';
                                        } else if ($valAnswer->mtAnswer->status == 'f') {
                                            $status = 'bg-danger';
                                            $text = 'TIDAK';
                                        } else {
                                            $status = 'bg-secondary';
                                            $text = 'CORRECT';
                                        }
                                ?>

                                        <tr>
                                            <th class="text-center">{{$no}}</th>
                                            <th>{{$valAnswer->group_test->name}}</th>
                                            <th class="text-center">{{$valAnswer->mtAnswer->date_start}}</th>
                                            <th class="text-center">{{($valAnswer->mtAnswer->point * $valAnswer->group_test->bobot_pilihan) / 100}}</th>
                                            <th class="text-center">{{($valAnswer->mtAnswer->esay_point * $valAnswer->group_test->bobot_esay) / 100}}</th>
                                            <th class="text-center"><span class="badge {{$status}}">{{$text}}</span></th>
                                        </tr>

                                        <tr class="table-warning">
                                            <td colspan="6"><strong>Comment Mentor</strong></td>
                                        </tr>
                                        <?php
                                        foreach ($valAnswer->mtAnswer->mtAnswerComment as $key => $value) {
                                            if ($value->user->mentor == 't') {
                                        ?>
                                                <tr class="">
                                                    <td width="15%">{{$value->user->name}}</td>
                                                    <td colspan="2" width="60%"> : <i>{{$value->comment}}</i></td>
                                                    <td class="text-center" colspan="3" width="25%"> {{$value->date_comment}}</td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>

                                        <tr class="table-warning">
                                            <td colspan="6"><strong>Comment HRD</strong></td>
                                        </tr>
                                        <?php
                                        foreach ($valAnswer->mtAnswer->mtAnswerComment as $key => $value) {
                                            if ($value->user->mentor == 'f') {
                                        ?>
                                                <tr class="">
                                                    <td width="15%">{{$value->user->name}}</td>
                                                    <td colspan="2" width="60%"> : <i>{{$value->comment}}</i></td>
                                                    <td class="text-center" width="25%" colspan="3">{{$value->date_comment}}</td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td colspan="6">&nbsp;</td>
                                        </tr>
                                    <?php
                                        $no++;
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Data Kosong</td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modal-pdf">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            @php
            $link = url('/admin/peserta/cetakpdf') . '/' . encrypt($data->id);
            @endphp
            <iframe id="frame_pdf" src="" style="height:700px;width:100%;border:none;" title="Export Pdf"></iframe>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        $('.category').select2({
            allowClear: true
        });

	$('.btnPdf').click(() => {
            $('#frame_pdf').attr('src', "{{ $link }}");
            $('#modal-pdf').modal('show');
        })
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function show_pdf() {
        $('#frame_pdf').attr('src', "{{ $link }}")
        $('#modal-pdf').modal('show');
    }

    function showData() {
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ url('admin/peserta/mtreport') }}",
            data: {
                no_ktp: '<?php echo $data->no_ktp ?>',
                date_from: $('.start').val(),
                date_to: $('.end').val(),
                category: $('.category').val(),
            },
            success: function(response) {
                if (response.data) {
                    $('.mtreport>tbody').html('');
                    let no = 1;
                    
                    if ((response.data).length > 0) {
                        $.each(response.data, (i, val) => {
                        let sts = '';
                        let out = '';

                        if (val.mt_answer.status == 't') {
                            sts = '<span class="badge bg-success">LULUS</span>'
                        } else if (val.mt_answer.status == 'f') {
                            sts = '<span class="badge bg-danger">TIDAK</span>'
                        } else {
                            sts = '<span class="badge bg-secondary">CORRECT</span>'
                        }

                        out += '<tr>';
                        out += '<th class="text-center">' + no + '</th>';
                        out += '<th>' + val.group_test.name + '</th>';
                        out += '<th class="text-center">' + val.mt_answer.date_start + '</th>';
                        out += '<th class="text-center">' + (parseInt(val.mt_answer.point) * parseInt(val.group_test.bobot_pilihan) / 100) + '</th>';
                        out += '<th class="text-center">' + (parseInt(val.mt_answer.esay_point) * parseInt(val.group_test.bobot_esay) / 100) + '</th>';
                        out += '<th class="text-center">' + sts + '</th>';
                        out += '</tr>';

                        out += '<tr class="table-warning"><th colspan="6">Comment Mentor</th></tr>';
                        
                        $.each(val.mt_answer.mt_answer_comment, (idx, valComment) => {
                            if (valComment.user.mentor == 't') {
                               out += '<tr><td width="15%">'+valComment.user.name+'</td><td width="60%" colspan="2"> : <i>'+valComment.comment+'</i></td><td width="25%" colspan="3" class="text-center">'+valComment.date_comment+'</td></tr>';
                            } 
                        });

                        out += '<tr class="table-warning"><th colspan="6">Comment HRD</th></tr>';

                        $.each(val.mt_answer.mt_answer_comment, (idx, valComment) => {
                            if (valComment.user.mentor == 'f') {
                               out += '<tr><td width="15%">'+valComment.user.name+'</td><td width="60%" colspan="2"> : <i>'+valComment.comment+'</i></td><td width="25%" colspan="3" class="text-center">'+valComment.date_comment+'</td></tr>';
                            } 
                        });

                        out += '<tr><td colspan="6">&nbsp;</td></tr>';

                        $('.mtreport>tbody').append(out);

                        no++;
                    });
                    } else {
                       $('.mtreport>tbody').append('<tr><td class="text-center" colspan="6">Data Kosong</td></tr>')
                    }
                }
            },
            error: function(response) {
                var errors = response.responseJSON;
                console.log(errors.message);
                toastr.error(errors.message);
            }
        });
    }
</script>
@endpush