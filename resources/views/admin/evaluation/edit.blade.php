@php
$oldgroup = old('group_kode');
@endphp

@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')
<div class="container-fluid">
    <form id="frm-data" class="form-horizontal" method="POST" action="{{ $action }}">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i>
                    {{ $head_title }}
                </h3>

                <div class="card-tools">
                    <div class="btn-group">
                        <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/evaluation') }}">
                            &laquo; Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                {!! $method !!}
                @csrf
                <input type="hidden" name="id" value="{{$data->id}}">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">Kode</label>
                            <input type="text" name="code" class="form-control" value="{{$data->code}}" readonly>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">Start</label>
                            <input type="date" name="date_start" class="form-control" value="{{date('Y-m-d', strtotime($data->date_start))}}">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">End</label>
                            <input type="date" name="date_end" class="form-control" value="{{date('Y-m-d', strtotime($data->date_end))}}">
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <label for="" class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Keterangan...">{{$data->description}}</textarea>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">Kategori MT</label>
                            <input type="text" class="form-control form-control-sm" value="{{$data->mtCategory->name}}" disabled>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">Trainer</label>
                            <input type="text" class="form-control form-control-sm" value="{{$data->trainer->name}}" disabled>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered peserta">
                        <thead>
                            <tr class="text-center table-secondary">
                                <th width="5%">#</th>
                                <th width="40%">Nama Peserta</th>
                                <th width="25%">NIK</th>
                                <th width="30%">Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data->scheduleDetail as $idx => $valSchedule)
                            <tr>
                                <td class="text-center">
                                    @if($idx == 0)
                                    <button class="btn btn-sm btn-success" id="insert" type="button"><i class="fas fa-plus"></i></button>
                                    @else
                                    <button class="btn btn-sm btn-danger" id="del"><i class="fas fa-times"></i></button>
                                    @endif
                                </td>
                                <td>
                                    <select class="form-control form-control-sm" name="evaluation_schedule_details[{{$idx}}][user_id]" id="select{{$valSchedule->id}}" width="100%">
                                        <option value=""></option>
                                        @foreach($users as $idx => $valUser)
                                           <?php 
                                             $select = '';
                                             if(($valUser->id === $valSchedule->user_id)) {
                                                 $select = 'selected';
                                             }else{
                                                $select = '';
                                             }
                                            ?>
                                        <option value="{{$valUser->id}}" <?php echo $select; ?>>{{$valUser->name}}</option>
                                        
                                        @endforeach
                                    </select>
                                    @push('js')
                                    <script>
                                $(document).ready(() => {
                                    $('#select<?php echo $valSchedule->id; ?>').select2({}).on('select2:select', (e) => {
                                        let nik = e.params.data.id;

                                        $.ajax({
                                            type: "POST",
                                            dataType: "json",
                                            data: {
                                                id: nik
                                            },
                                            headers: {
                                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                            },
                                            url: "{{ url('admin/mttest/getpesertatest') }}",
                                            success: function(response) {                                                
                                                $('#nik<?php echo $valSchedule->id; ?>').val(response.user.no_ktp);
                                                $('#email<?php echo $valSchedule->id; ?>').val(response.user.email);
                                            },
                                            error: function(response) {
                                                var errors = response.responseJSON;
                                                console.log(errors.message);
                                                toastr.error(errors.message);
                                            }
                                        });

                                    });
                                })
                            </script>
                            @endpush
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" id="nik{{$valSchedule->id}}" value="{{$valSchedule->user->no_ktp}}" placeholder="NIK..." disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" id="email{{$valSchedule->id}}" value="{{$valSchedule->user->email}}" placeholder="Email..." disabled>
                                </td>

                               
                            </tr>
                           
                            @endforeach                            
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer clearfix">
                {!! $button_aksi !!}
            </div>
        </div>
    </form>
</div>
@endsection


@push('js')
<script>
    $(document).ready(() => {

        let counter = <?php echo count($data->scheduleDetail) ?>;
        $("#insert").on("click", function(e) {
            if (e.originalEvent.defaultPrevented) return;

            var cols = '';
            cols += '<tr>'
            cols += '<td class="text-center"><button class="btn btn-sm btn-danger" id="del"><i class="fas fa-times"></i></button></td> ';
            cols += '<td><select class="form-control form-control-sm item" width="100%" name="evaluation_schedule_details[' + counter + '][user_id]"><option></option>@foreach($users as $idx => $valUser){<option value="{{$valUser->id}}">{{$valUser->name}}</option>}@endforeach </select></td>';
            cols += '<td><input type="text" class="form-control form-control-sm nik" placeholder="NIK..." readonly></td>';
            cols += '<td><input type="text"  class="form-control form-control-sm email" placeholder="Email..." readonly></td>';
            cols += '</tr>';

            // nambah baris didalam tabel
            $(".peserta>tbody").append(cols);

            $('.item').select2({}).on('select2:select', function(e) {
                var nik = e.params.data.id;
                var tr = $(this).parent().parent();
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        id: nik
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ url('admin/mttest/getpesertatest') }}",
                    success: function(data) {                        
                        tr.find('.nik').val(data.user.no_ktp);
                        tr.find('.email').val(data.user.email);
                    }
                });
            });

            counter++;
        });
        $(document).on("click", "#del", function(event) {
            $(this).closest("tr").remove();
            counter -= 1
        });
    });
</script>
@endpush