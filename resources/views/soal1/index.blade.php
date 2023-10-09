@extends('layouts.app')
@include('layouts.action-ajax')
@section('content')
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Daftar Soal</h2>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                                aria-expanded="false"><i class="fa fa-wrench"></i></a>
                            <ul class="dropdown-menu" role="menu">
                                <li><a href="#">Settings 1</a>
                                </li>
                                <li><a href="#">Settings 2</a>
                                </li>
                            </ul>
                        </li>
                        <li><a class="close-link"><i class="fa fa-close"></i></a>
                        </li>
                    </ul>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="table-responsive">
                        <table id="dtlist" class="table table-striped table-bordered" style="width: 100%">
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Soal</th>
                                    <th>Kunci Jawaban</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                        </table>
                        <div class="x_content">
                            <div class="btn-group">
                                @if ($access_user->view == 't')
                                    <button class="btn btn-primary" type="button" id="tambah" data-toggle="modal"
                                        data-target=".formAdd"><i class="fa fa-plus-circle"></i>&nbsp;TAMBAH</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Form --->
    <div class="modal fade formAdd" id="frmAdd" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Form Add Soal</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_panel">
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="x_content">
                                        <form id="frm-add" data-parsley-validate
                                            class="form-horizontal form-label-left">
                                            @csrf
                                            <input type="hidden" id="id" class="form-control col-md-7 col-xs-12"
                                                name="id" required="required">
                                            <div class="item form-group">
                                                <label id="soal"
                                                    class="control-label col-md-3 col-sm-3 col-xs-12">Soal <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <input type="text" id="soal"
                                                        class="form-control col-md-7 col-xs-12" name="soal"
                                                        required="required">
                                                </div>
                                            </div>
                                            <div class="item form-group">
                                                <label id="kunci_jawaban"
                                                    class="control-label col-md-3 col-sm-3 col-xs-12">Kunci Jawaban <span
                                                        class="required">*</span>
                                                </label>
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <input type="text" id="kunci_jawaban"
                                                        class="form-control col-md-7 col-xs-12" name="kunci_jawaban"
                                                        required="required">
                                                </div>
                                            </div>

                                            <div class="ln_solid"></div>
                                            <div class="form-group">
                                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                    <button type="button" id="save"
                                                        class="btn btn-success">Save</button>
                                                    <button type="button" id="update"
                                                        class="btn btn-success">Update</button>
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </form>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
        $('#tambah').click(function() {
            $(this).closest('form').find(
                "input[type=text], textarea,select").val("");
            $('#save').show();
            $('#update').hide();
        });

        $(document).ready(function() {

            var table = $('#dtlist').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('soal1.index') }}",
                    type: 'GET',
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'soal',
                        name: 'soal'
                    },
                    {
                        data: 'kunci_jawaban',
                        name: 'kunci_jawaban'
                    },
                    {
                        className: "text-center",
                        name: 'action',
                        data: 'action'
                    },
                ]
            });

            $("#save").click(function(e) {
                e.preventDefault();
                $(this).html('Save');

                Swal.fire({
                    title: 'Anda Yakin ?',
                    text: "Simpan Data Ini !",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Save it!'
                }).then((result) => {
                    $('#frmAdd').modal('hide');
                    if (result.value) {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            data: $('#frm-add').serialize(),
                            url: "{{ route('soal1.store') }}",
                            success: function(response) {
                                table.ajax.reload(null, false);
                                toastr.success(response.message);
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

                    } else {
                        $('#frmAdd').modal('hide');
                    }
                });
            });

            $('body').on('click', '.edit', function() {
                var id = $(this).data("id");
                $('#save').hide();
                $('#update').show();
                $.ajax({
                    type: "GET",
                    dataType: "json",
                    url: "{{ url('soal1') }}" + '/' + id + '/edit',
                    success: function(data) {
                        $("input[id='id'").val(id);
                        $("input[id='soal']").val(data.soal);
                        $("input[id='kunci_jawaban']").val(data.kunci_jawaban);

                        $('#frmAdd').modal('show');
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        console.log(errors.message);
                    }
                });
            });

            $("#update").click(function(e) {
                e.preventDefault();
                $(this).html('Update');

                var id = $("input[id='id'").val()
                Swal.fire({
                    title: 'Anda Yakin ?',
                    text: "Update Data Ini !",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Save it!'
                }).then((result) => {
                    $('#frmAdd').modal('hide');
                    if (result.value) {
                        console.log(id);
                        $.ajax({
                            type: "PUT",
                            dataType: "json",
                            data: $('#frm-add').serialize(),
                            url: "{{ url('soal1/') }}" + '/' + id,
                            success: function(response) {
                                table.ajax.reload(null, false);

                                toastr.success(response.message);
                            },
                            error: function(response) {
                                var errors = response.responseJSON;
                                console.log(errors);
                                toastr.error(errors.message);
                            }
                        });

                    }
                });
            });



            $('body').on('click', '.delete', function() {
                var id = $(this).data("id");
                Swal.fire({
                    title: 'Anda Yakin ?',
                    text: "Hapus Data Ini !",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.value) {
                        $.ajax({
                            type: "DELETE",
                            dataType: "json",
                            url: "{{ url('soal1/') }}" + '/' + id,
                            success: function(response) {
                                toastr.success(response.message);
                                table.ajax.reload(null, false);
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

        });
    </script>
@endpush
