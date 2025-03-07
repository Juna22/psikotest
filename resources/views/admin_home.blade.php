@extends('admin_layouts.admin_app')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-danger card-outline">
                <div class="card-body">
                    <div class="form-group row">
                        <p for="opt_individu"  class="col-sm-2 col-form-label">Data test (individu)</p> 
                        <div class="col-md-4">
                            <select name="opt_individu" id="opt_individu" class="form-control">
                                <option value="fore">Next 30 days</option>
                                <option value="back">30 day(s) ago</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0" style="height: 400px;">
                        <table class="table table-head-fixed text-nowrap">
                            <thead>
                                <tr>
                                    <th>Tgl Mulai</th>
                                    <th>Plant</th>
                                    <th>Nama</th>
                                    <th>No. KTP</th>
                                    <th>Level</th>
                                    <th>Keterangan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="listIndividu">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card card-danger card-outline">
                <div class="card-body">
                    <div class="form-group row">
                        <p for="opt_group" class="col-sm-2 col-form-label">Data test (Group)</p> 
                        <div class="col-md-4">
                            <select name="opt_group" id="opt_group" class="form-control">
                                <option value="fore">Next 30 days</option>
                                <option value="back">30 day(s) ago</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0" style="height: 400px;">
                        <table class="table table-head-fixed text-nowrap">
                            <thead>
                                <tr>
                                    <th>Kode Batch</th>
                                    <th>Tgl Mulai</th>
                                    <th>Tgl Selesai</th>
                                    <th>Group Test</th>
                                    <th>Keterangan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="listGroup">
                            </tbody>
                        </table>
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
        listIndividu()
        listGroup()

        $('#opt_group').on('change', function () {
            $("#listGroup").html('Loading Data . . .');
            listGroup()
        })

        $('#opt_individu').on('change', function () {
            $("#listIndividu").html('Loading Data . . .');
            listIndividu()
        })
        
        function listIndividu() {
            
            $.ajax({
                type: "GET",
                dataType: "json",
                data: {
                },
                url: "{{ url('admin/home?data=individu') }}&opt="+ $('#opt_individu').val(),
                success: function(response) {
                    $("#listIndividu").html(response);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        }      

        function listGroup() {
            
            $.ajax({
                type: "GET",
                dataType: "json",
                data: {
                },
                url: "{{ url('admin/home?data=group') }}&opt="+ $('#opt_group').val(),
                success: function(response) {
                    // console.log(response)
                    $("#listGroup").html(response);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        }

    </script>
@endpush
