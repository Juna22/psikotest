@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@include('admin.users.menu')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i>
                        {{ $head_title }}
                    </h3>

                    <div class="card-tools">
                        <div class="btn-group">
                            <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/users') }}">
                                &laquo; Kembali
                            </a>
                        </div>
                    </div>
                </div>
                <form id="frm-data" class="form-horizontal" method="POST" action="{{ $action }}">
                    <div class="card-body">
                        {!! $method !!}
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">Nama</label>
                                    <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" id="name" placeholder="Nama" value="{{ old('name', isset($data->name) ? $data->name : '') }}">
                                    @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="username" name="username" class="form-control form-control-sm @error('username') is-invalid @enderror" id="username" placeholder="Username" value="{{ old('username', isset($data->username) ? $data->username : '') }}" {{ $fl_readonly }}>
                                    @error('username')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="password" class="form-control form-control-sm @error('password') is-invalid @enderror" id="password" placeholder="{{ $lbl_pass }}" value="{{ old('password') }}">
                                        <div class="input-group-append" style="cursor: pointer;" onclick="regenerate()">
                                            <span class="input-group-text"><i class="fas fa-redo text-danger"></i></span>
                                        </div>
                                        @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" class="form-control select2 form-control-sm @error('status') is-invalid @enderror" id="status" style="width: 100%;">
                                        @php
                                        $arr_status = ['' => '...', 'Y' => 'AKTIF', 'N' => 'TIDAK AKTIF'];
                                        if ($arr_status) {
                                        foreach ($arr_status as $sts => $stsval) {
                                        $selected = old('status', isset($data->status) ? $data->status : '') === $sts ? 'selected' : '';
                                        echo '<option value="' . $sts . '" ' . $selected . '>' . $stsval . '</option>';
                                        }
                                        }
                                        @endphp
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="status">Mentor</label>
                                    <select name="mentor" class="form-control mentor form-control-sm @error('mentor') is-invalid @enderror" id="mentor" style="width: 100%;">
                                        @php
                                        $arr_mentor = ['' => '...', 't' => 'Yes', 'f' => 'No'];
                                        if ($arr_mentor) {
                                        foreach ($arr_mentor as $sts => $stsval) {
                                        $selected = old('mentor', isset($data->mentor) ? $data->mentor : '') === $sts ? 'selected' : '';
                                        echo '<option value="' . $sts . '" ' . $selected . '>' . $stsval . '</option>';
                                        }
                                        }
                                        @endphp
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8 question_access">
                                <div class="form-group">
                                    <label for="" class="form-label">Materi Mentor :</label>
                                    <select name="questions_access[]" class="form-control category form-control-sm" data-placeholder="Pilih kategori soal..." multiple>
                                        <option value=""></option>
                                        @php
                                        foreach($question_access as $rowAccess){
                                        echo '<option value="' . $rowAccess->id . '">' . $rowAccess->name . '</option>';
                                        }
                                        @endphp
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="plant">Plant Akses :</label>
                                    @if ($arr_plants)
                                    @php

                                    $data_plants = [];
                                    if (isset($data->plant_akses)) {
                                    foreach ($data->plant_akses as $key) {
                                    $data_plants[] = $key->plant;
                                    }
                                    }
                                    $no = 1;
                                    foreach ($arr_plants as $pl) {
                                    $checked = in_array($pl->plant_code, $data_plants) ? 'checked' : '';
                                    echo "<div class='custom-control custom-checkbox'>
                                        <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='" .
                                                        $pl->plant_code .
                                                        "' name='plant[]' id='plant_" .
                                                        $no .
                                                        "' " .
                                                        $checked .
                                                        ">
                                        <label for='plant_" .
                                                        $no .
                                                        "' class='custom-control-label' style='font-weight: 400 !important;'>" .
                                            $pl->plant_code .
                                            ' - ' .
                                            $pl->plant .
                                            "</label>
                                    </div>";
                                    $no++;
                                    }
                                    @endphp
                                    @endif
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered table-hover table-sm">
                                    <thead>
                                        <tr class="bg-danger">
                                            <th>Akses Menu</th>
                                            <th class="text-center" width="75px">View</th>
                                            <th class="text-center" width="75px">Add</th>
                                            <th class="text-center" width="75px">Edit</th>
                                            <th class="text-center" width="75px">Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{ menu_users($data_menu) }}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer clearfix">
                        {!! $button_aksi !!}
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


@push('js')
<script>
    $(document).ready(function() {

         @if(isset($data->question_access))
        var cbg = "<?php echo $data->question_access ?>";
        var _cbg = cbg.split(',');

        $('.category').select2().val(_cbg).trigger('change');
        @else
        $('.category').select2();

        @endif        $('.mentor').select2();

    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function regenerate() {
        $.ajax({
            type: "POST",
            dataType: "json",
            data: {},
            url: "{{ route('regeneratepass') }}",
            success: function(response) {
                $("#password").val(response.newgen);
            },
            error: function(response) {

            }
        });
    }
</script>
@endpush