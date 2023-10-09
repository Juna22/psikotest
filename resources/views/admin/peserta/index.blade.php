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
                                @if ($access_user->add == 't')
                                    <a class="btn btn-primary btn-sm" type="button"
                                        href="{{ url('admin/peserta/create') }}"><i
                                            class="fa fa-plus-circle"></i>&nbsp;Tambah
                                    </a>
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
                                        <th class="text-center" width="50px">Plant</th>
                                        <th>Nama</th>
                                        <th width="100px">ID Karyawan</th>
                                        <th width="125px">No. Ktp</th>
                                        <th width="155px">Email</th>
                                        <th width="60px" class="text-center">Gender</th>
                                        <th class="text-center" width="50px">Aktif</th>
                                        <th class="text-center" width="70px">Action</th>
                                    </tr>
                                </thead>
                            </table>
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

        $(document).ready(function() {

            var table = $('#dt-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('peserta.index') }}",
                    type: 'GET',
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: "text-center"
                    },
                    {
                        data: 'plant',
                        name: 'plant',
                        className: "text-center"
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'id_karyawan',
                        name: 'id_karyawan'
                    },
                    {
                        data: 'no_ktp',
                        name: 'no_ktp'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'jns_kelamin',
                        name: 'jns_kelamin',
                        className: "text-center"
                    },
                    {
                        data: 'status',
                        name: 'status',
                        className: "text-center"
                    },
                    {
                        className: "text-center",
                        name: 'action',
                        data: 'action'
                    },
                ]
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
                            url: "{{ url('admin/peserta/') }}" + '/' + id,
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
