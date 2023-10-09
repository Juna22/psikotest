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

                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            {!! $tabledata !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade modal-form" id="modal-form">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-book"></i> Instruction</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="mdl_isi"
                    style="transform: translate(0,0);max-height: 500px;overflow: auto;padding: 10px;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="instruction">Instruction :</label>
                                <textarea id="instruction" name="instruction"></textarea>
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


        function show(id) {
            $('#modal-form').modal('show');
            $("#mdl_isi").html('Get data . . .');
            $.ajax({
                type: "GET",
                dataType: "json",
                data: {
                    id: id
                },
                url: "{{ url('admin/usermanual') }}" + '/' + id,
                success: function(response) {
                    $("#mdl_isi").html(response.modalisi);
                },
                error: function(response) {

                }
            });
        }

        $(document).ready(function() {

        });
    </script>
@endpush
