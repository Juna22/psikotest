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
                            List {{ $head_title }}
                        </h3>

                        <div class="card-tools">
                            <div class="btn-group">
                                @if ($access_user->add == 't')
                                    <button class="btn btn-primary btn-sm" type="button" id="tambah"
                                        onclick="form_tambah()"><i class="fa fa-plus-circle"></i>&nbsp;Tambah</button>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="50px">#</th>
                                        <th class="text-center" width="100px">Level Code</th>
                                        <th>Level Name</th>
                                        <th class="text-right" width="70px">Ordering</th>
                                        <th class="text-center" width="70px">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--Form --->
        <div class="modal fade modal-form" id="modal-form">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $head_title }} - Form <span id="subtitle"></span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form id="frm-data" class="form-horizontal">
                        @csrf
                        <input type="hidden" id="id" class="form-control form-control-sm" name="id"
                            required="required">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="lvl_kode">Level Code</label>
                                <input type="text" name="lvl_kode"
                                    class="form-control form-control-sm @error('lvl_kode') is-invalid @enderror"
                                    id="lvl_kode" placeholder="Plant Code" value="{{ old('lvl_kode') }}">
                                @error('lvl_kode')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="lvl_nama">Level Name</label>
                                <input type="text" name="lvl_nama"
                                    class="form-control form-control-sm @error('lvl_nama') is-invalid @enderror"
                                    id="lvl_nama" placeholder="Level Name" value="{{ old('lvl_nama') }}">
                                @error('lvl_nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="lvl_seq">Ordering</label>
                                <input type="text" name="lvl_seq"
                                    class="form-control form-control-sm @error('lvl_seq') is-invalid @enderror"
                                    id="lvl_seq" placeholder="Level Name" value="{{ old('lvl_seq') }}">
                                @error('lvl_seq')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="save" class="btn btn-sm btn-success float-right"><i
                                    class="fas fa-save"></i>
                                Simpan</button>
                            <button type="button" id="update" class="btn btn-sm btn-success float-right"><i
                                    class="fas fa-save"></i>
                                Ubah</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script type="text/javascript">
        function reset_form($aksi) {

            $("input[id='lvl_kode']").removeAttr('readonly');
            $("input[id='lvl_nama']").removeAttr('readonly');
            $("input[id='lvl_seq']").removeAttr('readonly');

            $('#subtitle').html($aksi);

            if ($aksi == 'Add') {
                $('#save').show();
                $('#update').hide();
            } else if ($aksi == 'Edit') {
                $("input[id='lvl_kode']").attr('readonly', 'readonly');
                $('#save').hide();
                $('#update').show();
            } else {
                $("input[id='lvl_kode']").attr('readonly', 'readonly');
                $("input[id='lvl_nama']").attr('readonly', 'readonly');
                $("input[id='lvl_seq']").attr('readonly', 'readonly');
                $('#save').hide();
                $('#update').hide();
            }
        }

        function form_tambah() {
            reset_form('Add');
            $('#frm-data')[0].reset();
            $('#modal-form').modal('show');
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {

            var table = $('#dt-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('leveljabs.index') }}",
                    type: 'GET',
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'lvl_kode',
                        name: 'lvl_kode',
                        className: 'text-center'
                    },
                    {
                        data: 'lvl_nama',
                        name: 'lvl_nama'
                    },
                    {
                        data: 'lvl_seq',
                        name: 'lvl_seq',
                        className: 'text-right'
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
                    if (result.value) {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            data: $('#frm-data').serialize(),
                            url: "{{ route('leveljabs.store') }}",
                            success: function(response) {
                                if (response.status == 'success') {
                                    table.ajax.reload(null, false);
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

            $('body').on('click', '.edit', function() {
                var id = $(this).data("id");
                reset_form('Edit');
                $.ajax({
                    type: "GET",
                    dataType: "json",
                    url: "{{ url('admin/leveljabs') }}" + '/' + id + '/edit',
                    success: function(data) {
                        $("input[id='id'").val(id);
                        $("input[id='lvl_kode']").val(data.lvl_kode);
                        $("input[id='lvl_nama']").val(data.lvl_nama);
                        $("input[id='lvl_seq']").val(data.lvl_seq);
                        $('#modal-form').modal('show');
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        console.log(errors.message);
                    }
                });
            });

            $('body').on('click', '.view', function() {
                var id = $(this).data("id");
                reset_form('View');
                $.ajax({
                    type: "GET",
                    dataType: "json",
                    url: "{{ url('admin/leveljabs') }}" + '/' + id + '/edit',
                    success: function(data) {
                        $("input[id='id'").val(id);
                        $("input[id='lvl_kode']").val(data.lvl_kode);
                        $("input[id='lvl_nama']").val(data.lvl_nama);
                        $("input[id='lvl_seq']").val(data.lvl_seq);
                        $('#modal-form').modal('show');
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
                    if (result.value) {
                        console.log(id);
                        $.ajax({
                            type: "PUT",
                            dataType: "json",
                            data: $('#frm-data').serialize(),
                            url: "{{ url('admin/leveljabs/') }}" + '/' + id,
                            success: function(response) {
                                if (response.status == 'success') {
                                    table.ajax.reload(null, false);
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
                            url: "{{ url('admin/leveljabs/') }}" + '/' + id,
                            success: function(response) {
                                if (response.status == 'success') {
                                    table.ajax.reload(null, false);
                                    toastr.success(response.message);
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

        });
    </script>
@endpush
