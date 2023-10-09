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
                                <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/peserta') }}">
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
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="no_ktp">No. Ktp</label>
                                        <input type="text" name="no_ktp" maxlength="16"
                                            class="form-control form-control-sm @error('no_ktp') is-invalid @enderror"
                                            id="no_ktp" placeholder="No. Ktp"
                                            value="{{ old('no_ktp', isset($data->no_ktp) ? $data->no_ktp : '') }}"
                                            {{ $fl_readonly }} onkeyup="hanyanumerik(this.id,this.value);">
                                        @error('no_ktp')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="id_karyawan">ID Karyawan</label>
                                        <input type="text" name="id_karyawan"
                                            class="form-control form-control-sm @error('id_karyawan') is-invalid @enderror"
                                            id="id_karyawan" placeholder="ID Karyawan"
                                            value="{{ old('id_karyawan', isset($data->id_karyawan) ? $data->id_karyawan : '') }}">
                                        @error('id_karyawan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="name">Nama Lengkap</label>
                                        <input type="text" name="name"
                                            class="form-control form-control-sm @error('name') is-invalid @enderror"
                                            id="name" placeholder="Nama Lengkap"
                                            value="{{ old('name', isset($data->name) ? $data->name : '') }}">
                                        @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="tgl_lahir">Tgl Lahir</label>
                                                <input type="date" name="tgl_lahir"
                                                    class="form-control form-control-sm @error('tgl_lahir') is-invalid @enderror"
                                                    id="tgl_lahir" placeholder="Tgl Lahir"
                                                    value="{{ old('tgl_lahir', isset($data->tgl_lahir) ? $data->tgl_lahir : '') }}">
                                                @error('tgl_lahir')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jns_kelamin">Jenis Kelamin</label>
                                                <select name="jns_kelamin"
                                                    class="form-control select2 form-control-sm @error('jns_kelamin') is-invalid @enderror"
                                                    id="jns_kelamin" style="width: 100%;">
                                                    <option value="">...</option>

                                                    @if ($arr_genders)
                                                        @php
                                                            foreach ($arr_genders as $gnkode => $gnnama) {
                                                                $selected = old('jns_kelamin', isset($data->jns_kelamin) ? $data->jns_kelamin : '') == $gnkode ? 'selected' : '';
                                                                echo '<option value="' . $gnkode . '" ' . $selected . '>' . $gnnama . '</option>';
                                                            }
                                                        @endphp
                                                    @endif

                                                </select>
                                                @error('jns_kelamin')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" name="phone"
                                            class="form-control form-control-sm @error('phone') is-invalid @enderror"
                                            id="phone" placeholder="Phone"
                                            value="{{ old('phone', isset($data->phone) ? $data->phone : '') }}">
                                        @error('phone')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="plant">Plant</label>
                                        <select name="plant"
                                            class="form-control select2 form-control-sm @error('plant') is-invalid @enderror"
                                            id="plant" style="width: 100%;">
                                            <option value="">...</option>
                                            @if ($arr_plants)
                                                @php
                                                    foreach ($arr_plants as $pl) {
                                                        $selected = old('plant', isset($data->plant) ? $data->plant : '') == $pl->plant_code ? 'selected' : '';
                                                        echo '<option value="' . $pl->plant_code . '" ' . $selected . '>' . $pl->plant_code . ' - ' . $pl->plant . '</option>';
                                                    }
                                                @endphp
                                            @endif

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">

                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" name="email"
                                            class="form-control form-control-sm @error('email') is-invalid @enderror"
                                            id="email" placeholder="Email"
                                            value="{{ old('email', isset($data->email) ? $data->email : '') }}">
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <input type="username" name="username"
                                            class="form-control form-control-sm @error('username') is-invalid @enderror"
                                            id="username" placeholder="Username"
                                            value="{{ old('username', isset($data->username) ? $data->username : '') }}">
                                        @error('username')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="row">

                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label for="password">Password</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" name="password"
                                                        class="form-control form-control-sm @error('password') is-invalid @enderror"
                                                        id="password" placeholder="{{ $lbl_pass }}"
                                                        value="{{ old('password') }}">
                                                    <div class="input-group-append" style="cursor: pointer;"
                                                        onclick="regenerate()">
                                                        <span class="input-group-text"><i
                                                                class="fas fa-redo text-danger"></i></span>
                                                    </div>
                                                    @error('password')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select name="status"
                                                    class="form-control select2 form-control-sm @error('status') is-invalid @enderror"
                                                    id="status" style="width: 100%;">
                                                    @php
                                                        $arr_status = ['' => '...', 'Y' => 'AKTIF', 'N' => 'TIDAK AKTIF'];
                                                        if ($arr_status) {
                                                            foreach ($arr_status as $sts => $stsval) {
                                                                $selected = old('status', isset($data->status) ? $data->status : '') === $sts ? 'selected' : '';
                                                                echo '<option value="' . $sts . '" ' . $selected . '>' . $stsval . '</option>';
                                                            }
                                                        }
                                                    @endphp
                                                </select>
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
