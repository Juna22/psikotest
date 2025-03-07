@php
    $oldgroup = old('group_kode');
    
    $out_cbo = '<option value="">...</option>';
    if ($arr_jabs):
        foreach ($arr_jabs as $lv) {
            $out_cbo .= '<option value="' . $lv->lvl_kode . '">' . $lv->lvl_nama . '</option>';
        }
    endif;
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
                                <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/datatestgroup')}}">&laquo; Kembali</a>
                            </div>
                            
                            <button type="button" class="btn btn-default btn-sm" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="frm-data" class="form-horizontal" method="POST" action="{{ url('admin/datatestgroup') }}">
                            {!! $method !!}
                            @csrf
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="tgl_mulai">Tgl Mulai</label>
                                                <input type="date" name="tgl_mulai"
                                                    class="form-control form-control-sm @error('tgl_mulai') is-invalid @enderror"
                                                    id="tgl_mulai" placeholder="Tgl Mulai"
                                                    value="{{ old('tgl_mulai', isset($data->tgl_mulai) ? $data->tgl_mulai : '') }}"
                                                    required {{ $fl_readonly_mulai }} readonly>
                                                @error('tgl_mulai')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="jam_mulai">&nbsp;</label>
                                                <input type="time" name="jam_mulai"
                                                    class="form-control form-control-sm @error('jam_mulai') is-invalid @enderror"
                                                    id="jam_mulai" placeholder="Jam"
                                                    value="{{ old('jam_mulai', isset($data->jam_mulai) ? $data->jam_mulai : '') }}"
                                                    required {{ $fl_readonly_mulai }} readonly>
                                                @error('jam_mulai')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="tgl_selesai">Tgl Selesai</label>
                                                <input type="date" name="tgl_selesai"
                                                    class="form-control form-control-sm @error('tgl_selesai') is-invalid @enderror"
                                                    id="tgl_selesai" placeholder="Tgl Selesai"
                                                    value="{{ old('tgl_selesai', isset($data->tgl_selesai) ? $data->tgl_selesai : '') }}"
                                                    required readonly>
                                                @error('tgl_selesai')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="jam_selesai">&nbsp;</label>
                                                <input type="time" name="jam_selesai"
                                                    class="form-control form-control-sm @error('jam_selesai') is-invalid @enderror"
                                                    id="jam_selesai" placeholder="Jam"
                                                    value="{{ old('jam_selesai', isset($data->jam_selesai) ? $data->jam_selesai : '') }}"
                                                    required readonly>
                                                @error('jam_selesai')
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
                                                <label for="kode_batch">Kode Batch</label>
                                                <input type="text" name="kode_batch"
                                                    class="form-control form-control-sm @error('kode_batch') is-invalid @enderror"
                                                    id="kode_batch" placeholder="Kode Batch" value="{{ $data->kode_batch }}"
                                                    readonly>
                                                @error('kode_batch')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="group_kode">Group Test</label>
                                                <select name="group_kode"
                                                    class="form-control select2 form-control-sm @error('group_kode') is-invalid @enderror"
                                                    id="group_kode" style="width: 100%;"
                                                    onchange="ReloadTest(this.id,this.value)" required disabled>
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
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="keterangan">Keterangan</label>
                                                <input type="text" name="keterangan"
                                                    class="form-control form-control-sm @error('keterangan') is-invalid @enderror"
                                                    id="keterangan" placeholder="Keterangan"
                                                    value="{{ old('keterangan', isset($data->keterangan) ? $data->keterangan : '') }}"
                                                    required readonly>
                                                @error('keterangan')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="row">
                                        <div class="col-md-12">

                                            <div class="table-responsive" id="data-test">
                                                {!! $tabletest !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                        {{-- <div class="card-footer clearfix">
                            {!! $button_aksi !!}
                        </div> --}}
                    </div>
                </div>
                <div class="card card-warning card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i>
                            List Peserta Test ( Group )
                        </h3>

                        <div class="card-tools">
                            <div class="btn-group">
                                <a class="btn btn-danger btn-sm btn-hasil" type="button" data-toggle="modal" data-target="#modal-hasil">
                                    <i class="fa fa-fw fa-book"></i> Hasil
                                </a>
                            </div>

                            @php
                            if ($data->tgl_selesai > date('Y-m-d')) :                            
                            @endphp
                            <div class="btn-group">
                                <a class="btn btn-success btn-sm btn-input-peserta" type="button" data-toggle="modal" data-target="#modal-tambahPeserta">
                                    <i class="fa fa-plus-circle"></i> Tambah
                                </a>
                            </div>
                            @php
                            endif
                            @endphp
                            <button type="button" class="btn btn-default btn-sm" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="card-body">

                        <div class="row">
                            <div class="col-md-12 mt-2">
                                <div class="table-responsive">
                                    <div class="x_content">

                                        <table class="table table-sm order-list table-bordered" id="listPeserta">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th class="text-center">Tgl Mulai</th>
                                                    <th class="text-center">Tgl Selesai</th>
                                                    <th class="text-center">Plant</th>
                                                    <th class="text-center">No KTP</th>
                                                    <th class="text-center">ID Karyawan</th>
                                                    <th class="text-left">Nama Lengkap</th>
                                                    <th class="text-left">Level Jabatan</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="dataListPerserta">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade modal-form" id="modal-hasil" data-backdrop="static">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Hasil Test Peserta</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="mt-3 mr-3 ml-3 ">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="opt_peserta">ID Karyawan - Nama Peserta</label>
                                    <select name="opt_peserta"
                                    class="form-control select2 form-control-sm @error('opt_peserta') is-invalid @enderror"
                                    id="opt_peserta" style="width: 100%;" required >
                                        <option value="">...</option>                                            
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="jenis_test">Jenis Test</label>
                                    <select name="jenis_test"
                                    class="form-control select2 form-control-sm @error('jenis_test') is-invalid @enderror"
                                    id="jenis_test" style="width: 100%;" required >
                                        <option value="0">All Test</option>
                                        @if ($dettest)
                                            @php
                                                foreach ($dettest as $list) {
                                                    echo '<option value="' . $list->gtd_kat.'">'. $list->kat_nama.'</option>';
                                                }
                                            @endphp
                                        @endif
                                        
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="" style="color: white">asd</label>
                                    <a class="btn btn-danger btn-sm btn-show-pdf" type="button" href="javascript:void(0)" onclick="show_pdf()">
                                        <i class="fas fa-file-pdf"></i> 
                                        Export
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        {{-- <div class="row">
                            <div class="col-md-12" id='head-hasil'>
                            </div>
                        </div> --}}
                    </div>

                    <div class="modal-body" id="body-hasil">
                        <div id='head-hasil'></div>
                        <div id="hasiltest"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade modal-form" id="modal-tambahPeserta" data-backdrop="static">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-input-peserta">Input Peserta</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <form id="frm-inputPerserta" data-parsley-validate
                            class="form-horizontal form-label-left">                               
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="plant">Plant</label>
                                        <select name="plant"
                                        class="form-control select2 form-control-sm @error('plant') is-invalid @enderror"
                                        id="plant" style="width: 100%;" required >
                                            <option value="">...</option>
                                            @if ($plant)
                                                @php
                                                    foreach ($plant as $list) {
                                                        echo '<option value="' . $list->plant_code.'">'. $list->plant_code .' - ' . $list->plant . '</option>';
                                                    }
                                                @endphp
                                            @endif
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nama_peserta">ID Karyawan - Nama Peserta</label>
                                        <select name="nama_peserta"
                                        class="form-control select2 form-control-sm @error('nama_peserta') is-invalid @enderror"
                                        id="nama_peserta" style="width: 100%;" required >
                                            <option value="">...</option>
                                            {{-- @if ($listPesertaAvaliable)
                                                @php
                                                    foreach ($listPesertaAvaliable as $list) {
                                                        echo '<option value="' . $list->no_ktp.'">'. $list->id_karyawan .' - ' . $list->name . '</option>';
                                                    }
                                                @endphp
                                            @endif --}}
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="no_ktp">No KTP</label>
                                        <input type="text" name="no_ktp"
                                        class="form-control form-control-sm @error('no_ktp') is-invalid @enderror"
                                        id="no_ktp" placeholder="No KTP"
                                        readonly>
                                        @error('no_ktp')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <input type="hidden" name="kode_batch" id="kode_batch" value="{{ $data->kode_batch }}">
                                <input type="hidden" name="group_kode" id="group_kode" value="{{ $data->group_kode }}">
                                <input type="hidden" name="keterangan" id="keterangan" value="{{ $data->keterangan }}">
                                <input type="hidden" name="id_head" id="id_head">
                                <div class="col-md-2">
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
                                <div class="col-md-2">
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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="lvl_jabatan">Level Jabatan</label>
                                        <select name="lvl_jabatan"
                                            class="form-control select2 form-control-sm @error('lvl_jabatan') is-invalid @enderror"
                                            id="lvl_jabatan" style="width: 100%;" required>
                                            @if (empty($fl_readonly_mulai))
                                                <option value="">...</option>
                                            @endif
                                            @if ($arr_jabs)
                                                @php
                                                    foreach ($arr_jabs as $jb) {
                                                        echo '<option value="' . $jb->lvl_kode . '" ' . $selected . '>' . $jb->lvl_nama . '</option>';
                                                    }
                                                @endphp
                                            @endif

                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12" id="mdl-dtl-body"></div>
                        </div>
                    </div>
                    <div class="modal-footer footer-formPeserta">
                    </div>
                </div>
            </div>
        </div>        
    </div>
    
    <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><span id="resume_title"></span></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="frm-resume" class="form-horizontal" method="POST" action="{{ route('latihansubmit') }}">
                    <div class="modal-body">

                        <input type="hidden" name="resume_id" class="form-control form-control-sm" id="resume_id"
                            readonly>
                        <input type="hidden" name="resume_type" class="form-control form-control-sm" id="resume_type"
                            readonly>
                        <input type="hidden" name="resume_detid" class="form-control form-control-sm" id="resume_detid"
                            readonly>
                        <div class="form-group">
                            <label for="resume_txt"><span id="resume_text_label"></span></label>
                            <textarea name="resume_txt" class="form-control form-control-sm" id="resume_txt" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="button" onclick="SaveResume()" class="btn btn-success btn-sm">Submit</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modal-pdf">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                @php
                    $link = url('/admin/datatest/cetakpdf') . '/' . encrypt($data->id);
                @endphp
                <iframe id="frame_pdf" src="" style="height:700px;width:100%;border:none;"
                    title="Export Pdf"></iframe>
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

        function show_peserta() {
            $('#modal-form').modal('show');
            $("#isi-modal").html('');
        }

        function showdetailpes(batch, id, mode) {
            $('#modal-detail').modal('show');
            $("#mdl-dtl-body").html('Get data . . .');

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    batch: batch,
                    id: id,
                    mode: mode,
                },
                url: "{{ url('admin/datatestgroup/gettestpeserta') }}",
                success: function(response) {
                    $("#mdl-dtl-body").html(response.bodyresult);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        }

        listPeserta()
        function listPeserta() {
            $.ajax({
                type: "GET",
                dataType: "json",
                url: "{{ $urlData }}",
                success: function(response) {
                    list = '<option value="">...</option>'
                    for (let i = 0; i < response.length; i++) {
                        list += '<option value="'+ response[i].id_head +'">'+ response[i].idkaryawan +' - '+ response[i].nama +'</option>'
                        
                    }
                    $('#opt_peserta').html(list)
                    var table = $('#listPeserta').DataTable({
                        paging: false,
                        processing: true,
                        scrollCollapse: false,
                        scrollY: '400px',
                        aaData: response,
                        bDestroy: true,
                        columns: [
                            { 
                                data: 'no',
                                className: "text-center" 
                            },
                            { 
                                data: 'mulai',
                                className: "text-center" 
                            },
                            { 
                                data: 'selesai',
                                className: "text-center" 
                            },
                            { 
                                data: 'plant',
                                className: "text-center" 
                            },
                            { 
                                data: 'noktp',
                                className: "text-center" 
                            },
                            { 
                                data: 'idkaryawan',
                                className: "text-center" 
                            },
                            { 
                                data: 'nama' 
                            },
                            { 
                                data: 'lvl' },
                            { 
                                data: 'action',
                                className: "text-center" 
                            }
                        ]
                    });
                    table.draw();
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        }

        $('#nama_peserta').on('change', function () {
            if ($('#nama_peserta').val() !== '') {                
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "{{ url('/admin/datatestgroup/detailuser') }}",
                    data: {
                        no_ktp: $('#nama_peserta').val()
                    },
                    success: function(response) {
                        $('#no_ktp').val(response.no_ktp)
                        $('#id_karyawan').val(response.id_karyawan)
                        $('#plant').val(response.plant)
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        console.log(errors.message);
                        toastr.error(errors.message);
                    }
                });
            }
        })

        $('.footer-formPeserta').on('click', '#savePeserta', function(){
            $("#savePeserta").prop("disabled",true);
            $.ajax({
                type: "POST",
                dataType: "json",
                data: $('#frm-inputPerserta').serialize(),
                url: "{{ route('savePeserta') }}",
                success: function(response) {
                    if (response.status === '200') {
                        $('#listPeserta').DataTable().clear().draw();
                        $('#nama_peserta').val('');
                        $('#nama_peserta').select2().trigger('change');
                        $('#no_ktp').val('')
                        $('#id_karyawan').val('')
                        $('#plant').val('')
                        toastr.success(response.message);
                        $('#modal-tambahPeserta').modal('hide');
                        listPeserta()
                    }else{
                        toastr.error(response.message);                        
                    }
                    $("#savePeserta").prop("disabled",false);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors);
                    toastr.error(errors.message);

                }
            });
        })

        $('#listPeserta').on('click', '.deletePeserta', function() {
            Swal.fire({
                title: 'Anda Yakin ?',
                text: "Hapus Peserta "+$(this).attr('name'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        url: "{{ url('/admin/datatestgroup/deletePeserta') }}",
                        data: {
                            id: $(this).attr('id')
                        },
                        success: function(response) {
                            if (response.status == 'success') {
                                $('#listPeserta').DataTable().clear().draw();
                                toastr.success(response.message);
                                listPeserta()
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(response) {
                            var errors = response.responseJSON;
                            console.log(errors.message);
                            toastr.error(errors.message);
                        }
                    });
                }
            });
        });

        $('.btn-input-peserta').on('click', function () {  
            $("#mdl-dtl-body").html('');            
            $('.text-input-peserta').text('Input Peserta')
            $('#no_ktp').val('')
            $('#id_karyawan').val('')
            $('#plant').val('')
            $('#nama_peserta').val('');
            $('#nama_peserta').select2().trigger('change');
            $('#lvl_jabatan').val('');
            $('#lvl_jabatan').select2().trigger('change');
            $('.footer-formPeserta').html('<button type="button" class="btn btn-success" id="savePeserta"> <i class="fa fa-save"></i> Simpan </button>')
        })

        $('.footer-formPeserta').on('click', '#updatePeserta', function(){
            $("#updatePeserta").prop("disabled",true);
            
            $.ajax({
                type: "POST",
                dataType: "json",
                data: $('#frm-inputPerserta').serialize(),
                url: "{{ route('updatePeserta') }}",
                success: function(response) {
                    if (response.status === '200') {
                        $('#listPeserta').DataTable().clear().draw();
                        $('#nama_peserta').val('');
                        $('#nama_peserta').select2().trigger('change');
                        $('#no_ktp').val('')
                        $('#id_karyawan').val('')
                        $('#plant').val('')
                        toastr.success(response.message);
                        $('#modal-tambahPeserta').modal('hide');
                        listPeserta()

                    }else{
                        toastr.error(response.message);                        
                    }
                    
                    $("#updatePeserta").prop("disabled",false);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors);
                    toastr.error(errors.message);

                }
            });
        })

        $('#jenis_test').on('change', function(){
            getHasil()
        })

        $('#opt_peserta').on('change', function(){
            
            $('#head-hasil').html('')
            $('#hasiltest').html('')
            getHasil()
        })

        $('#plant').on('change', function(){
            
            $.ajax({
                type: "GET",
                dataType: "json",
                url: "{{ url('/admin/datatestgroup/listUserByPlant') }}/"+ $('#plant').val(),
                data: {
                },
                success: function(response) {
                    list = '<option value="">...</option>'
                    for (let i = 0; i < response.length; i++) {
                        list += '<option value="'+ response[i].no_ktp +'">'+ response[i].id_karyawan +' - '+ response[i].name +'</option>'
                        
                    }
                    $('#nama_peserta').html(list)
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        })

        $('.btn-hasil').on('click', function () {  
            $('#head-hasil').html('')
            $('#hasiltest').html('')
            $('#opt_peserta').val('');
            $('#opt_peserta').select2().trigger('change');
            
        })

        function getHasil() {
            if ($('#opt_peserta').val()) {  
                $('#hasiltest').html('Loading data . . .')
                $('#head-hasil').html('')                   
                $('#body-hasil').attr('style', '')           
                $.ajax({
                    type: "GET",
                    dataType: "json",
                    url: "{{ url('/admin/datatestgroup/showHasil') }}/"+ $('#opt_peserta').val() + "?jnstest="+ $('#jenis_test').val(),
                    data: {
                    },
                    success: function(response) {
                        $('#body-hasil').attr('style', 'height: 80vh; overflow-y: auto;')  
                        $('#hasiltest').html(response.body)
                        $('#head-hasil').html(response.head)
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        console.log(errors.message);
                        toastr.error(errors.message);
                    }
                });
            }else{                
                $('#body-hasil').attr('style', '')       
            }
        }

        function EditResume(id, jenis, detid, urut) {

            $('#frm-resume')[0].reset();

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    id: id,
                    detid: detid,
                    jenis: jenis,
                    urut: urut,
                },
                url: "{{ route('admin.getresume') }}",
                success: function(response) {
                    $('#modal-lg').modal('show');
                    $('#resume_title').html(response.title);
                    $('#resume_text_label').html(jenis);
                    $('#resume_id').val(response.id);
                    $('#resume_detid').val(response.detid);
                    $('#resume_type').val(jenis);
                    $('#resume_txt').val(response.resume);
                },
                error: function(response) {
                    toastr.error('Terjadi kesalahan.');
                }
            });
        }

        function SaveResume() {
            var resume_id = $('#resume_id').val();
            var resume_detid = $('#resume_detid').val();
            var resume_type = $('#resume_type').val();
            var resume_txt = $('#resume_txt').val();

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    resume_id: resume_id,
                    resume_detid: resume_detid,
                    resume_type: resume_type,
                    resume_txt: resume_txt,
                },
                url: "{{ route('admin.saveresume') }}",
                success: function(response) {
                    if (response.status == 'success') {
                        if (resume_type == 'Resume') {
                            $('#resume_det_' + response.id).html(response.resume);
                            $('#resume_tbl_' + response.id).html(response.resume);
                        } else {
                            $('#lbl_score_ttl_atas_' + response.id).html(response.ttl_score);
                            $('#lbl_score_ttl_bawah_' + response.id).html(response.ttl_score);
                            $('#' + response.id + '_lbl_score_row_' + response.detid).html(response.score);
                        }
                        getHasil()
                        toastr.success(response.message);
                        $('#modal-lg').modal('hide');
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(response) {
                    toastr.error('Terjadi kesalahan.');
                }
            });
        }

        function show_pdf() {
            if ($('#opt_peserta').val()) {
                
                $('#frame_pdf').attr('src', '{{url("/admin/datatest/cetakpdf")}}' + '/' + $('#opt_peserta').val())
                $('#modal-pdf').modal('show');
            }
        }
        
        function detailPesertaTest(id) {
            $('.footer-formPeserta').html('<button type="button" class="btn btn-success" id="updatePeserta"> <i class="fa fa-save"></i> Update </button>')
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    id: id
                },
                url: "{{ route('getDetailPesertaTest') }}",
                success: function(response) {
                    user = response.user
                    $('#plant').prop('disabled', true);
                    $('#plant').html('<option value="'+ user.plant +'">'+ user.plant +' - '+ user.name_plant +'</option>');
                    $('#nama_peserta').prop('disabled', true);
                    $('#nama_peserta').html('<option value="'+ user.no_ktp +'">'+ user.idkaryawan +' - '+ user.name +'</option>');
                    $('.text-input-peserta').text('Edit Peserta')
                    $('#modal-tambahPeserta').modal('show');
                    $('#lvl_jabatan').val(user.lvl_kode);
                    $('#lvl_jabatan').select2().trigger('change');
                    $('#no_ktp').val(user.no_ktp)
                    $('#id_karyawan').val(user.id_karyawan)
                    $('#plant').val(user.plant)
                    $('#id_head').val(response.id_head)
                    $('#frm-inputPerserta [id=tgl_mulai]').prop('readonly', true);
                    $('#frm-inputPerserta [id=jam_mulai]').prop('readonly', true);
                    testPeserta(id)
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors);
                    toastr.error(errors.message);

                }
            });
        };

        function testPeserta(id){       
            $("#mdl-dtl-body").html('Get data . . .');     
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    id: id
                },
                url: "{{ route('getDetailPesertaTest') }}",
                success: function(response) {
                    $("#mdl-dtl-body").html(response.body);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors);
                    toastr.error(errors.message);

                }
            });
        }

        function setUser(name, ktp, id_karyawan) {

            var newRow = $("<tr>");
            var cols = "";

            cols +=
                '<td align="center" style="width: 3%;"><a href="javascript:void(0)" class="btn btn-danger btn-sm ibtnDel"><span class="fas fa-trash"></span></a></td>';

            cols +=
                '<td style="width: 15%"><input type="text" class="form-control form-control-sm text-center" name="det_no_ktp[]" value="' +
                ktp +
                '" readonly placeholder="No. KTP"></td>';
            cols +=
                '<td style="width: 12%"><input type="text" class="form-control form-control-sm text-center" name="det_id_karyawan[]" value="' +
                id_karyawan +
                '" readonly placeholder="ID Karyawan"></td>';

            cols +=
                '<td style="width: 35%"><input type="text" class="form-control  form-control-sm" name="det_name[]" readonly value="' +
                name +
                '" placeholder="Nama" required></td>';

            cols +=
                '<td style="width: 25%"><select class="form-control form-control-sm" tabindex="-1" name="det_lvl_kode[]" required>{!! $out_cbo !!}</select></td>';

            cols +=
                '<td style="width: 10%"><input type="hidden" name="det_mode[]" readonly value="new"></td>';


            newRow.append(cols);
            $("table.order-list").append(newRow);

            $('#modal-form').modal('hide');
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

        function ResetTest(iddet, idpes) {
            Swal.fire({
                title: 'Konfirmasi!',
                text: "Anda Yakin Reset Test ini ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Reset it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        data: {
                            id: iddet
                        },
                        url: "{{ route('admin.resettest') }}",
                        success: function(response) {
                            if (response.status == 'success') {
                                toastr.success(response.message);
                                testPeserta(idpes)
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(response) {
                            toastr.error('Terjadi kesalahan.');
                        }
                    });
                }
            });

        }

        function UpdateJamSelesai(id) {
            Swal.fire({
                title: 'Konfirmasi!',
                text: "Anda Yakin update Jadwal Test ini ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Update it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        data: {
                            id: id,
                            tgl_selesai: $('#md_tgl_selesai').val(),
                            jam_selesai: $('#md_jam_selesai').val(),
                        },
                        url: "{{ route('admin.updatejamtest') }}",
                        success: function(response) {
                            if (response.status == 'success') {
                                toastr.success(response.message);
                                // showdetailpes($('#kode_batch').val(), id, mode);
                                $('#listPeserta').DataTable().clear().draw();
                                listPeserta()
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(response) {
                            toastr.error('Terjadi kesalahan.');
                        }
                    });
                }
            });

        }

        $(document).ready(function() {
            $("#addrow").on("click", function() {
                show_peserta();
            });

            $("table.order-list").on("click", ".ibtnDel", function(event) {
                $(this).closest("tr").remove();
            });



            if ('{{ $oldgroup }}' != '') {
                ReloadTest('id', '{{ $oldgroup }}');
            }
        });

        setInterval(function () {
            $('#listPeserta').DataTable().columns.adjust();
        }, 500);
    </script>
@endpush
