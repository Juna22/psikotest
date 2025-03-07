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
                        
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="dt-table" class="table table-hover table-bordered table-sm" style="width:100%;">                               
                                <thead>
                                    <tr class="table-secondary">
                                        <th class="text-center" width="5%">#</th>
                                        <th class="text-center" width="10%">Kode</th>
                                        <th class="text-center" width="20%">Title</th>
                                        <th class="text-center" width="10%">Start</th>
                                        <th class="text-center" width="10%">End</th>
                                        <th class="text-center" width="25%">Deskripsi</th>
                                        <th class="text-center" width="10%">Action</th>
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
                    url: "{{ route('evaluationmt.index') }}",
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
                        data: 'code',
                        name: 'code',
                    },
                    {
                        data: 'title',
                        name: 'title',
                    },
                    {
                        className: "text-center",
                        data: 'date_start',
                        name: 'date_start'
                    },                    
                    {
                        className: "text-center",
                        data: 'date_end',
                        name: 'date_end'
                    },
                    {
                        data: 'description',
                        name: 'description'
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
                            url: "{{ url('admin/evaluation/') }}" + '/' + id,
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
