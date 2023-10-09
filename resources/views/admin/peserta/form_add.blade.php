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
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <div class="input-group mb-3">
                                            <input type="text" name="password"
                                                class="form-control form-control-sm @error('password') is-invalid @enderror"
                                                id="password"
                                                value="{{ old('password', isset($password) ? $password : '') }}">
                                            <div class="input-group-append" style="cursor: pointer;" onclick="regenerate()">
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
                                <div class="col-md-10">
                                    <div style="margin-top: 40px;">
                                        <span class="text-danger">* Password berlaku untuk semua user yang akan di
                                            input</span>
                                    </div>
                                </div>
                            </div>


                            @php
                                $out_cbo = '<option value="">...</option>';
                                if ($arr_plants):
                                    foreach ($arr_plants as $pl) {
                                        $out_cbo .= '<option value="' . $pl->plant_code . '">' . $pl->plant_code . '</option>';
                                    }
                                endif;
                                
                                $cbo_genders = '<option value="">...</option>';
                                if ($arr_genders):
                                    foreach ($arr_genders as $gid => $gnm) {
                                        $cbo_genders .= '<option value="' . $gid . '">' . $gid . '</option>';
                                    }
                                endif;
                            @endphp

                            <div class="row">
                                <div class="col-md-12 mt-2">
                                    <div class="table-responsive">
                                        <table id="tabeldetail"
                                            class="table table-sm table-bordered table-condensed table-hover">
                                            <tr>
                                                <th class="text-center" style="width: 3%;">
                                                    <a href="javascript:void(0)" class="btn btn-default btn-xs"
                                                        onClick="tambahItem()"><span
                                                            class="fas fa-plus text-success"></span></a>
                                                </th>
                                                <th class="text-center" style="width: 7%">Plant</th>
                                                <th class="text-center" style="width: 14%">No. KTP</th>
                                                <th class="text-center" style="width: 12%">ID Karyawan</th>
                                                <th class="text-left" style="width: 22%">Nama Lengkap</th>
                                                <th class="text-left" style="width: 15%">Username</th>
                                                <th class="text-left" style="width: 16%">Email</th>
                                                <th class="text-left" style="width: 11%">Jns Kelamin</th>
                                            </tr>

                                            @php
                                                $baris = 0;
                                                if (!empty(old('plant'))) {
                                                    foreach (old('plant') as $key => $value) {
                                                        $out_cbo_old = '<option value="">...</option>';
                                                        if ($arr_plants):
                                                            foreach ($arr_plants as $pl) {
                                                                $selected = $value == $pl->plant_code ? 'selected' : '';
                                                                $out_cbo_old .= '<option value="' . $pl->plant_code . '" ' . $selected . '>' . $pl->plant_code . '</option>';
                                                            }
                                                        endif;
                                                
                                                        $cbo_genders_old = '<option value="">...</option>';
                                                        if ($arr_genders):
                                                            foreach ($arr_genders as $gid => $gnm) {
                                                                $selected = old('jns_kelamin')[$key] == $gid ? 'selected' : '';
                                                                $cbo_genders_old .= '<option value="' . $gid . '" ' . $selected . '>' . $gid . '</option>';
                                                            }
                                                        endif;
                                                
                                                        $hideremove = count(old('plant')) == $baris + 1 ? 'style=""' : 'style="display: none;"';
                                                
                                                        echo '<tr id="trdet_ke_' .
                                                            $baris .
                                                            '">
                                                                    <td class="text-center">
                                                                        <div id="linkremove' .
                                                            $baris .
                                                            '" ' .
                                                            $hideremove .
                                                            '>
                                                                            <a href="javascript:void(0)" class="btn btn-default btn-xs"
                                                                                onclick="hapusItem(' .
                                                            $baris .
                                                            ')">
                                                                                <span class="fas fa-trash text-danger"></span>
                                                                            </a>
                                                                        </div>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <select name="plant[' .
                                                            $baris .
                                                            ']" class="form-control  form-control-sm"
                                                                            id="plant_' .
                                                            $baris .
                                                            '" required>
                                                                            ' .
                                                            $out_cbo_old .
                                                            '
                                                                        </select>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <input type="text" name="no_ktp[' .
                                                            $baris .
                                                            ']" maxlength="16"
                                                                            class="form-control form-control-sm" id="no_ktp_' .
                                                            $baris .
                                                            '"
                                                                            placeholder="No. Ktp" onkeyup="hanyanumerik(this.id,this.value);"
                                                                            required value="' .
                                                            old('no_ktp')[$key] .
                                                            '">
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <input type="text" name="id_karyawan[' .
                                                            $baris .
                                                            ']"
                                                                            class="form-control form-control-sm" id="id_karyawan_' .
                                                            $baris .
                                                            '"
                                                                            placeholder="ID Karyawan" value="' .
                                                            old('id_karyawan')[$key] .
                                                            '">
                                                                    </td>
                                                                    <td class="text-left">
                                                                        <input type="text" name="name[' .
                                                            $baris .
                                                            ']"
                                                                            class="form-control form-control-sm" id="name_' .
                                                            $baris .
                                                            '"
                                                                            placeholder="Nama Lengkap" required value="' .
                                                            old('name')[$key] .
                                                            '">
                                                                    </td>
                                                                    <td class="text-left">
                                                                        <input type="text" name="username[' .
                                                            $baris .
                                                            ']"
                                                                            class="form-control form-control-sm" id="username_' .
                                                            $baris .
                                                            '"
                                                                            placeholder="Username" required value="' .
                                                            old('username')[$key] .
                                                            '">
                                                                    </td>
                                                                    <td class="text-left">
                                                                        <input type="email" name="email[' .
                                                            $baris .
                                                            ']"
                                                                            class="form-control form-control-sm" id="email_' .
                                                            $baris .
                                                            '"
                                                                            placeholder="Email" value="' .
                                                            old('email')[$key] .
                                                            '">
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <select name="jns_kelamin[' .
                                                            $baris .
                                                            ']" class="form-control  form-control-sm"
                                                                            id="jns_kelamin_' .
                                                            $baris .
                                                            '" required>
                                                                            ' .
                                                            $cbo_genders_old .
                                                            '
                                                                        </select>
                                                                    </td>
                                                                </tr>';
                                                
                                                        ++$baris;
                                                    }
                                                }
                                            @endphp

                                        </table>
                                        <input type="hidden" id="barisLast" value="{{ $baris }}" readonly>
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


        function tambahItem() {
            var barisLast = $("#barisLast").val();
            var baris = 0;
            var baris = parseInt(barisLast) + 1;
            var barisold = parseInt(barisLast) - 1;

            var table = document.getElementById("tabeldetail");

            var row = table.insertRow(baris);
            row.setAttribute("id", "trdet_ke_" + barisLast);
            $("#barisLast").val(parseInt(barisLast) + 1);
            var kol0 = row.insertCell(0);
            var kol1 = row.insertCell(1);
            var kol2 = row.insertCell(2);
            var kol3 = row.insertCell(3);
            var kol4 = row.insertCell(4);
            var kol5 = row.insertCell(5);
            var kol6 = row.insertCell(6);
            var kol7 = row.insertCell(7);

            kol0.innerHTML = '<div id="linkremove' + barisLast +
                '"><a href="javascript:void(0)" class="btn btn-default btn-xs" onclick="hapusItem(' + barisLast +
                ')"><span class="fas fa-trash text-danger"></span></a></div>';
            kol1.innerHTML = '<select class="form-control form-control-sm" name="plant[' + barisLast +
                ']" id="plant_' + barisLast +
                '" required>{!! $out_cbo !!}</select>';
            kol2.innerHTML = '<input class="form-control form-control-sm" type="text" name="no_ktp[' + barisLast +
                ']" id="no_ktp_' + barisLast +
                '" placeholder = "No. Ktp" onkeyup = "hanyanumerik(this.id,this.value);" maxlength="16" required>';
            kol3.innerHTML = '<input type="text" class="form-control form-control-sm" name="id_karyawan[' + barisLast +
                ']" id="id_karyawan_' +
                barisLast + '" placeholder="ID karyawan">';
            kol4.innerHTML = '<input class="form-control form-control-sm" name="name[' + barisLast +
                ']" id="name_' + barisLast + '" type="text" placeholder="Nama Lengkap" required>';
            kol5.innerHTML = '<input class="form-control form-control-sm" name="username[' + barisLast +
                ']" id="username_' + barisLast + '" type="text" placeholder="Username" required>';
            kol6.innerHTML = '<input class="form-control form-control-sm" name="email[' + barisLast +
                ']" id="email_' + barisLast + '" type="email" placeholder="Email">';
            kol7.innerHTML = '<select class="form-control form-control-sm" name="jns_kelamin[' + barisLast +
                ']" id="jns_kelamin_' + barisLast +
                '" required>{!! $cbo_genders !!}</select>';

            $("#linkremove" + barisold).hide();
        }



        function hapusItem(baris) {
            $("#trdet_ke_" + baris).remove();
            var barisLast2 = $("#barisLast").val();
            $("#barisLast").val(parseInt(barisLast2) - 1);

            var barisold2 = parseInt(baris) - 1;
            $("#linkremove" + barisold2).show();
        }
        $(document).ready(function() {
            // tambahItem();
        });
    </script>
@endpush
