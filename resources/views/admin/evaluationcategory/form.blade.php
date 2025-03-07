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
                    <label for="inputEmail3" class="col-sm-2 col-form-label">Kategori</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control form-control-sm" name="category" placeholder="Nama kategori..." value="{{old('category', isset($data->category) ? $data->category : '')}}" required>
                    </div>
                </div>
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
                            <tr class="table-secondary text-center">
                                <th width="5%">_</th>
                                <th width="35%">Aspek Nilai</th>
                                <th width="60%">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($details)>0)
                            @foreach($details as $idx => $valDetail)
                            <tr>
                                <td class="text-center">
                                    @if($idx == 0)
                                    <button class="btn btn-sm btn-success" id="insert" type="button"><i class="fas fa-plus"></i></button>
                                    @else
                                    <button class="btn btn-sm btn-danger" id="del"><i class="fas fa-times"></i></button>
                                    @endif
                                </td>
                                <td>
                                    <input type="text" name="evaluation_category_details[{{$idx}}][name]" class="form-control form-control-sm" placeholder="Nama aspek nilai..." value="{{$valDetail->name}}" required>
                                </td>
                                <td>
                                    <textarea name="evaluation_category_details[{{$idx}}][description]" class="form-control form-control-sm" placeholder="Keterangan...">{{$valDetail->description}}</textarea>
                                </td>
                            </tr>
                            @endforeach
                           
                            @else
                            <tr>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-success" id="insert" type="button"><i class="fas fa-plus"></i></button>
                                </td>
                                <td>
                                    <input type="text" name="evaluation_category_details[0][name]" class="form-control form-control-sm" placeholder="Nama aspek nilai..." required>
                                </td>
                                <td>
                                    <textarea name="evaluation_category_details[0][description]" class="form-control form-control-sm" placeholder="Keterangan..."></textarea>
                                </td>
                            </tr>
                            @endif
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

        $('#select').select2({}).on('select2:select', (e) => {
            let nik = e.params.data.id;

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    id: nik
                },
                url: "{{ url('admin/mttest/getpesertatest') }}",
                success: function(response) {
                    $('.nik').val(response.user.no_ktp);
                    $('.email').val(response.user.email);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });

        });

        let counter = <?php echo count($details); ?>;
        $("#insert").on("click", function(e) {
            if (e.originalEvent.defaultPrevented) return;

            var cols = '';
            cols += '<tr>'
            cols += '<td class="text-center"><button class="btn btn-sm btn-danger" id="del"><i class="fas fa-times"></i></button></td> ';
            cols += '<td><input type="text" name="evaluation_category_details[' + counter + '][name]" class="form-control form-control-sm" placeholder="Nama aspek nilai..."></td>';
            cols += '<td><textarea name="evaluation_category_details[' + counter + '][description]" class="form-control form-control-sm" placeholder="Keterangan..."></textarea></td>';
            cols += '</tr>';

            // nambah baris didalam tabel
            $(".details>tbody").append(cols);


            counter++;
        });

        $(document).on("click", "#del", function(event) {
            $(this).closest("tr").remove();
            counter -= 1
        });
    });


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function show_peserta(method) {
        if (method != '') {
            toastr.error('Peserta tidak bisa diganti!');
        } else {
            $('#modal-form').modal('show');
            $('#txtcari').val('');
            $("#isi-modal").html('');
        }
    }

    $("#txtcari").keyup(function(e) {
        if (e.keyCode == 13) {
            get_peserta('{{ $method }}');
        }
    });

    function setUser(name, ktp, id_karyawan) {
        $('#name').val(name);
        $('#no_ktp').val(ktp);
        $('#modal-form').modal('hide');
    }

    function get_peserta(method) {

        if (method != '') {
            toastr.error('Peserta tidak bisa diganti!');
        } else {
            $("#isi-modal").html('Get data . . .');
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    txtcari: $('#txtcari').val()
                },
                url: "{{ url('admin/mttest/getpesertatest') }}",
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


    }
</script>
@endpush