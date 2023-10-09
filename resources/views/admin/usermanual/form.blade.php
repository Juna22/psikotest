@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@include('admin.users.menu')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i>
                            {!! $head_title !!}
                        </h3>

                        <div class="card-tools">
                            <div class="btn-group">
                                <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/usermanual') }}">
                                    &laquo; Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                    <form id="frm-data" class="form-horizontal" method="POST" action="{{ $action }}">
                        <div class="card-body">
                            {!! $method !!}
                            @csrf

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="instruction">Instruction :</label>
                                        <textarea id="summernote" name="instruction">{{ old('instruction', isset($data->instruction) ? $data->instruction : '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer clearfix">
                            {!! $button_aksi !!}
                        </div>
                    </form>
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

        function regenerate() {
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {},
                url: "{{ route('regeneratepass') }}",
                success: function(response) {
                    $("#password").val(response.newgen);
                },
                error: function(response) {

                }
            });
        }
    </script>
@endpush
