@php
    $oldgroup = old('group_kode');
@endphp

@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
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
                                <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/datatest') }}">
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
                                <div class="col-md-8">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">Nama</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" name="name"
                                                        class="form-control form-control-sm @error('name') is-invalid @enderror"
                                                        id="name" placeholder="Nama"
                                                        value="{{ old('name', isset($data->user->name) ? $data->user->name : '') }}"
                                                        readonly required>
                                                    <div class="input-group-append" style="cursor: pointer;"
                                                        onclick="show_peserta('{{ $method }}')">
                                                        <span class="input-group-text"><i
                                                                class="fas fa-search text-danger"></i></span>
                                                    </div>
                                                    @error('name')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="no_ktp">No. Ktp</label>
                                                <input type="text" name="no_ktp" maxlength="16"
                                                    class="form-control form-control-sm @error('no_ktp') is-invalid @enderror"
                                                    id="no_ktp" placeholder="No. Ktp"
                                                    value="{{ old('no_ktp', isset($data->no_ktp) ? $data->no_ktp : '') }}"
                                                    readonly
                                                    onkeyup="hanyanumerik(this.id,this.value);copyvalues('username',this.value);"
                                                    required>
                                                @error('no_ktp')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="lvl_kode">Level Jabatan</label>
                                                <select name="lvl_kode"
                                                    class="form-control select2 form-control-sm @error('lvl_kode') is-invalid @enderror"
                                                    id="lvl_kode" style="width: 100%;" required>
                                                    <option value="">...</option>
                                                    @if ($arr_jabs)
                                                        @php
                                                            foreach ($arr_jabs as $lv) {
                                                                $selected = old('lvl_kode', isset($data->lvl_kode) ? $data->lvl_kode : '') == $lv->lvl_kode ? 'selected' : '';
                                                                echo '<option value="' . $lv->lvl_kode . '" ' . $selected . '>' . $lv->lvl_nama . '</option>';
                                                            }
                                                        @endphp
                                                    @endif

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="group_kode">Group Test</label>
                                                <select name="group_kode"
                                                    class="form-control select2 form-control-sm @error('group_kode') is-invalid @enderror"
                                                    id="group_kode" style="width: 100%;"
                                                    onchange="ReloadTest(this.id,this.value)" required>
                                                    @if (empty($fl_readonly_mulai))
                                                        <option value="">...</option>
                                                    @endif
                                                    @if ($arr_groups)
                                                        @php
                                                            foreach ($arr_groups as $gr) {
                                                                $selected = old('group_kode', isset($data->group_kode) ? $data->group_kode : '') == $gr->gth_kode ? 'selected' : '';
                                                                echo '<option value="' . $gr->gth_kode . '" ' . $selected . '>' . $gr->gth_nama . '</option>';
                                                            }
                                                        @endphp
                                                    @endif

                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="tgl_mulai">Tgl Mulai</label>
                                                <input type="date" name="tgl_mulai"
                                                    class="form-control form-control-sm @error('tgl_mulai') is-invalid @enderror"
                                                    id="tgl_mulai" placeholder="Tgl Mulai"
                                                    value="{{ old('tgl_mulai', isset($data->tgl_mulai) ? $data->tgl_mulai : '') }}"
                                                    required {{ $fl_readonly_mulai }}>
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
                                                <input type="time" name="jam_mulai"
                                                    class="form-control form-control-sm @error('jam_mulai') is-invalid @enderror"
                                                    id="jam_mulai" placeholder="Jam"
                                                    value="{{ old('jam_mulai', isset($data->jam_mulai) ? $data->jam_mulai : '') }}"
                                                    required {{ $fl_readonly_mulai }}>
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
                                                <input type="date" name="tgl_selesai"
                                                    class="form-control form-control-sm @error('tgl_selesai') is-invalid @enderror"
                                                    id="tgl_selesai" placeholder="Tgl Selesai"
                                                    value="{{ old('tgl_selesai', isset($data->tgl_selesai) ? $data->tgl_selesai : '') }}"
                                                    required>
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
                                                <input type="time" name="jam_selesai"
                                                    class="form-control form-control-sm @error('jam_selesai') is-invalid @enderror"
                                                    id="jam_selesai" placeholder="Jam"
                                                    value="{{ old('jam_selesai', isset($data->jam_selesai) ? $data->jam_selesai : '') }}"
                                                    required>
                                                @error('jam_selesai')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="keterangan">Keterangan</label>
                                                <textarea name="keterangan" class="form-control form-control-sm @error('keterangan') is-invalid @enderror"
                                                    id="keterangan" placeholder="Keterangan" rows="2" required>{{ old('keterangan', isset($data->keterangan) ? $data->keterangan : '') }}</textarea>
                                                @error('keterangan')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-4">
                                    <div class="table-responsive" id="data-test">
                                        {!! $tabletest !!}
                                    </div>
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

        <div class="modal fade modal-form" id="modal-form" data-backdrop="static">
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
                                        <input type="text" name="txtcari" class="form-control" id="txtcari"
                                            placeholder="Search..." onkeypress="get_peserta('{{ $method }}')">
                                        <div class="input-group-append" style="cursor: pointer;"
                                            onclick="get_peserta('{{ $method }}')">
                                            <span class="input-group-text"><i
                                                    class="fas fa-search text-danger"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row" id="isi-modal"
                            style="display:block;max-height:400px;overflow-y:auto;-ms-overflow-style:-ms-autohiding-scrollbar;">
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
        </div>
    </div>
@endsection


@push('js')
    <script>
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
                    url: "{{ url('admin/datatest/getpesertatest') }}",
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

        function ReloadTest(id, val) {
            $("#data-test").html('');
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    kode: val
                },
                url: "{{ route('loadtabletest') }}",
                success: function(response) {
                    $("#data-test").html(response.tablelist);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        }

        $(document).ready(function() {
            if ('{{ $oldgroup }}' != '') {
                ReloadTest('id', '{{ $oldgroup }}');
            }
        });
    </script>
@endpush
