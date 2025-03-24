@php
$oldgroup = old('group_kode');
@endphp

@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')
<div class="container-fluid">
<form id="frm-data" class="form-horizontal" method="POST" action="{{ $action }}">
    <div class="row">
        <div class="col-md-8 col-sm-12 col-xs-12">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i>
                        {{ $head_title }}
                    </h3>

                    <!-- <div class="card-tools">
                        <div class="btn-group">
                            <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/mttest') }}">
                                &laquo; Kembali
                            </a>
                        </div>
                    </div> -->
                </div>
               
                    <div class="card-body">
                        {!! $method !!}
                        @csrf
                        <div class="row">
                            <div class="col-md-12">

                                <!-- <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="name">Nama</label>
                                            <div class="input-group mb-3">
                                                <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" id="name" placeholder="Nama" value="{{ old('name', isset($data->user->name) ? $data->user->name : '') }}" readonly required>
                                                <div class="input-group-append" style="cursor: pointer;" onclick="show_peserta('{{ $method }}')">
                                                    <span class="input-group-text"><i class="fas fa-search text-danger"></i></span>
                                                </div>
                                                @error('name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="no_ktp">No. Ktp</label>
                                            <input type="text" name="no_ktp" maxlength="16" class="form-control form-control-sm @error('no_ktp') is-invalid @enderror" id="no_ktp" placeholder="No. Ktp" value="{{ old('no_ktp', isset($data->no_ktp) ? $data->no_ktp : '') }}" readonly onkeyup="hanyanumerik(this.id,this.value);copyvalues('username',this.value);" required>
                                            @error('no_ktp')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="group_kode">Kategori Test</label>
                                            <select name="group_kode" class="form-control select2 form-control-sm @error('group_kode') is-invalid @enderror" id="group_kode" style="width: 100%;" required multiple>
                                                @if (empty($fl_readonly_mulai))
                                                <option value="">...</option>
                                                @endif
                                                @if ($arr_groups)
                                                @php
                                                foreach ($arr_groups as $gr) {
                                                $selected = old('group_kode', isset($data->group_kode) ? $data->group_kode : '') == $gr->id ? 'selected' : '';
                                                echo '<option value="' . $gr->id . '" ' . $selected . '>' . $gr->name . '</option>';
                                                }
                                                @endphp
                                                @endif

                                            </select>
                                        </div>
                                    </div>
                                </div> -->

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="tgl_mulai">Tgl Mulai</label>
                                            <input type="date" name="tgl_mulai" class="form-control form-control-sm @error('tgl_mulai') is-invalid @enderror" id="tgl_mulai" placeholder="Tgl Mulai" value="{{ old('tgl_mulai', isset($data->tgl_mulai) ? $data->tgl_mulai : '') }}" required {{ $fl_readonly_mulai }}>
                                            @error('tgl_mulai')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="jam_mulai">&nbsp;</label>
                                            <input type="time" name="jam_mulai" class="form-control form-control-sm @error('jam_mulai') is-invalid @enderror" id="jam_mulai" placeholder="Jam" value="{{ old('jam_mulai', isset($data->jam_mulai) ? $data->jam_mulai : '') }}" required {{ $fl_readonly_mulai }}>
                                            @error('jam_mulai')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="tgl_selesai">Tgl Selesai</label>
                                            <input type="date" name="tgl_selesai" class="form-control form-control-sm @error('tgl_selesai') is-invalid @enderror" id="tgl_selesai" placeholder="Tgl Selesai" value="{{ old('tgl_selesai', isset($data->tgl_selesai) ? $data->tgl_selesai : '') }}" required>
                                            @error('tgl_selesai')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="jam_selesai">&nbsp;</label>
                                            <input type="time" name="jam_selesai" class="form-control form-control-sm @error('jam_selesai') is-invalid @enderror" id="jam_selesai" placeholder="Jam" value="{{ old('jam_selesai', isset($data->jam_selesai) ? $data->jam_selesai : '') }}" required>
                                            @error('jam_selesai')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <label for="" class="form-label">Daftar Peserta</label>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered peserta">
                                        <thead>
                                            <tr class="table-secondary text-center">
                                                <th width="5%">#</th>
                                                <th width="40%">Nama Peserta</th>
                                                <th width="25%">NIK</th>
                                                <th width="30%">Email</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-success" id="insert" type="button"><i class="fas fa-plus"></i></button>
                                                </td>
                                                <td>
                                                    <select class="form-control form-control-sm" id="select" width="100%">
                                                        <option value=""></option>
                                                        @foreach($users as $idx => $valUser){
                                                        <option value="{{$valUser->id}}">{{$valUser->name}}</option>
                                                        }
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="mt_users[0][no_ktp]" class="form-control form-control-sm nik" placeholder="NIK..." readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control form-control-sm  email" placeholder="Email..." disabled>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="keterangan">Keterangan</label>
                                            <textarea name="keterangan" class="form-control form-control-sm @error('keterangan') is-invalid @enderror" id="keterangan" placeholder="Keterangan" rows="5" required>{{ old('keterangan', isset($data->keterangan) ? $data->keterangan : '') }}</textarea>
                                            @error('keterangan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                    <div class="card-footer clearfix">
                        {!! $button_aksi !!}
                    </div>
               
            </div>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info"></i>
                        Daftar Kategori Soal
                    </h3>
                </div>
                <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr class="table-secondary">
                                <th width="5%" class="text-center">_</th>
                                <th width="95%">Kategori Soal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($arr_groups as $idx => $gr)
                            <tr>
                                <td class="text-center">
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="categories[{{$idx}}][duration]" value="{{$gr->duration}}">
                                        <input type="hidden" name="categories[{{$idx}}][category_id]" value="{{$gr->id}}">
                                        <input type="hidden" name="categories[{{$idx}}][status]" value="0">
                                        <input class="custom-control-input custom-control-input-danger" type="checkbox" name="categories[{{$idx}}][status]" id="customCheckbox{{$idx}}" value="1">
                                        <label for="customCheckbox{{$idx}}" class="custom-control-label">&nbsp;</label>
                                    </div>
                                </td>
                                <td>{{$gr->name}}</td>
                            </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            </div>            
        </div>
    </div>

    <!-- <div class="modal fade modal-form" id="modal-form" data-backdrop="static">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Daftar Peserta Test</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <input type="text" name="txtcari" class="form-control" id="txtcari" placeholder="Search..." onkeypress="get_peserta('{{ $method }}')">
                                    <div class="input-group-append" style="cursor: pointer;" onclick="get_peserta('{{ $method }}')">
                                        <span class="input-group-text"><i class="fas fa-search text-danger"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="isi-modal" style="display:block;max-height:400px;overflow-y:auto;-ms-overflow-style:-ms-autohiding-scrollbar;">
                        <table class="table table-hover table-bordered table-sm" style="width:99%;">
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th>Nama</th>
                                <th class="text-center" width="200px">No. Ktp</th>
                                <th class="text-center" width="150px">ID Karyawan</th>
                                <th width="250px">Email</th>
                                <th class="text-center" width="80px">Plant</th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    </form>
</div>
@endsection


@push('js')
<script>
    $(document).ready(() => {

        $('#select').select2({}).on('select2:select', (e) => {
            let nik = e.params.data.id;

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    id: nik
                },
                url: "{{ url('admin/mttest/getpesertatest') }}",
                success: function(response) {
                    $('.nik').val(response.user.employee_code);
                    $('.email').val(response.user.email);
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

            var cols = '';
            cols += '<tr>'
            cols += '<td class="text-center"><button class="btn btn-sm btn-danger" id="del"><i class="fas fa-times"></i></button></td> ';
            cols += '<td><select class="form-control form-control-sm item" width="100%"><option></option>@foreach($users as $idx => $valUser){<option value="{{$valUser->id}}">{{$valUser->name}}</option>}@endforeach </select></td>';
            cols += '<td><input type="text" name="mt_users[' + counter + '][no_ktp]" class="form-control form-control-sm nik" placeholder="NIK..." readonly></td>';
            cols += '<td><input type="text"  class="form-control form-control-sm email" placeholder="Email..." readonly></td>';
            cols += '</tr>';

            // nambah baris didalam tabel
            $(".peserta>tbody").append(cols);

            $('.item').select2({}).on('select2:select', function(e) {
                var nik = e.params.data.id;
                var tr = $(this).parent().parent();
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: nik
                    },
                    url: "{{ url('admin/mttest/getpesertatest') }}",
                    success: function(data) {
                        tr.find('.nik').val(data.user.employee_code);
                        tr.find('.email').val(data.user.email);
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



    // function addRow(params) {
    //     let dynamicRowHTML = `
    //         <tr class="rowClass""> 
    //             <td class="text-center"> 
    //                <button class="btn btn-sm btn-danger"><i class="fas fa-times"></i></button>
    //             </td> 
    //             <td class=""> 
    //                <select class="form-control form-control-sm" id="slc`+count+`" width="100%">
    //                 <option></option>
    //                 @foreach($users as $idx => $valUser){
    //                     <option value="{{$valUser->id}}">{{$valUser->name}}</option>
    //                     }
    //                 @endforeach
    //                </select>
    //             </td> 
    //             <td><input type="text" name="mt_users[`+count+`][no_ktp]" class="form-control form-control-sm" id="nik`+count+`" placeholder="NIK..." readonly></td>
    //             <td><input type="text"  class="form-control form-control-sm" id="email`+count+`" placeholder="Email..." readonly></td>
    //         </tr>`;
    //         $('.peserta>tbody').append(dynamicRowHTML);


    //         $('#slc'+count).select2({}).on('select2:select', (e) => {
    //         let nik = e.params.data.id;
    //             console.log(nik);
    // $.ajax({
    // type: "POST",
    // dataType: "json",
    // data: {
    //     id: nik
    // },
    // url: "{{ url('admin/mttest/getpesertatest') }}",
    //         success: function(response) {
    //             $('#nik'+count).val(response.user.no_ktp);
    //             $('#email'+count).val(response.user.email);
    //         },
    //         error: function(response) {
    //             var errors = response.responseJSON;
    //             console.log(errors.message);
    //             toastr.error(errors.message);
    //         }
    //     });

    //  });


    //  count++;

    // }



    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function show_peserta(method) {
        if (method != '') {
            toastr.error('Peserta tidak bisa diganti!');
        } else {
            $('#modal-form').modal('show');
            $('#txtcari').val('');
            $("#isi-modal").html('');
        }
    }

    $("#txtcari").keyup(function(e) {
        if (e.keyCode == 13) {
            get_peserta('{{ $method }}');
        }
    });

    function setUser(name, ktp, id_karyawan) {
        $('#name').val(name);
        $('#no_ktp').val(ktp);
        $('#modal-form').modal('hide');
    }

    function get_peserta(method) {

        if (method != '') {
            toastr.error('Peserta tidak bisa diganti!');
        } else {
            $("#isi-modal").html('Get data . . .');
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    txtcari: $('#txtcari').val()
                },
                url: "{{ url('admin/mttest/getpesertatest') }}",
                success: function(response) {
                    $("#isi-modal").html(response.pesertalist);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        }


    }

    // function ReloadTest(id, val) {
    //     $("#data-test").html('');
    //     $.ajax({
    //         type: "POST",
    //         dataType: "json",
    //         data: {
    //             kode: val
    //         },
    //         url: "{{ route('loadtabletest') }}",
    //         success: function(response) {
    //             $("#data-test").html(response.tablelist);
    //         },
    //         error: function(response) {
    //             var errors = response.responseJSON;
    //             console.log(errors.message);
    //             toastr.error(errors.message);
    //         }
    //     });
    // }

    $(document).ready(function() {
        if ('{{ $oldgroup }}' != '') {
            ReloadTest('id', '{{ $oldgroup }}');
        }
    });
</script>
@endpush