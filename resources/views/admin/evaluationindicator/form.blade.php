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
                        <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/evaluationcategory') }}">
                            &laquo; Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                {!! $method !!}
                @csrf
                <div class="form-group row">
                    <label for="inputEmail3" class="col-sm-2 col-form-label">Peruntukan</label>
                    <div class="col-sm-4">
                        <select name="used" class="form-control form-control-sm slc">
                            @php
                            $arr_type = ['' => '...', 'mt' => 'MANAGEMENT TRAINEE', 't' => 'TRAINER'];
                            if ($arr_type) {
                            foreach ($arr_type as $sts => $stsval) {
                            $selected = old('used', isset($data->used) ? $data->used : '') === $sts ? 'selected' : '';
                            echo '<option value="' . $sts . '" ' . $selected . '>' . $stsval . '</option>';
                            }
                            }
                            @endphp
                        </select>
                    </div>
                </div>
                <hr>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered details">
                        <thead>
                            <tr class="table-secondary">
                                <th width="25%">Kategori</th>
                                <th width="20%">Sub Kategori</th>
                                <th width="10%">Bobot</th>
                                <th width="40%">Keterangan</th>
                                <th class="text-center" width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>                           
                        </tbody>
                    </table>
                    <button class="btn btn-sm btn-danger" id="tambah" onclick="form_tambah()" type="button" disabled><i class="fas fa-plus"></i>&nbsp; Add</button>
                </div>
            </div>
            <div class="card-footer clearfix">
                {!! $button_aksi !!}
            </div>
        </div>
    </form>

    <div class="modal modal-right fade" id="modal-form" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header p-4 bg-danger">
                    <h5 class="modal-title">Form Sub Kategori Penilaian</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="form-group row">
                        <label for="inputEmail3" class="col-sm-2 col-form-label">Kategori Penilaian</label>
                        <div class="col-sm-4">
                            <select name="" class="form-control form-control-sm category">
                                <option></option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="" class="form-label">Sub Kategori</label>
                                <input type="text" class="form-control sub_category" placeholder="Sub kategori penilaian..." required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="" class="form-label">Bobot</label>
                                <div class="input-group mb-3">
                                    <input type="text" placeholder="Bobot..." class="form-control weight">
                                    <div class="input-group-append input-group-sm">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <label for="" class="form-label">Keterangan</label>
                            <textarea name="description" class="form-control description" rows="4" placeholder="Keterangan..."></textarea>
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Sub Kategori</label>
                        <div class="col-sm-4">
                           <input type="text" class="form-control sub_category" placeholder="Sub kategori penilaian..." required>
                        </div>

                        <label for="" class="col-sm-2 col-form-label">Bobot</label>
                        <div class="col-sm-4">
                           <input type="text" class="form-control sub_category" placeholder="Sub kategori penilaian..." required>
                        </div>
                    </div> -->
                    <!-- <div class="table-responsive">
                        <table class="table table-sm table-bordered sub_category">
                            <thead>
                                <tr class="table-secondary text-center">
                                    <th width="5%">Action</th>
                                    <th width="30%">Sub Kategori</th>
                                    <th width="10%">Bobot (%)</th>
                                    <th width="45%">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td><button class="btn btn-sm btn-success sub_insert"><i class="fas fa-plus"></i></button></td>
                                    <td><input type="text" name="evaluation_indicator_details[0][sub_indicator]" class="form-control" id="sub_indicator0" placeholder="Nama sub kategori..."></td>
                                    <td><input type="number" name="evaluation_indicator_details[0][weight]" class="form-control" id="weight0" placeholder="Bobot (%)"></td>
                                    <td><input type="text" name="evaluation_indicator_details[0][description]" class="form-control" id="description0" placeholder="Keterangan..."></td>
                                </tr>
                            </tbody>
                        </table>
                    </div> -->
                </div>
                <div class="modal-footer p-4">
                    <button type="button" class="btn btn-primary saveIndicator" value="">Tambahkan</button>
                    <button type="button" class="btn" data-dismiss="modal">Tutup</button>
                </div>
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

    function form_tambah() {
        $('#modal-form').modal('show');
    }

    $(document).ready(() => { 
        let category_name = '';
        let data = [];
        let arr = [];
        $('.slc').select2({}).on('select2:select', (e) => {
            let sts = e.params.data.id;
            $.ajax({
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: sts
                },
                url: "{{ url('admin/evaluationindicator/getcategory') }}",
                success: function(response) {
                    $('#tambah').prop('disabled', false);

                    if (response.data) {
                        $('.category').html('');
                        $('.category').append('<option></option>');
                        $.each(response.data, (i, val) => {
                            $('.category').append('<option value="' + val.id + '">' + val.category + '</option>');
                        })
                    }
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });

        });

        let counter = 1;     

        $('.category').select2().on('select2:select', (e) => {
            category_name = e.params.data.text;
            // console.log(category_name);
        });
     
        $(document).on('click', '.saveIndicator', async function() {
            var id = $(this).val();

            let category = $(".category option:selected").text();
            let category_id = $(".category option:selected").val();
            let sub_category = $('.sub_category').val();
            let weight = $('.weight').val();
            let description = $('.description').val();

           if (id !== '') {
            $('#category' + id).val(category);
            $('#category_id' + id).val(category_id);
            $('#sub_category' + id).val(sub_category);
            $('#weight' + id).val(weight);
            $('#description' + id).val(description);
            $('.saveIndicator').val('');
            reset();
           } else {
            $('.details>tbody').append('<tr><td><input type="text" class="form-control form-control-sm" value="'+category_name+'" id="category'+counter+'" readonly><input type="hidden" name="evaluation_indicator_details['+counter+'][evaluation_category_id]" id="category_id'+counter+'" value="'+$('.category').val()+'"></td><td><input type="text" name="evaluation_indicator_details['+counter+'][sub_indicator]" class="form-control form-control-sm" value="'+$('.sub_category').val()+'" id="sub_category'+counter+'" readonly></td><td><input type="text" name="evaluation_indicator_details['+counter+'][weight]" class="form-control form-control-sm" id="weight'+counter+'" value="'+$('.weight').val()+'" readonly></td><td><input type="text" name="evaluation_indicator_details['+counter+'][description]" class="form-control form-control-sm" id="description'+counter+'" value="'+$('.description').val()+'" readonly></td><td class="text-center"><div class="btn-group"><button type="button" class="btn dropdown-toggle btn-xs btn-danger" data-toggle="dropdown" aria-expanded="false"><i class="fas fa-cog"></i><span class="caret"></span><span class="sr-only">Toggle Dropdown</span></button><ul class="dropdown-menu" role="menu" style="min-width:60px"><li><div class="row"><div class="btn-group-vertical"><button class="btn btn-default edit" type="button" value="'+counter+'">Edit</button><button class="btn btn-default delete" type="button" data-id="">Delete</button></div></div></li></ul></div></td></tr>');  
            
            reset();
           }

            $('#modal-form').modal('hide');
            counter++;
        });

        $(document).on("click", ".delete", function(event) {
            $(this).closest("tr").remove();
            counter -= 1
        });


        $(document).on('click', '.edit', function() {
        var id = $(this).val();
        var category_id = $('#category_id' + id).val();
        var sub_category = $('#sub_category' + id).val();
        var weight = $('#weight' + id).val();
        var description = $('#description' + id).val(); 
        
        console.log(category_id);

        $('#modal-form').modal('show');
        $('.category').val(category_id).trigger('change');
        $('.sub_category').val(sub_category);
        $('.weight').val(weight);
        $('.description').val(description);
        // $('.start_date').val(start_date);
        // $('.end_date').val(end_date);
        $('.saveIndicator').val(id);
    });
    });

    function reset() {
        $('.category').val('').trigger('change');
        $('.sub_category').val('');
        $('.weight').val('');
        $('.description').val('');
    }
</script>
@endpush