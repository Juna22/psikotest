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
                                        <th class="text-center" width="10%">#</th>
                                        <th class="text-center" width="50%px">Kategori Penilaian</th>
                                        <th class="text-center" width="30%">Peruntukan</th>
                                        <th class="text-center" width="10%">Action</th>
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
                                <label for="plant_code">Kategori Penilaian</label>
                                <input type="text" name="category"
                                    class="form-control form-control-sm @error('category') is-invalid @enderror"
                                    id="category" placeholder="Nama kategori..." value="{{ old('category') }}">
                                @error('category')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="used">Peruntukan</label>
                                <select name="used" class="form-control form-control-sm slc">
                                    <option value=""></option>
                                    <option value="mt">MANAGEMENT TRAINEE</option>
                                    <option value="t">TRAINER</option>
                                </select>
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

            // $("input[id='category']").removeAttr('readonly');
            // $("input[class='slc']").removeAttr('readonly');

            $('#subtitle').html($aksi);

            if ($aksi == 'Add') {
                $('#save').show();
                $('#update').hide();
            } else if ($aksi == 'Edit') {
                // $("input[id='category']").attr('readonly', 'readonly');
                $('#save').hide();
                $('#update').show();
            } else {
                // $("input[id='category']").attr('readonly', 'readonly');
                // $("input[class='slc']").attr('readonly', 'readonly');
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
                    url: "{{ route('evaluationcategory.index') }}",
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
                        data: 'category',
                        name: 'category',
                    },
                    {
                        className: "text-center",
                        data: 'used',
                        name: 'used'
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
                            url: "{{ route('evaluationcategory.store') }}",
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
                    url: "{{ url('admin/evaluationcategory') }}" + '/' + id + '/edit',
                    success: function(data) {
                        $("input[id='id'").val(id);
                        $("input[id='category']").val(data.category);
                        $(".slc").val(data.used).change();
                        $('#modal-form').modal('show');
                    },
                    error: function(response) {
                        var errors = response.responseJSON;
                        console.log(errors.message);
                    }
                });
            });

            // $('body').on('click', '.view', function() {
            //     var id = $(this).data("id");
            //     reset_form('View');
            //     $.ajax({
            //         type: "GET",
            //         dataType: "json",
            //         url: "{{ url('admin/evaluationcategory') }}" + '/' + id + '/edit',
            //         success: function(data) {
            //             $("input[id='id'").val(id);
            //             $("input[id='category']").val(data.category);
            //             $(".slc").val(data.used).change();
            //             $('#modal-form').modal('show');
            //         },
            //         error: function(response) {
            //             var errors = response.responseJSON;
            //             console.log(errors.message);
            //         }
            //     });
            // });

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
                            url: "{{ url('admin/evaluationcategory/') }}" + '/' + id,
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
                            url: "{{ url('admin/evaluationcategory/') }}" + '/' + id,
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
