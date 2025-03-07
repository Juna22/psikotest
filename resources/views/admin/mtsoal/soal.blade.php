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
    <form id="frm-addbobot">
    @csrf
    <input type="hidden" name="id" value="{{$category->id}}">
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
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-4 mb-2">
                                <div class="form-group">
                                    <label for="" class="form-label">Category Name</label>
                                    <input type="text" class="form-control" value="{{$category->name}}" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="" class="form-label">Duration</label>
                                    <div class="input-group mb-3">
                                        <input type="number" disabled class="form-control text-right" name="duration" placeholder="0" value="{{$category->duration}}">
                                        <div class="input-group-append">
                                            <span class="input-group-text">Menit</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="form-label">Ordering</label>
                                    <input type="text" class="form-control" value="{{$category->ordering}}" disabled>
                                </div>
                            </div>

                            <div class="col-lg-8 mb-2">
                                <label for="" class="form-label">Instruction</label>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td>{{$category->instruction}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i>
                            Soal Pilihan Ganda
                        </h3>

                        <div class="card-tools">
                            <a class="btn btn-primary btn-sm" type="button" href="javascript:void(0)" onclick="showModal('')"><i class="fa fa-plus-circle"></i>&nbsp;Tambah
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered pilihan">
                                <thead>
                                    <tr class="table-secondary">
                                        <th class="text-center" width="30">#</th>
                                        <th width="">Soal</th>
                                        <th class="text-center" width="100">Point</th>
                                        <th class="text-center" width="100">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    if (count($questions) > 0) {
                                        foreach ($questions as $idx => $rowQuestion) { ?>
                                            <tr>
                                                <td class="text-center">{{$no}}</td>
                                                <td>{{$rowQuestion->question}}</td>
                                                <td class="text-center">{{$rowQuestion->score}}</td>
                                                <td class="text-center">
                                                    <div class='btn-group'>
                                                        <button type='button' class='btn btn-danger dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>
                                                            <i class='fas fa-cog'></i><span class='caret'></span>
                                                            <span class='sr-only'>Toggle Dropdown</span>
                                                        </button>
                                                        <ul class='dropdown-menu' role='menu' style='min-width:60px'>
                                                            <li>
                                                                <div class='row'>
                                                                    <div class='btn-group-vertical'>
                                                                        <button class='btn btn-default edit' type='button' onclick="showModal('{{ $rowQuestion->id }}')">Edit</button>

                                                                        <button class='btn btn-default delete' type='button' onclick="deleteSoal('{{ $rowQuestion->id }}')">Delete</button>

                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                            $no++;
                                        }
                                    } else { ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Data Null</td>
                                        </tr>
                                    <?php
                                    }

                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">Bobot Soal</th>
                                        <th colspan="2">
                                            <div class="input-group">
                                                <input type="number" class="form-control bobot_pilihan" name="bobot_pilihan" value="{{!empty($category->bobot_pilihan) ? $category->bobot_pilihan : '' }}" placeholder="0" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i>
                            Soal Esay
                        </h3>

                        <div class="card-tools">
                            <a class="btn btn-primary btn-sm" type="button" href="javascript:void(0)" onclick="showModalEsay()"><i class="fa fa-plus-circle"></i>&nbsp;Tambah
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered esay">
                                <thead>
                                    <tr class="table-secondary">
                                        <th class="text-center" width="30">#</th>
                                        <th width="">Soal</th>
                                        <th class="text-center" width="100">Max Point</th>
                                        <th class="text-center" width="100">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    if (count($question_esays) > 0) {
                                        foreach ($question_esays as $idx => $rowQuestion) { ?>
                                            <tr>
                                                <td class="text-center">{{$no}}</td>
                                                <td>{{$rowQuestion->question}}</td>
                                                <td class="text-center">{{$rowQuestion->max_score}}</td>
                                                <td class="text-center">
                                                    <div class='btn-group'>
                                                        <button type='button' class='btn btn-danger dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>
                                                            <i class='fas fa-cog'></i><span class='caret'></span>
                                                            <span class='sr-only'>Toggle Dropdown</span>
                                                        </button>
                                                        <ul class='dropdown-menu' role='menu' style='min-width:60px'>
                                                            <li>
                                                                <div class='row'>
                                                                    <div class='btn-group-vertical'>
                                                                        <button class='btn btn-default edit' type='button' onclick="showModalEsay('{{ $rowQuestion->question . '^' . $rowQuestion->max_score . '^'. $rowQuestion->id }}')">Edit</button>

                                                                        <button class='btn btn-default delete' type='button' onclick="deleteDetail('{{ $rowQuestion->id }}')">Delete</button>

                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                            $no++;
                                        }
                                    } else { ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Data Null</td>
                                        </tr>
                                    <?php
                                    }

                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">Bobot Soal</th>
                                        <th colspan="2">
                                            <div class="input-group">
                                                <input type="number" class="form-control bobot_esay" name="bobot_esay" placeholder="0" value="{{!empty($category->bobot_esay) ? $category->bobot_esay : '' }}" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card card-body">
                    <div class="text-right">
                        <button class="btn btn-success btn-sm" type="button" id="save-bobot">Simpan</button>
                    </div>
                </div>
            </div>
    </form>
</div>

<div class="modal fade modal-form" data-backdrop="static" data-keyboard="false" id="modal-form">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title"><span id="mdltitle">Soal {{$category->name}}</span></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="frm-data" class="form-horizontal" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="mt_category_id" value="{{$category->id}}">
                    <input type="hidden" name="id" class="id">
                    <div class="row">
                        <div class="col-lg-9">
                            <div class="form-group">
                                <label for="" class="form-label">Soal</label>
                                <textarea name="question" class="form-control question" placeholder="Soal test..." rows="4" cols="50"></textarea>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="" class="form-label">Point</label>
                                <input type="number" class="form-control text-right point" min="0" name="score" placeholder="0">
                            </div>
                        </div>
                    </div>
                    <div class="bipolar">
                        <hr>
                        <label for="" class="form-label">Pilihan Jawaban</label>
                        <div class="row">
                            <div class="col-lg-4 mb-2">
                                <div class="input-group">
                                    <input type="hidden" name="mt_question_details[0][id]" class="question_detail_id0">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><input type="radio" id="0" name="status" value="0"></span>
                                    </div>
                                    <input type="text" class="form-control answer0" name="mt_question_details[0][answer]" placeholder="Pilihan jawaban...">
                                </div>
                            </div>
                            <div class="col-lg-4 mb-2">
                                <div class="input-group">
                                    <input type="hidden" name="mt_question_details[1][id]" class="question_detail_id1">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><input type="radio" id="1" name="status" value="1"></span>
                                    </div>
                                    <input type="text" class="form-control answer1" name="mt_question_details[1][answer]" placeholder="Pilihan jawaban...">
                                </div>
                            </div>
                            <div class="col-lg-4 mb-2">
                                <div class="input-group">
                                    <input type="hidden" name="mt_question_details[2][id]" class="question_detail_id2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><input type="radio" id="2" name="status" value="2"></span>
                                    </div>
                                    <input type="text" class="form-control answer2" name="mt_question_details[2][answer]" placeholder="Pilihan jawaban...">
                                </div>
                            </div>
                            <div class="col-lg-4 mb-2">
                                <div class="input-group">
                                    <input type="hidden" name="mt_question_details[3][id]" class="question_detail_id3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><input type="radio" id="3" name="status" value="3"></span>
                                    </div>
                                    <input type="text" class="form-control answer3" name="mt_question_details[3][answer]" placeholder="Pilihan jawaban...">
                                </div>
                            </div>
                            <div class="col-lg-4 mb-2">
                                <div class="input-group">
                                    <input type="hidden" name="mt_question_details[4][id]" class="question_detail_id4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><input type="radio" id="4" name="status" value="4"></span>
                                    </div>
                                    <input type="text" class="form-control answer4" name="mt_question_details[4][answer]" placeholder="Pilihan jawaban...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="save" class="btn btn-sm btn-success float-right">
                        <i class="fas fa-save"></i> Simpan</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>


<div class="modal fade modal-form" id="modal-esay">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title"><span id="mdltitle">Soal {{$category->name}}</span></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="frm-dataesay" class="form-horizontal" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="mt_category_id" value="{{$category->id}}">
                    <input type="hidden" name="id" class="idEsay">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="form-group">
                                <label for="" class="form-label">Soal</label>
                                <textarea name="question" class="form-control questionEsay" rows="4" placeholder="Soal test..."></textarea>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="" class="form-label">Max Point</label>
                                <input type="number" class="form-control text-right max_pointEsay" min="0" name="max_score" placeholder="0">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="saveEsay" class="btn btn-sm btn-success float-right">
                        <i class="fas fa-save"></i> Simpan</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection


@push('js')
<script>
    
 $('.pilihan').delegate('.bobot_pilihan', 'keyup change',function() {
        var qty = $(this).val();

        if (parseInt(qty) > 100) {
            toastr.warning('Persentase max 100%');
            $('.bobot_pilihan').val('');
        }

        $('.bobot_esay').val(100 - parseInt(qty));        
    });

    $('.esay').delegate('.bobot_esay', 'keyup change',function() {
        var qty = $(this).val();

        if (parseInt(qty) > 100) {
            toastr.warning('Persentase max 100%');
            $('.bobot_esay').val('');
        }

        $('.bobot_pilihan').val(100 - parseInt(qty));        
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function showModal(id) {
        $('#modal-form').modal('show');

        if (id != '') {
            $.ajax({
                type: "POST",
                dataType: "json",
                url: "{{  route('admin.detailmtsoal') }}",
                data: {
                    id: id
                },
                success: function(response) {
                    $('.id').val(response.data.id);
                    $('.question').val(response.data.question);
                    $('.point').val(response.data.score);
                    $.each(response.data.mt_details, function(i, val) {
                        $('.answer' + i).val(val.answer);
                        $('.question_detail_id' + i).val(val.id);
                        if (val.status === 't') {
                            $('#' + i).prop('checked', true);
                        } else {
                            $('#' + i).prop('checked', false);
                        }
                    });

                },
                error: function(err) {
                    if (err.status == 422) { // when status code is 422, it's a validation issue
                        $('#success_message').fadeIn().html(err.responseJSON.message);

                        $.each(err.responseJSON.errors, function(i, error) {
                            $(document).find('[name="' + i + '"]').addClass('is-invalid')

                        });

                    }
                }
            });
        }

    }

    function deleteSoal(id) {
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ route('admin.deletemtsoal') }}",
            data: {
                id: id
            },
            success: function(response) {
                toastr.success(response.message);
                location.reload();
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });

                }
            }
        });
    }

    function showModalEsay(question) {
        // console.log(question);
        $('#modal-esay').modal('show');

        if (question) {
            let _question = question.split('^');
            $('.questionEsay').val(_question[0]);
            $('.max_pointEsay').val(_question[1]);
            $('.idEsay').val(_question[2]);
        }

    }

    function deleteDetail(id) {
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ route('admin.deletedetailsoal') }}",
            data: {
                id: id
            },
            success: function(response) {
                toastr.success(response.message);
                location.reload();
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });

                }
            }
        });
    }


    $(document).on('click', '#save', function() {
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{  route('admin.soalmtsave') }}",
            data: $('#frm-data').serialize(),
            success: function(response) {
                toastr.success(response.message);
                location.reload();
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });

                }
            }
        });
    });

    $(document).on('click', '#saveEsay', function() {
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{  route('admin.soalmtsaveesay') }}",
            data: $('#frm-dataesay').serialize(),
            success: function(response) {
                toastr.success(response.message);
                location.reload();
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);

                    $.each(err.responseJSON.errors, function(i, error) {
                        $(document).find('[name="' + i + '"]').addClass('is-invalid')

                    });

                }
            }
        });
    });


    $(document).on('click', '#save-bobot', function() {
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{  route('admin.savebobot') }}",
            data: $('#frm-addbobot').serialize(),
            success: function(response) {
                toastr.success(response.message);
                window.location.href = "https://recruitment.arwanacitra.com/admin/mtsoal";
            },
            error: function(err) {
                if (err.status == 422) { // when status code is 422, it's a validation issue
                    $('#success_message').fadeIn().html(err.responseJSON.message);                 
                }
            }
        });
    });

    // function percentage(input) {
    //     let bobot_pilihan = $('.bobot_pilihan').val();
    //     let bobot_esay = $('.bobot_esay').val();



    // }
</script>
@endpush