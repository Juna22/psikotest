@php
$oldgroup = old('evaluationIndicator');
@endphp

@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')
<div class="container-fluid">
    <!-- <form id="frm-data" class="form-horizontal" method="POST" action="{{ $action }}"> -->
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i>
                    {{ $head_title }}
                </h3>

                <div class="card-tools">
                    <div class="btn-group">
                        <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/evaluationindicator') }}">
                            &laquo; Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- {!! $method !!} -->
                @csrf
                <div class="form-group row">
                    <label for="inputEmail3" class="col-sm-2 col-form-label">Peruntukan</label>
                    <div class="col-sm-4">                       
                        <select class="form-control form-control-sm slc" disabled>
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
                    <table class="table table-sm table-bordered table-hover details">
                        <thead>
                            <tr class="bg-danger">
                                <th width="100%" colspan="6">Kategori</th>
                                <!-- <th width="20%">Sub Kategori</th>
                                <th width="10%">Bobot</th>
                                <th width="40%">Keterangan</th> -->
                                <!-- <th class="text-center" width="10%">Action</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td width="93%" colspan="5" class="text-right">&nbsp;</td>
                                <td width="7%" class="text-center"><button class="btn btn-xs btn-danger" id="tambah" onclick="form_tambah()" type="button"><i class="fas fa-plus"></i>&nbsp; Add</button></td>
                            </tr>
                            <?php
                            $header = array();

                            foreach ($data->indicatorDetail as $idx => $rowVal) {
                                foreach ($categories as $rowCategory) {
                                    if ($rowCategory->id === $rowVal->evaluation_category_id) {
                                        $header[$rowCategory->id . '^' . $rowCategory->category][] = $rowVal;
                                    }
                                }
                            }

                            foreach ($header as $key => $value) {
                                $_key = explode('^', $key);
                            ?>
                                <tr class="table-warning">
                                    <td width="93%" colspan="6"><strong>{{$_key[1]}}</strong></td>
                                    <!-- <td class="text-center" width="7%"><button class="btn btn-xs btn-primary" id="tambah" onclick="form_tambah('{{$_key[0]}}')" type="button"><i class="fas fa-plus"></i> Add</button></td> -->
                                </tr>

                                <?php
                                $no = 1;
                                foreach ($value as $index => $val) {
                                    ?>
                                    <tr>
                                        <td width="2%">&nbsp;</td>
                                        <td width="2%">{{$no}} <input type="hidden" name="" id="evaluation_category_id{{$val->id}}" value="{{$val->evaluation_category_id}}"></td>
                                        <td width="33%"><span id="sub_indicator{{$val->id}}">{{$val->sub_indicator}}</span></td>
                                        <td width="50%"><span id="description{{$val->id}}">{{$val->description}}</span></td>
                                        <td class="text-center" width="6%"><span id="weight{{$val->id}}">{{($val->weight == null) ? 0 : $val->weight}}</span> %</td>
                                        <td class="text-center" width="7%"> <button class="btn btn-xs btn-warning edit" value="{{$val->id}}" type="button"><i class="fas fa-pen"></i> Edit</button></td>
                                    </tr>
                                <?php
                                    $no++;
                                }
                                ?>
                            <?php
                            }
                            ?>

                            <!-- @foreach($data->indicatorDetail as $idx => $rowVal)
                                 <tr>
                                    <td><input type="text" class="form-control form-control-sm" id="category{{$idx}}" value="{{$rowVal->evaluationCategory->category}}" readonly><input type="hidden" name="evaluation_indicator_details[{{$idx}}][evaluation_category_id]" id="category_id{{$idx}}" value="{{$rowVal->evaluationCategory->id}}"></td>
                                    <td><input type="text" class="form-control form-control-sm" id="sub_category{{$idx}}" value="{{$rowVal->sub_indicator}}" readonly name="evaluation_indicator_details[{{$idx}}][sub_indicator]"></td>
                                    <td><input type="text" class="form-control form-control-sm" id="weight{{$idx}}" value="{{$rowVal->weight}}" readonly name="evaluation_indicator_details[{{$idx}}][weight]"></td>
                                    <td><input type="text" class="form-control form-control-sm" id="description{{$idx}}" value="{{$rowVal->description}}" readonly name="evaluation_indicator_details[{{$idx}}][description]"></td>
                                    <td class="text-center"><div class="btn-group"><button type="button" class="btn dropdown-toggle btn-xs btn-danger" data-toggle="dropdown" aria-expanded="false"><i class="fas fa-cog"></i><span class="caret"></span><span class="sr-only">Toggle Dropdown</span></button><ul class="dropdown-menu" role="menu" style="min-width:60px"><li><div class="row"><div class="btn-group-vertical"><button class="btn btn-default edit" type="button" value="{{$idx}}">Edit</button><button class="btn btn-default delete" type="button" data-id="">Delete</button></div></div></li></ul></div></td>
                                </tr>
                            @endforeach -->
                        </tbody>
                    </table>
                    <!-- <button class="btn btn-sm btn-danger" id="tambah" onclick="form_tambah()" type="button"><i class="fas fa-plus"></i>&nbsp; Add</button> -->
                </div>
            </div>            
        </div>
    <!-- </form> -->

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
                <form id="frm-data" class="form-horizontal">
                @csrf
                    <div class="form-group row">
                    <input type="hidden" name="used" value="{{$data->used}}">
                        <label for="inputEmail3" class="col-sm-2 col-form-label">Kategori Penilaian</label>
                        <div class="col-sm-4">
                            <input type="hidden" name="id" class="id" value="">
                            <input type="hidden" name="evaluation_indicator_id" value="{{$data->id}}">
                            <select name="evaluation_category_id" class="form-control form-control-sm category">
                                <option></option>
                                @foreach($categories as $rowCategory)
                                <option value="{{$rowCategory->id}}">{{$rowCategory->category}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="" class="form-label">Sub Kategori</label>
                                <input type="text" class="form-control sub_category" name="sub_indicator" placeholder="Sub kategori penilaian..." required>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="" class="form-label">Bobot</label>
                                <div class="input-group mb-3">
                                    <input type="text" placeholder="Bobot..." name="weight" class="form-control weight">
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
                </form>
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

    function form_tambah(param) {        
        $('.category').val(param).trigger('change');
        $('#modal-form').modal('show');
    }

    $(document).ready(() => {
        let category_name = '';
        let data = [];
        let arr = [];

        let counter = <?php echo count($data->indicatorDetail) ?>;

        $('.category').select2().on('select2:select', (e) => {
            category_name = e.params.data.text;
        });

        $(document).on('click', '.saveIndicator', async function() {
            // var id = $(this).val();
            $.ajax({
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: $('#frm-data').serialize(),
                url: "{{ url('admin/evaluationindicator/newstore') }}",
                success: function(response) {
                   if (response.status == 200) {
                    location.reload();
                   }                    
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    // toastr.error(errors.message);
                }
            });

            $('#modal-form').modal('hide');
            // counter++;
        });

        // $(document).on("click", ".delete", function(event) {
        //     $(this).closest("tr").remove();
        //     counter -= 1
        // });


        $(document).on('click', '.edit', function() {
            var id = $(this).val();            
            var category_id = $('#evaluation_category_id' + id).val();            
            var sub_category = $('#sub_indicator' + id).text();
            var weight = $('#weight' + id).text();
            var description = $('#description' + id).text();

            $('#modal-form').modal('show');
            $('.category').val(category_id).trigger('change');
            $('.sub_category').val(sub_category);
            $('.weight').val(weight);
            $('.description').val(description);
            $('.id').val(id);
            // $('.saveIndicator').val(id);
        });
    });

    // function reset() {
    //     $('.category').val('').trigger('change');
    //     $('.sub_category').val('');
    //     $('.weight').val('');
    //     $('.description').val('');
    // }
</script>
@endpush