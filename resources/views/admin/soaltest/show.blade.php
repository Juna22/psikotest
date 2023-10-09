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
                                <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/soaltest') }}">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="kat_nama">Category Name</label>
                                    <input type="text" name="kat_nama"
                                        class="form-control form-control-sm @error('kat_nama') is-invalid @enderror"
                                        id="kat_nama" placeholder="Category Name"
                                        value="{{ old('kat_nama', isset($data->kat_nama) ? $data->kat_nama : '') }}"
                                        readonly>
                                    @error('kat_nama')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="kat_times">Default Duration (m)</label>
                                    <input type="text" name="kat_times"
                                        class="form-control form-control-sm @error('kat_times') is-invalid @enderror"
                                        id="kat_times" placeholder="Duration"
                                        value="{{ old('kat_times', isset($data->kat_times) ? $data->kat_times : '') }}"
                                        onkeyup="hanyanumerik(this.id,this.value);" readonly>
                                    @error('kat_times')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="kat_seq">Ordering</label>
                                    <input type="text" name="kat_seq"
                                        class="form-control form-control-sm @error('kat_seq') is-invalid @enderror"
                                        id="kat_seq" placeholder="Ordering"
                                        value="{{ old('kat_seq', isset($data->kat_seq) ? $data->kat_seq : '') }}"
                                        onkeyup="hanyanumerik(this.id,this.value);" readonly>
                                    @error('kat_seq')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col md-8">
                                <table class="table table-bordered table-sm">
                                    <tr>
                                        <td><b>Instruction :</b></td>
                                    </tr>
                                    <tr>
                                        <td>{!! $data->kat_desc !!}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="card card-warning card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i>
                            Soal Latihan
                        </h3>

                        <div class="card-tools">
                            @if ($access_user->add == 't')
                                <a class="btn btn-primary btn-sm" type="button" href="javascript:void(0)"
                                    onclick="showModal('{{ encrypt('N') }}','{{ encrypt($data->id) }}','{{ encrypt('') }}')"><i
                                        class="fa fa-plus-circle"></i>&nbsp;Tambah
                                </a>
                            @endif
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        {!! $soal_latihan !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="card card-warning card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i>
                            Soal Test
                        </h3>

                        <div class="card-tools">
                            @if ($access_user->add == 't')
                                <a class="btn btn-primary btn-sm" type="button" href="javascript:void(0)"
                                    onclick="showModal('{{ encrypt('Y') }}','{{ encrypt($data->id) }}','{{ encrypt('') }}')"><i
                                        class="fa fa-plus-circle"></i>&nbsp;Tambah
                                </a>
                            @endif
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        {!! $soal_list !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <br>
                <br>
                <br>
            </div>
        </div>
    </div>

    <div class="modal fade modal-form" id="modal-form">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><span id="mdltitle"></span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="frm-data" class="form-horizontal" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body" id="mdlisi">

                    </div>
                    <div class="modal-footer">
                        <button type="button" id="save" class="btn btn-sm btn-success float-right">
                            <i class="fas fa-save"></i> <span id="mdlbtnlabel"></span>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function ChangeActive(table, id, sts) {
            Swal.fire({
                title: 'Anda Yakin ?',
                text: "Ubah Status Data ini !",
                type: 'warning',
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
                            table: table,
                            id: id,
                            sts: sts,
                        },
                        url: "{{ route('admin.updatestatussoal') }}",
                        success: function(response) {
                            if (response.status == 'success') {
                                toastr.success(response.message);
                                location.reload();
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


        function showModal(question, header, id) {

            $('#modal-form').modal('show');
            $("#mdlisi").html('Get data . . .');

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    question: question,
                    header: header,
                    id: id
                },
                url: "{{ route('admin.getformsoal') }}",
                success: function(response) {
                    $("#mdltitle").html(response.mdltitle);
                    $("#mdlbtnlabel").html(response.btnlabel);
                    $("#mdlisi").html(response.formlist);
                },
                error: function(response) {

                }
            });
        }

        $("#save").click(function(e) {
            Swal.fire({
                title: 'Anda Yakin ?',
                text: "Simpan Data Ini !",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Save it!'
            }).then((result) => {
                var form = $('#frm-data')[0];
                var formData = new FormData(form);
                event.preventDefault();
                // e.preventDefault();

                if (result.value) {
                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        processData: false,
                        contentType: false,
                        data: formData,
                        url: "{{ route('admin.savesoal') }}",
                        success: function(response) {
                            if (response.status == 'success') {
                                location.reload();
                                toastr.success(response.message);
                                $('#modal-form').modal('hide');
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(response) {
                            var errors = response.responseJSON;
                            console.log(errors);

                            let details = response.responseJSON.errors;
                            Object.keys(details).forEach(field => {
                                toastr.error(details[field]);
                            })
                        }
                    });

                }
            });
        });


        function delSoal(table, id) {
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
                        data: {
                            table: table,
                            id: id,
                        },
                        url: "{{ route('admin.hapussoal') }}",
                        success: function(response) {
                            if (response.status == 'success') {
                                toastr.success(response.message);
                                location.reload();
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
