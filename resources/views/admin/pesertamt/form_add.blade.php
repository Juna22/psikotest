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
                        <!-- <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="password" class="form-control form-control-sm @error('password') is-invalid @enderror" id="password" value="{{ old('password', isset($password) ? $password : '') }}">
                                        <div class="input-group-append" style="cursor: pointer;" onclick="regenerate()">
                                            <span class="input-group-text"><i class="fas fa-redo text-danger"></i></span>
                                        </div>
                                        @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-19">
                                <div style="margin-top: 40px;">
                                    <span class="text-danger">* Password berlaku untuk semua user yang akan di
                                        input</span>
                                </div>
                            </div>
                        </div>
                        <hr> -->
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">No. KTP</label>
                                    <input type="text" class="form-control nik form-control-sm @error('no_ktp') is-invalid @enderror" placeholder="Cari nomor KTP..." autofocus>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="" class="form-label">&nbsp;</label>
                                    <br>
                                    <button class="btn btn-sm btn-primary" type="button" onclick="cari()">Cari</button>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm" id="table-detail">
                                <thead class="bg-danger">
                                    <tr class="text-center">
                                        <th width="20%">No. Ktp</th>
                                        <th width="10%">ID Karyawan</th>
                                        <th width="20%">Nama</th>
                                        <th width="18%">Email</th>
                                        <th width="15%">Username</th>
                                        <th width="7%">Gender</th>
                                        <th width="10%">_</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="7" class="text-center">Data Kosong</td>
                                    </tr>
                                </tbody>
                            </table>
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

