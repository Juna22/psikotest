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
                            Filter
                        </h3>

                        <div class="card-tools">
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-xs ml-1" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama">Nama</label>
                                    <div class="input-group mb-3">
                                        <input type="text" name="nama" class="form-control form-control-sm"
                                            id="nama" placeholder="Nama" value="" readonly required>
                                        <div class="input-group-append" style="cursor: pointer;" onclick="show_peserta()">
                                            <span class="input-group-text"><i class="fas fa-search text-danger"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="no_ktp">No. Ktp</label>
                                    <input type="text" name="no_ktp" class="form-control form-control-sm" id="no_ktp"
                                        placeholder="No. Ktp" value="" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="id_karyawan">ID Karyawan</label>
                                    <input type="text" name="id_karyawan" class="form-control form-control-sm"
                                        id="id_karyawan" placeholder="ID Karyawan" value="" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-danger btn-sm" type="button" style="margin-top: 32px;"
                                    href="javascript:void(0)" onclick="showHistory()">
                                    <i class="fas fa-search"></i> Show
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i>
                            History Test
                        </h3>

                        <div class="card-tools">
                            <div class="btn-group">
                                <a class="btn btn-danger btn-sm btn-show-pdf" type="button" href="javascript:void(0)" onclick="show_pdf()">
                                    <i class="fas fa-file-pdf"></i> 
                                    Export
                                </a>
                            </div>
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-xs ml-1" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" id="body-timeline">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade modal-form" id="modal-form" data-backdrop="static">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Daftar Peserta Test</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <input type="text" name="txtcari" class="form-control" id="txtcari"
                                        placeholder="Search..." onkeypress="get_peserta()">
                                    <div class="input-group-append" style="cursor: pointer;" onclick="get_peserta()">
                                        <span class="input-group-text"><i class="fas fa-search text-danger"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="isi-modal"
                        style="display:block;max-height:400px;overflow-y:auto;-ms-overflow-style:-ms-autohiding-scrollbar;">
                        <table class="table table-hover table-bordered table-sm" style="width:99%;">
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th>Nama</th>
                                <th class="text-center" width="200px">No. Ktp</th>
                                <th class="text-center" width="150px">ID Karyawan</th>
                                <th width="250px">Email</th>
                                <th class="text-center" width="80px">Plant</th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="modal-pdf">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <iframe id="frame_pdf" src="" style="height:700px;width:100%;border:none;"
                    title="Export Pdf"></iframe>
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


        function show_pdf() {
            if ($('#no_ktp').val()) {
                
                $('#frame_pdf').attr('src', '{{url("/admin/testhistory/exportPdf")}}' + '/' + $('#no_ktp').val())
                $('#modal-pdf').modal('show');
            }
        }
        function show_peserta() {
            $('#modal-form').modal('show');
            $('#txtcari').val('');
        }

        $("#txtcari").keyup(function(e) {
            if (e.keyCode == 13) {
                get_peserta();
            }
        });

        function setUser(name, ktp, id_karyawan) {
            $('#nama').val(name);
            $('#no_ktp').val(ktp);
            $('#id_karyawan').val(id_karyawan);

            $('#modal-form').modal('hide');
        }


        function get_peserta() {
            $("#isi-modal").html('Get data . . .');
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    txtcari: $('#txtcari').val()
                },
                url: "{{ url('admin/datatest/getpesertatest') }}",
                success: function(response) {
                    $("#isi-modal").html(response.pesertalist);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        }

        function showHistory() {

            var no_ktp = $('#no_ktp').val();

            if (no_ktp == '') {
                toastr.error('Peserta belum dipilih!');
                return false;
            }

            $("#body-timeline").html('Get data . . .');
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    no_ktp: $('#no_ktp').val()
                },
                url: "{{ url('admin/testhistory/gethistory') }}",
                success: function(response) {
                    $("#body-timeline").html(response.testhistory);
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
