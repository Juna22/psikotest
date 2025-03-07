@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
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
                            <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/mtsoal') }}">
                                &laquo; Kembali
                            </a>
                        </div>
                    </div>
                </div>
                <form id="frm-data" class="form-horizontal" method="POST" action="{{ $action }}">
                    {!! $method !!}
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-4 mb-2">
                                <div class="form-group">
                                    <label for="" class="form-label">Category Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Category Name..." value=" {{ old('name', isset($data->name) ? $data->name : '') }}">
                                </div>
                            </div>

                            <div class="col-lg-4 mb-2">
                                <div class="form-group">
                                    <label for="" class="form-label">Duration</label>
                                    <div class="input-group mb-3">
                                        <input type="number" class="form-control text-right" name="duration" placeholder="0" value="{{ old('duration', isset($data->duration) ? $data->duration : '') }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text">Menit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 mb-2">
                                <div class="form-group">
                                    <label for="" class="form-label">Ordering</label>
                                    <input type="number" class="form-control text-right" name="ordering" placeholder="0" value="{{ old('ordering', isset($data->ordering) ? $data->ordering : '') }}">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label for="" class="form-label">Instruction</label>
                            <textarea id="summernote" name="instruction" @error('instruction') is-invalid @enderror>
                            {{ old('instruction', isset($data->instruction) ? $data->instruction : '') }}
                            </textarea>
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


    $(document).ready(function() {

    });
</script>
@endpush