<div class="modal fade modal-form" id="modal-form">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Data Peserta MT <span id="subtitle"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-3 col-sm-3 col-xs-12">
                        <div class="profile_img mb-2">
                            <div id="crop-avatar">
                                <img class="img-responsive avatar-view" style="border: 5px solid #555;border-radius : 5%;" src="http://192.168.50.248/HRMS-Arwana/photos/user.png"
                                    alt="Avatar" title="Change the avatar">
                            </div>
                        </div>
                        <h3 id="name" style="font-weight: lighter;">Achmad Junaidi</h3>
                        <strong id="nik" class="text-primary">P523120725</strong>
                        <br>
                        <span style="font-size: small;"><i class="fa fa-phone"></i>&nbsp; 082245862292</span>
                        <br>
                        <span style="font-size: small;"><i class="fa fa-map-marker-alt"></i>&nbsp; Jln. Sastrorini No. 13, Dsn. Tundan RT. 01 Rw. 03, Ds. Purwotengah, Kec. Papar, Kab. Kediri</span>
                    </div>
                    <div class="col-md-9 col-sm-9 col-xs-12">
                        <div class="profile_title mb-3" style="background-color: #f7f7f7; padding: 5px;">
                            <h3>Profile</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;"> Nama Lengkap</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="name">Achmad Junaidi</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;"> Provinsi</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="province">Jawa Timur</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;"> Agama</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="province">Islam</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;"> Jenis kelamin</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="gender">Laki-Laki</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;"> Email</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="mail">achmadjunaidi005.aj@gmail.com</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;"> Departemen</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="department">HRD</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;"> Status Karyawan</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="status">Permanent</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;">Tempat, Tanggal Lahir</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="ttl">Kediri, 12 Juni 1996</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;">Kenegaraan</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="city">Indonesia</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;">Kota</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="city">Kediri</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;">NIK</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="ktp">3506041206960002</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;">Plant</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="plant">PT. Sinar Karya Duta Abadi (P5)</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;">Level</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="level">Staff</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 style="font-weight: bold;">Tgl Gabung</h6>
                                    </div>
                                    <div class="col-md-8">
                                        : <span id="join_date">01-12-2023</span>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-3">
                                <h6 style="font-weight: bold;"> Nama Lengkap</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="name">Achmad Junaidi</span>
                            </div>
                            <div class="col-md-3">
                                <h6 style="font-weight: bold;">Tempat, Tanggal Lahir</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="ttl">Kediri, 12 Juni 1996</span>
                            </div>
                            <div class="col-md-3">
                                <h6 style="font-weight: bold;"> Provinsi</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="province">Jawa Timur</span>
                            </div>
                            <div class="col-md-3">
                                <h6 style="font-weight: bold;">Kota</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="city">Kediri</span>
                            </div>
                            <div class="col-md-3">
                                <h6 style="font-weight: bold;"> Agama</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="religion">Islam</span>
                            </div>
                            <div class="col-md-3">
                                <h6 style="font-weight: bold;">NIK</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="nik_">3506041206960002</span>
                            </div>
                            <div class="col-md-3">
                                <h6 style="font-weight: bold;"> Jenis Kelamin</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="gender">Laki-Laki</span>
                            </div>
                            <div class="col-md-3">
                                <h6 style="font-weight: bold;">Telepon</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="phone">082245862292</span>
                            </div>
                            <div class="col-md-3">
                                <h6 style="font-weight: bold;"> Email</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="mail">achmadjunaidi005.aj@gmail.com</span>
                            </div>
                            <div class="col-md-3">
                                <h6 style="font-weight: bold;">Plant</h6>
                            </div>
                            <div class="col-md-3">
                                : <span id="phone">PT. Sinar Karya Duta Abadi (P5)</span>
                            </div> -->


                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-default float-right" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
    @endsection


    @push('js')
    <script>
        let dataArr = [];
        var i = 0;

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


        function hapusItem(baris) {
            $("#trdet_ke_" + baris).remove();
            var barisLast2 = $("#barisLast").val();
            $("#barisLast").val(parseInt(barisLast2) - 1);

            var barisold2 = parseInt(baris) - 1;
            $("#linkremove" + barisold2).show();
        }

        function cari() {
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    nik: $(".nik").val()
                },
                url: "http://192.168.50.248/HRMS-Arwana/public/api/fetch-employee-data",
                success: function(response) {

                    if (response.message == 'Data Found') {
                        if (dataArr.length == 0) {
                            $('#table-detail tbody').html('');
                            newRow(response);
                            $(".nik").val('');
                        } else {
                            let obj = dataArr.find(x => x.nik == $(".nik").val());
                            if (obj) {
                                alert('Data sudah ada');
                            } else {
                                newRow(response);
                                $(".nik").val('');
                            }
                        }
                    } else {
                        alert('Data tidak ditemukan di HRMS');
                    }

                },
                error: function(response) {

                }
            });
        }

        $('#table-detail tbody').on('click', '.btnDelete', function() {
            $(this).closest('tr').remove();
        });

        function getEmployee(params) {
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    code: params
                },
                url: "http://192.168.50.248/HRMS-Arwana/public/api/fetch-employee-info",
                success: function(response) {
                    $('#modal-form').modal('show');
                }
            });
        }


        function newRow(response) {
            var employee = response.employee;
            var user = response.user;
            var username = (user != null) ? user.username : "";
            dataArr = [...dataArr, employee];

            var html = '';
            html += '<tr>';
            html += '<td><input type="text" class="form-control form-control-sm" value="' + employee.nik + '" name="users[' + i + '][no_ktp]" readonly></td>';
            html += '<td><input type="text" class="form-control form-control-sm" value="' + employee.code + '" name="users[' + i + '][id_karyawan]" readonly></td>';
            html += '<td><input type="text" class="form-control form-control-sm" value="' + employee.full_name + '" name="users[' + i + '][name]"></td>';
            html += '<td><input type="text" class="form-control form-control-sm" value="' + employee.email + '" name="users[' + i + '][email]"></td>';
            html += '<td><input type="text" class="form-control form-control-sm" placeholder="Username" value="' + username + '" name="users[' + i + '][username]" autofocus></td>';
            html += '<td><input type="text" class="form-control form-control-sm" value="' + employee.gender + '" name="users[' + i + '][jns_kelamin]" readonly></td>';
            html += '<td class="text-center"><button class="btn btn-xs btn-primary" type="button" onclick="getEmployee(`' + employee.code + '`)"><i class="fa fa-eye"></i></button> &nbsp;<button class="btn btn-xs btn-danger btnDelete" type="button"><i class="fa fa-trash"></i></button></td>';
            $('#table-detail tbody').append(html);

            i++;
        }
    </script>
    @endpush