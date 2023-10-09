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
                                        href="{{ url('admin/datatest/create') }}"><i
                                            class="fa fa-plus-circle"></i>&nbsp;Tambah
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form class="form-horizontal">
                            <div class="form-group row">
                                <label for="date_from" class="col-md-1 col-form-label">From :</label>
                                <div class="col-md-2">
                                    <input type="date" class="form-control form-control-sm" name="date_from"
                                        id="date_from" placeholder="Date From" value="{{ date('Y-m-01') }}">
                                </div>
                                <label for="date_to" class="col-md-1 col-form-label">To :</label>
                                <div class="col-md-2">
                                    <input type="date" class="form-control form-control-sm" name="date_to" id="date_to"
                                        placeholder="Date To" value="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-md-2">
                                    <a class="btn btn-success btn-sm" type="button" href="javascript:void(0)"
                                        onclick="GetData()"><i class="fas fa-search"></i> Go</a>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="50px">#</th>
                                        <th class="text-center" width="90px">Tgl Mulai</th>
                                        <th class="text-center" width="50px">Plant</th>
                                        <th>Nama</th>
                                        <th class="text-center" width="130px">No. KTP</th>
                                        <th width="180px">Level</th>
                                        <th width="250px">Keterangan</th>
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
                    url: "{{ route('datatest.index') }}",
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
                        data: 'mulai',
                        name: 'mulai',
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
                        data: 'no_ktp',
                        name: 'no_ktp',
                        className: "text-center"
                    },
                    {
                        data: 'lvl_nama',
                        name: 'lvl_nama'
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                    {
                        className: "text-center",
                        name: 'action',
                        data: 'action'
                    },
                ]
            });

            GetData();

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
                            url: "{{ url('admin/datatest/') }}" + '/' + id,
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



        function GetData() {

            $('#dt-table').DataTable()
                .ajax.url(
                    "{{ route('datatest.index') }}?date_from=" + $('#date_from').val() + "&date_to=" + $('#date_to').val()
                )
                .load();
        }
    </script>
@endpush
