@php
    $oldgroup = old('group_kode');
    
    $out_cbo = '<option value="">...</option>';
    if ($arr_jabs):
        foreach ($arr_jabs as $lv) {
            $out_cbo .= '<option value="' . $lv->lvl_kode . '">' . $lv->lvl_nama . '</option>';
        }
    endif;
@endphp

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
                                <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/datatestgroup') }}">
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
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="tgl_mulai">Tgl Mulai</label>
                                                <input type="date" name="tgl_mulai"
                                                    class="form-control form-control-sm @error('tgl_mulai') is-invalid @enderror"
                                                    id="tgl_mulai" placeholder="Tgl Mulai"
                                                    value="{{ old('tgl_mulai', isset($data->tgl_mulai) ? $data->tgl_mulai : '') }}"
                                                    required {{ $fl_readonly_mulai }}>
                                                @error('tgl_mulai')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="jam_mulai">&nbsp;</label>
                                                <input type="time" name="jam_mulai"
                                                    class="form-control form-control-sm @error('jam_mulai') is-invalid @enderror"
                                                    id="jam_mulai" placeholder="Jam"
                                                    value="{{ old('jam_mulai', isset($data->jam_mulai) ? $data->jam_mulai : '') }}"
                                                    required {{ $fl_readonly_mulai }}>
                                                @error('jam_mulai')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="tgl_selesai">Tgl Selesai</label>
                                                <input type="date" name="tgl_selesai"
                                                    class="form-control form-control-sm @error('tgl_selesai') is-invalid @enderror"
                                                    id="tgl_selesai" placeholder="Tgl Selesai"
                                                    value="{{ old('tgl_selesai', isset($data->tgl_selesai) ? $data->tgl_selesai : '') }}"
                                                    required>
                                                @error('tgl_selesai')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="jam_selesai">&nbsp;</label>
                                                <input type="time" name="jam_selesai"
                                                    class="form-control form-control-sm @error('jam_selesai') is-invalid @enderror"
                                                    id="jam_selesai" placeholder="Jam"
                                                    value="{{ old('jam_selesai', isset($data->jam_selesai) ? $data->jam_selesai : '') }}"
                                                    required>
                                                @error('jam_selesai')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="kode_batch">Kode Batch</label>
                                                <input type="text" name="kode_batch"
                                                    class="form-control form-control-sm @error('kode_batch') is-invalid @enderror"
                                                    id="kode_batch" placeholder="Kode Batch" value="{{ $kode_batch }}"
                                                    readonly>
                                                @error('kode_batch')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="group_kode">Group Test</label>
                                                <select name="group_kode"
                                                    class="form-control select2 form-control-sm @error('group_kode') is-invalid @enderror"
                                                    id="group_kode" style="width: 100%;"
                                                    onchange="ReloadTest(this.id,this.value)" required>
                                                    @if (empty($fl_readonly_mulai))
                                                        <option value="">...</option>
                                                    @endif
                                                    @if ($arr_groups)
                                                        @php
                                                            foreach ($arr_groups as $gr) {
                                                                $selected = old('group_kode', isset($data->group_kode) ? $data->group_kode : '') == $gr->gth_kode ? 'selected' : '';
                                                                echo '<option value="' . $gr->gth_kode . '" ' . $selected . '>' . $gr->gth_nama . '</option>';
                                                            }
                                                        @endphp
                                                    @endif

                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="keterangan">Keterangan</label>
                                                <input type="text" name="keterangan"
                                                    class="form-control form-control-sm @error('keterangan') is-invalid @enderror"
                                                    id="keterangan" placeholder="Keterangan"
                                                    value="{{ old('keterangan', isset($data->keterangan) ? $data->keterangan : '') }}"
                                                    required>
                                                @error('keterangan')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-5">
                                    <div class="row">
                                        <div class="col-md-12">

                                            <div class="table-responsive" id="data-test">
                                                {!! $tabletest !!}
                                            </div>
                                        </div>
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
@endsection



@push('js')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function ReloadTest(id, val) {
            $("#data-test").html('');
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    kode: val
                },
                url: "{{ route('loadtabletest') }}",
                success: function(response) {
                    $("#data-test").html(response.tablelist);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        }

        $(document).ready(function() {

            if ('{{ $oldgroup }}' != '') {
                ReloadTest('id', '{{ $oldgroup }}');
            }
        });
    </script>
@endpush
