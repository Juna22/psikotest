@php
$oldgroup = old('group_kode');
@endphp

@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')
<div class="container-fluid">
    <form id="add-form">
        @csrf
        <div class="card">
            <div class="card-body p-0">
                <div class="bs-stepper linear">
                    <div class="bs-stepper-header p-3" style="flex-wrap: wrap;" role="tablist">                       
                        <!-- <input type="hidden" name="used" value="{{Auth::user()->id}}"> -->
                        <?php
                        for ($i = 1; $i < count($indicators); $i++) {
                            $question = $indicators[$i];
                            $slug = str_replace(' ', '-', $indicators[$i]['sub_indicator']);
                        ?>
                            <div class="step" data-target="#{{$slug}}">
                                <button type="button" class="step-trigger p-0" role="tab" aria-controls="{{$i.$slug}}" id="{{$i.$slug}}-trigger">
                                    <span class="bs-stepper-circle">{{$i}}</span>
                                </button>
                            </div>
                            <?php
                            if ($i < (count($indicators) - 1)) { ?>
                                <div class="line"></div>
                            <?php
                            }
                            ?>
                        <?php
                        }
                        ?>

                    </div>
                    <hr>
                    <div class="bs-stepper-content">
                        <?php
                        for ($i = 1; $i < count($indicators); $i++) {
                            $question = $indicators[$i];
                            $slug = str_replace(' ', '-', $indicators[$i]['sub_indicator']);
                        ?>
                            <div id="{{$slug}}" class="content" role="tabpanel" aria-labelledby="{{$i.$slug}}-trigger">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="bg-danger">
                                                <th colspan="3" class="text-center">{{$indicators[$i]['evaluationCategory']['category']}}</th>
                                            </tr>
                                            <tr class="text-center bg-danger">
                                                <th>Kriteria/Indikator</th>
                                                <th>Keterangan</th>
                                                <th>Bobot (%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><strong>{{$indicators[$i]['sub_indicator']}}</strong></td>
                                                <td><strong>{{$indicators[$i]['description']}}</strong></td>
                                                <td class="text-center"><strong>{{($indicators[$i]['weight'] == null) ? '' : $indicators[$i]['weight'] . ' %'}}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <hr>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover table-bordered">
                                        <thead>
                                            <tr class="bg-danger text-center">
                                                <th colspan="8">EVALUASI MANAGEMENT TRAINEE</th>
                                            </tr>
                                            <tr class="bg-danger">
                                                <th width="5%" class="text-center">No.</th>
                                                <th width="25%">NIK</th>
                                                <th width="35%">Nama</th>
                                                <th class="text-center" width="7%">Sangat Kurang</th>
                                                <th class="text-center" width="7%">Kurang</th>
                                                <th class="text-center" width="7%">Cukup</th>
                                                <th class="text-center" width="7%">Baik</th>
                                                <th class="text-center" width="7%">Sangat Baik</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($jadwal->scheduleDetail as $index => $valSchedule) { ?>
                                                <tr>
                                                    <td class="text-center">{{$no}}</td>
                                                    <td>{{$valSchedule->user->employee_code}}</td>
                                                    <td>{{$valSchedule->user->name}}</td>
                                                    @if($indicators[$i]['weight'] !== null)
                                                    <td class="text-center">
                                                    <input type="hidden" name="evaluation[{{$index}}][user_id]" value="{{$valSchedule->user_id}}">
                                                    <input type="hidden" name="evaluation[{{$index}}][review_id]" value="{{Auth::user()->id}}">
                                                    <input type="hidden" name="evaluation[{{$index}}][evaluation_schedule_id]" value="{{$jadwal->id}}">
                                                        <div class="custom-control custom-radio">
                                                            <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="1{{$i.$index}}" value="1" name="evaluation_details[{{$i}}][{{$index}}][value]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][offer]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][evaluation_indicator_detail_id]" value="{{$indicators[$i]['id']}}">
                                                            <!-- <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][user_id]" value="{{$valSchedule->user_id}}"> -->
                                                            <label for="1{{$i.$index}}" class="custom-control-label"></label>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="custom-control custom-radio">
                                                            <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="2{{$i.$index}}" value="2" name="evaluation_details[{{$i}}][{{$index}}][value]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][offer]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][evaluation_indicator_detail_id]" value="{{$indicators[$i]['id']}}">
                                                            <!-- <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][user_id]" value="{{$valSchedule->user_id}}"> -->
                                                            <label for="2{{$i.$index}}" class="custom-control-label"></label>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="custom-control custom-radio">
                                                            <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="3{{$i.$index}}" value="3" name="evaluation_details[{{$i}}][{{$index}}][value]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][offer]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][evaluation_indicator_detail_id]" value="{{$indicators[$i]['id']}}">
                                                            <!-- <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][user_id]" value="{{$valSchedule->user_id}}"> -->
                                                            <label for="3{{$i.$index}}" class="custom-control-label"></label>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="custom-control custom-radio">
                                                            <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="4{{$i.$index}}" value="4" name="evaluation_details[{{$i}}][{{$index}}][value]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][offer]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][evaluation_indicator_detail_id]" value="{{$indicators[$i]['id']}}">
                                                            <!-- <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][user_id]" value="{{$valSchedule->user_id}}"> -->
                                                            <label for="4{{$i.$index}}" class="custom-control-label"></label>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="custom-control custom-radio">
                                                            <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="5{{$i.$index}}" value="5" name="evaluation_details[{{$i}}][{{$index}}][value]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][offer]">
                                                            <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][evaluation_indicator_detail_id]" value="{{$indicators[$i]['id']}}">
                                                            <!-- <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][user_id]" value="{{$valSchedule->user_id}}"> -->
                                                            <label for="5{{$i.$index}}" class="custom-control-label"></label>
                                                        </div>
                                                    </td>
                                                    @else
                                                    <td colspan="5">
                                                        <textarea name="evaluation_details[{{$i}}][{{$index}}][offer]" class="form-control" placeholder="{{$indicators[$i]['sub_indicator']}}..."></textarea>
                                                        <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][value]">
                                                        <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][evaluation_indicator_detail_id]" value="{{$indicators[$i]['id']}}">
                                                        <!-- <input type="hidden" name="evaluation_details[{{$i}}][{{$index}}][user_id]" value="{{$valSchedule->user_id}}"> -->
                                                    </td>
                                                    @endif
                                                </tr>
                                            <?php
                                                $no++;
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 text-left">
                                        @if($i > 1)
                                        <button class="btn btn-primary" type="button" onclick="stepper.previous()">Previous</button>
                                        @endif
                                    </div>
                                    <div class="col-md-6 text-right">
                                        @if($i < (count($indicators) - 1)) <button class="btn btn-primary" onclick="stepper.next()" type="button">Next</button>
                                            @else
                                            <button class="btn btn-success" type="button" id="save">Save</button>
                                            @endif
                                    </div>
                                </div>
                            </div>

                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection


@push('js')
<script>
    // BS-Stepper Init
    document.addEventListener('DOMContentLoaded', function() {
        window.stepper = new Stepper(document.querySelector('.bs-stepper'))
    });

    $(document).ready(() => {
        $("#save").click(function(e) {
            e.preventDefault();
            $(this).html('Save');

            Swal.fire({
                title: 'Anda Yakin ?',
                text: "Simpan Data Ini !",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Save it!'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        dataType: "json",
                        data: $('#add-form').serialize(),
                        url: "{{ route('formstore') }}",
                        success: function(response) {
                            if (response.status == 200) {
                                // table.ajax.reload(null, false);
                                toastr.success(response.message);
                                window.location.href = "http://localhost/recruitment/admin/evaluationmt";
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
            });
        });
    });
</script>
@endpush