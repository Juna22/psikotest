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
                                <a class="btn btn-warning btn-sm" type="button" href="{{ isset($btn_kembali) ? $btn_kembali : url('admin/datatest') }}">
                                &laquo; Kembali
                                </a>
                            </div>
                            <button type="button" class="btn btn-default btn-sm" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="name">Nama</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="name"
                                            class="form-control form-control-sm @error('name') is-invalid @enderror"
                                            id="name" placeholder="Nama"
                                            value="{{ old('name', isset($data->user->name) ? $data->user->name : '') }}"
                                            readonly required>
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
                                    <input type="text" name="no_ktp" maxlength="16"
                                        class="form-control form-control-sm @error('no_ktp') is-invalid @enderror"
                                        id="no_ktp" placeholder="No. Ktp"
                                        value="{{ old('no_ktp', isset($data->no_ktp) ? $data->no_ktp : '') }}" readonly
                                        onkeyup="hanyanumerik(this.id,this.value);copyvalues('username',this.value);"
                                        required>
                                    @error('no_ktp')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="lvl_nama">Level Jabatan</label>
                                    <input type="text" name="lvl_nama"
                                        class="form-control form-control-sm @error('lvl_nama') is-invalid @enderror"
                                        id="lvl_nama" placeholder="Level"
                                        value="{{ old('lvl_nama', isset($data->level_jabatan->lvl_nama) ? $data->level_jabatan->lvl_nama : '') }}"
                                        readonly>
                                    @error('lvl_nama')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="gth_nama">Group Test</label>
                                    <input type="text" name="gth_nama"
                                        class="form-control form-control-sm @error('gth_nama') is-invalid @enderror"
                                        id="gth_nama" placeholder="Group Test"
                                        value="{{ old('gth_nama', isset($data->group_test->gth_nama) ? $data->group_test->gth_nama : '') }}"
                                        readonly>
                                    @error('gth_nama')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="tgl_mulai">Tgl Mulai</label>
                                    <input type="text" name="tgl_mulai"
                                        class="form-control form-control-sm @error('tgl_mulai') is-invalid @enderror"
                                        id="tgl_mulai" placeholder="Tgl Mulai"
                                        value="{{ old('tgl_mulai', isset($data->tgl_mulai) ? $data->tgl_mulai : '') }}"
                                        readonly>
                                    @error('tgl_mulai')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="tgl_selesai">Tgl Selesai</label>
                                    <input type="text" name="tgl_selesai"
                                        class="form-control form-control-sm @error('tgl_selesai') is-invalid @enderror"
                                        id="tgl_selesai" placeholder="Tgl Selesai"
                                        value="{{ old('tgl_selesai', isset($data->tgl_selesai) ? $data->tgl_selesai : '') }}"
                                        readonly>
                                    @error('tgl_selesai')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="jns_kelamin">Jns Kelamin</label>
                                            <input type="text" name="jns_kelamin" class="form-control form-control-sm"
                                                id="jns_kelamin" placeholder="jns_kelamin"
                                                value="{{ UserHelper::get_genders($data->user->jns_kelamin) }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="keterangan">Keterangan</label>
                                            <input type="text" name="keterangan"
                                                class="form-control form-control-sm @error('keterangan') is-invalid @enderror"
                                                id="keterangan" placeholder="Keterangan"
                                                value="{{ old('keterangan', isset($data->keterangan) ? $data->keterangan : '') }}"
                                                readonly>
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
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <a class="btn btn-danger btn-sm" type="button" href="javascript:void(0)"
                                    onClick="show_pdf()"><i class="fas fa-file-pdf"></i> Download Hasil
                                </a>
                                <a class="btn btn-success btn-sm" type="button" href="{{url('/admin/datatest/exportExcel/'.$data->id)}}"
                                    target="_blank"><i class="fas fa-file-excel"></i> Download Hasil
                                </a>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-sm table-bordered table-hover" style="width: 100%">
                                    <tr class="bg-danger">
                                        <td class="text-center" style="width:50px"><b>#</b></td>
                                        <td style="width: 180px"><b>Nama Test</b></td>
                                        <td class="text-center" style="width:100px"><b>Durasi</b></td>
                                        <td class="text-center" style="width:100px"><b>Selesai</b></td>
                                        <td class="text-center" style="width:120px"><b>Jawaban Benar</b></td>
                                        <td class="text-right" style="width:120px"><b>Score</b></td>
                                        <td><b>Resume</b></td>
                                        <td class="text-center" style="width:100px"><b>Aksi</b></td>
                                    </tr>

                                    @php
                                        $no = 0;
                                        
                                        foreach ($detail_test as $det) {
                                            $benarsalah = '-';
                                            $score = '-';
                                        
                                            if ($det->soal_info->kat_scoring_type == 'MSDT') {
                                                $gethelp = UserHelper::ScoreMSDT($det->soal_info->kat_tabel_jawab, $det->id);
                                                $score = $gethelp['score'];
                                            } elseif ($det->soal_info->kat_scoring_type == 'BENARSALAH') {
                                                $gethelp = UserHelper::ScoreBenarSalah($det->soal_info->kat_tabel_jawab, $det->id, 1);
                                                $benarsalah = $gethelp['benarsalah'];
                                                $score = $gethelp['score'];
                                            } elseif ($det->soal_info->kat_scoring_type == 'BENARSALAH2') {
                                                $gethelp = UserHelper::ScoreBenarSalah($det->soal_info->kat_tabel_jawab, $det->id, 2);
                                                $benarsalah = $gethelp['benarsalah'];
                                                $score = $gethelp['score'];
                                            } elseif ($det->soal_info->kat_scoring_type == 'SUMSCORE') {
                                                $gethelp = UserHelper::ScoreSummary($det->soal_info->kat_tabel_jawab, $det->id);
                                                $score = $gethelp['score'];
                                            }
                                        
                                            $selesai = UserHelper::checkDurasi($det->start_at, $det->finish_at);
                                        
                                            echo '<tr>';
                                            echo '<td class="text-center">' . ++$no . '</td>';
                                            echo '<td>' . $det->soal_info->kat_nama . '</td>';
                                            echo '<td class="text-center">' . $det->waktu . 'm</td>';
                                            echo '<td class="text-center">
                                                    <span id="durasi_tbl_' .
                                                $det->id .
                                                '">' .
                                                $selesai .
                                                '</span>
                                                 </td>';
                                        
                                            echo '<td class="text-center">' . $benarsalah . '</td>';
                                            echo '<td class="text-right">' . $score . '</td>';
                                            echo '<td>
                                                        <span id="resume_tbl_' .
                                                $det->id .
                                                '">' .
                                                $det->resume .
                                                '</span>
                                                  </td>';
                                        
                                            echo '<td class="text-center">';
                                            if ($access_user->edit == 't') {
                                                echo '<a class="btn btn-outline-danger btn-xs" type="button" href="javascript:void(0)" onClick="ResetTest(\'' .
                                                    encrypt($det->id) .
                                                    '\')"><i class="fas fa-edit"></i> Reset
                                                     </a>';
                                            }
                                            echo '</td>';
                                        
                                            echo '</tr>';
                                        }
                                    @endphp
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {!! $hasiltest !!}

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

        function show_pdf() {
            $('#frame_pdf').attr('src', "{{ $link }}")
            $('#modal-pdf').modal('show');
        }


        function show_peserta(method) {
            if (method != '') {
                toastr.error('Peserta tidak bisa diganti!');
            } else {
                $('#modal-form').modal('show');
                $('#txtcari').val('');
            }
        }

        $("#txtcari").keyup(function(e) {
            if (e.keyCode == 13) {
                get_peserta('{{ $method }}');
            }
        });

        function setUser(name, ktp) {
            $('#nama').val(name);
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

        function ResetTest(id) {
            Swal.fire({
                title: 'Konfirmasi!',
                text: "Anda Yakin Reset Test ini ?",
                type: 'warning',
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
                            id: id
                        },
                        url: "{{ route('admin.resettest') }}",
                        success: function(response) {
                            if (response.status == 'success') {
                                $('#resume_det_' + response.id).html('');
                                $('#resume_tbl_' + response.id).html('');
                                $('#durasi_tbl_' + response.id).html('');
                                toastr.success(response.message);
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
    </script>
@endpush
