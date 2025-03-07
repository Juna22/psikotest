@php
    
    date_default_timezone_set('Asia/Jakarta');
    
    if (session()->has('ses_timer_ist_9') == true) {
        if (strtotime(date('Y-m-d H:i:s')) < strtotime(session()->get('ses_timer_ist_9'))) {
            $ses_timer_ist_9 = session()->get('ses_timer_ist_9');
            $ses_ingat_soal = session()->get('ses_ingat_soal');
        } else {
            $ses_timer_ist_9 = '0';
            $ses_ingat_soal = '';
            session()->forget(['ses_timer_ist_9', 'ses_ingat_soal']);
        }
    } else {
        $ses_timer_ist_9 = '0';
        $ses_ingat_soal = '';
    }
    
@endphp


@extends('layouts.app')
@include('layouts.action-ajax')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title text-danger">
                        <i class="fas fa-user-edit"></i> {{ $det_->soal_info->kat_nama }}
                    </h3>
                </div>

                <div class="card-body" id="ts_body">
                    {!! $ts_body !!}
                </div>
            </div>
        </div>
    </div>



    <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Soal Latihan</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="frm-latihan" class="form-horizontal" method="POST" action="{{ route('latihansubmit') }}">
                    <div class="modal-body" id="modal-lg-body">
                        {!! $ts_latihan !!}
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="button" onclick="submittest()" class="btn btn-success btn-sm">Submit</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="mdl_timer_ist_9" data-backdrop="static" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body" id="mdl_timer_ist_9_body"></div>
                <div class="modal-footer">
                    <p>Sisa Waktu Mengingat :</p>
                    <button type="button" class="btn btn-primary"><span
                            id="time_countdown_ses_timer_ist_9">...</span></button>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('js')
    <script type="text/javascript">
        function resetcbo(id) {
            $('#' + id).prop('checked', false);
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function resetformlatihan() {
            $('#frm-latihan')[0].reset();
        }

        function starttest(id) {
            Swal.fire({
                title: 'Confirm!',
                text: "Anda yakin mulai test ?",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Start it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        data: {
                            "id": id
                        },
                        url: "{{ route('starttest') }}",
                        success: function(response) {
                            if (response.status == 'success') {
				//console.log(response.ses_timer);
                                $('#li_ses_timer').show();
                                set_timer(response.ses_timer);
                                $('#ts_body').html(response.ts_body);

                                if (response.ses_timer_ist_9 != '0') {
                                    $('#ts_body').hide();
                                    $('#mdl_timer_ist_9_body').html(response.ses_ingat_soal);
                                    $('#mdl_timer_ist_9').modal('show');
                                    ses_timer_ist_9(response.ses_timer_ist_9);
                                }

                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(response) {
                            var errors = response.responseJSON;
                            console.log(errors);
                            toastr.error(response.message);
                        }
                    });
                }
            });
        }

        function submittest() {
            $.ajax({
                type: "POST",
                dataType: "json",
                data: $('#frm-latihan').serialize(),
                url: "{{ route('latihansubmit') }}",
                success: function(response) {
                    if (response.status == 'success') {
                        $('#modal-lg').modal('hide');
                        $('#btn-start').show();
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors);

                    let details = response.responseJSON.errors;
                    Object.keys(details).forEach(field => {
                        toastr.error(details[field]);
                    })
                }
            });
        }


        $(document).ready(function() {
            if ('{{ $ses_timer_ist_9 }}' != '0') {

                $('#mdl_timer_ist_9_body').html('{!! $ses_ingat_soal !!}');
                ses_timer_ist_9('{{ $ses_timer_ist_9 }}');
                $("#mdl_timer_ist_9").modal("show");
                $('#ts_body').hide();
            } else {
                $('#mdl_timer_ist_9_body').html('');
                $("#mdl_timer_ist_9").modal("hide");
                $('#ts_body').show();
            }
        });
    </script>
@endpush
