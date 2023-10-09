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
                                <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/soaltest') }}">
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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="kat_nama">Category Name</label>
                                        <input type="text" name="kat_nama"
                                            class="form-control form-control-sm @error('kat_nama') is-invalid @enderror"
                                            id="kat_nama" placeholder="Category Name"
                                            value="{{ old('kat_nama', isset($data->kat_nama) ? $data->kat_nama : '') }}">
                                        @error('kat_nama')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="kat_times">Default Duration (m)</label>
                                        <input type="text" name="kat_times"
                                            class="form-control form-control-sm @error('kat_times') is-invalid @enderror"
                                            id="kat_times" placeholder="Duration"
                                            value="{{ old('kat_times', isset($data->kat_times) ? $data->kat_times : '') }}"
                                            onkeyup="hanyanumerik(this.id,this.value);">
                                        @error('kat_times')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="kat_seq">Ordering</label>
                                        <input type="text" name="kat_seq"
                                            class="form-control form-control-sm @error('kat_seq') is-invalid @enderror"
                                            id="kat_seq" placeholder="Ordering"
                                            value="{{ old('kat_seq', isset($data->kat_seq) ? $data->kat_seq : '') }}"
                                            onkeyup="hanyanumerik(this.id,this.value);">
                                        @error('kat_seq')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col md-8">
                                    <div class="form-group">
                                        <label for="kat_desc">Instruction</label>
                                        <textarea id="summernote" name="kat_desc" @error('kat_desc') is-invalid @enderror>
                                            {{ old('kat_desc', isset($data->kat_desc) ? $data->kat_desc : '') }}
                                      </textarea>

                                        @error('kat_desc')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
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
