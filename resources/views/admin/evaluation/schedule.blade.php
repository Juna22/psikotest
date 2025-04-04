@php
$oldgroup = old('group_kode');
@endphp

@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')
<div class="container-fluid">
    <form id="frm-data" class="form-horizontal" method="POST" action="{{ $action }}">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i>
                    {{ $head_title }}
                </h3>

                <div class="card-tools">
                    <div class="btn-group">
                        <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/evaluation') }}">
                            &laquo; Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                {!! $method !!}
                @csrf
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">Kode</label>
                            <input type="text" name="code" class="form-control form-control-sm" value="{{$kode}}" readonly>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="form-group">
                            <label for="" class="form-label">Title</label>
                            <input type="text" name="title" class="form-control form-control-sm" placeholder="Title jadwal...">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">Start</label>
                            <input type="date" name="date_start" class="form-control form-control-sm" value="{{date('Y-m-d')}}">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">End</label>
                            <input type="date" name="date_end" class="form-control form-control-sm" value="{{date('Y-m-d', strtotime('+1 week'))}}">
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <label for="" class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control form-control-sm" rows="5" placeholder="Keterangan..."></textarea>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">Kategori MT</label>
                            <select name="mt_category_id" class="form-control form-control-sm slc">
                                <option value=""></option>
                                @foreach($categories as $rowCategory)
                                <option value="{{$rowCategory->id}}">{{$rowCategory->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">Trainer</label>
                            <select name="trainer_id" class="form-control form-control-sm trainer">
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered peserta">
                        <thead>
                            <tr class="text-center table-secondary">
                                <th width="5%">#</th>
                                <th width="40%">Nama Peserta</th>
                                <th width="25%">NIK</th>
                                <th width="30%">Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-success" id="insert" type="button" disabled><i class="fas fa-plus"></i></button>
                                </td>
                                <td>
                                    <select class="form-control form-control-sm item" name="evaluation_schedule_details[0][user_id]" id="select" width="100%" disabled>
                                        <option value=""></option>
                                        <!-- @foreach($users as $idx => $valUser)
                                        <option value="{{$valUser->id}}">{{$valUser->name}}</option>
                                        
                                        @endforeach -->
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm nik" placeholder="NIK..." readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm  email" placeholder="Email..." disabled>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer clearfix">
                {!! $button_aksi !!}
            </div>
        </div>
    </form>
</div>
@endsection


@push('js')
<script>
    let dataUser = [];
    $(document).ready(() => {
        $('.slc').select2({
            placeholder: 'Pilih kategori...'
        }).on('select2:select', (e) => {
            let id = e.params.data.id;
            $.ajax({
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: id
                },
                url: "{{ url('admin/evaluation/gettrainer') }}",
                success: function(response) {
                    if ((response.trainers).length > 0) {
                        $('#insert').prop('disabled', false);
                        $('#select').prop('disabled', false);
                        $('.trainer').html('');
                        $.each(response.trainers, (i, val) => {
                            $('.trainer').append('<option value="' + val.id + '">' + val.name + '</option>')
                        });
                    }

                    if ((response.users).length > 0) {
                        dataUser = response.users;
                        $.each(response.users, (i, val) => {
                            $('.item').append('<option value="' + val.user_id + '">' + val.user_name + '</option>')
                        });

                    }
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });

        });

        $('.trainer').select2();

        $('#select').select2({}).on('select2:select', (e) => {

            let nik = e.params.data.id;

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    id: nik
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ url('admin/mttest/getpesertatest') }}",
                success: function(response) {
                    $('.nik').val(response.user.employee_code);
                    $('.email').val(response.user.email);

                    const indexToDelete = dataUser.findIndex(item => item.user_id === parseInt(nik));
                    if (indexToDelete !== -1) {
                        dataUser.splice(indexToDelete, 1); // Remove the item at that index
                    }

                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });

        });


        let counter = 1;
        $("#insert").on("click", function(e) {
            if (e.originalEvent.defaultPrevented) return;
            e.preventDefault();


            var cols = '';
            cols += '<tr>'
            cols += '<td class="text-center"><button class="btn btn-sm btn-danger" id="del"><i class="fas fa-times"></i></button></td> ';
            cols += '<td><select class="form-control form-control-sm item" width="100%" name="evaluation_schedule_details[' + counter + '][user_id]"><option></option></select></td>';
            cols += '<td><input type="text" class="form-control form-control-sm nik" placeholder="NIK..." readonly></td>';
            cols += '<td><input type="text"  class="form-control form-control-sm email" placeholder="Email..." readonly></td>';
            cols += '</tr>';

            // nambah baris didalam tabel
            $(".peserta>tbody").append(cols);
            $.each(dataUser, (i, val) => {
                $('.item').append('<option value="' + val.user_id + '">' + val.user_name + '</option>')
            });

            $('.item').select2({}).on('select2:select', function(e) {
                var nik = e.params.data.id;
                var tr = $(this).parent().parent();
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: nik
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ url('admin/mttest/getpesertatest') }}",
                    success: function(data) {
                        tr.find('.nik').val(data.user.employee_code);
                        tr.find('.email').val(data.user.email);

                        const indexToDelete = dataUser.findIndex(item => item.user_id === parseInt(nik));
                        if (indexToDelete !== -1) {
                            dataUser.splice(indexToDelete, 1); // Remove the item at that index
                        }
                    }
                });
            });

            counter++;
        });
        $(document).on("click", "#del", function(event) {
            $(this).closest("tr").remove();
            counter -= 1
        });
    });
</script>
@endpush