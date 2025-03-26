@extends('layouts.app')
@include('layouts.action-ajax')
@section('content')

<div class="container-fluid">
    <form id="add-form">
        @csrf
        <div class="card">
            <div class="card-header bg-danger text-center">
                <h5>FORM EVALUASI TRAINER</h5>
            </div>
            <div class="card-body">
                <input type="hidden" name="id" value="{{$jadwal->id}}">
                <input type="hidden" name="user_id" value="{{$jadwal->schedule->trainer->id}}">
                <input type="hidden" name="review_id" value="{{session('user')['user']['id']}}">
                <input type="hidden" name="evaluation_schedule_id" value="{{$jadwal->schedule->id}}">
                <div class="row mr-5 ml-5">
                    <div class="col-md-2 mb-2">
                        <label for="" class="form-label">Kode Periode</label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <input type="text" name="" class="form-control form-control-sm" value="{{$jadwal->schedule->code}}" readonly>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label for="" class="form-label">Tanggal</label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <input type="text" name="" class="form-control form-control-sm" value="{{date('Y-m-d')}}" readonly>
                    </div>

                    <div class="col-md-2 mb-2">
                        <label for="" class="form-label">Trainer</label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <input type="text" name="" class="form-control form-control-sm" value="{{$jadwal->schedule->trainer->name}}" readonly>
                    </div>

                    <div class="col-md-2 mb-2">
                        <label for="" class="form-label">Kategori</label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <input type="text" name="" class="form-control form-control-sm" value="{{$jadwal->schedule->mtCategory->name}}" readonly>
                    </div>
                </div>
                <hr>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm">
                        <thead class="table-secondary">
                            <tr class="text-center">
                                <th width="5%">No.</th>
                                <th width="25%">Aspek Nilai</th>
                                <th width="35%">Keterangan</th>
                                <th width="7%">Sangat Kurang</th>
                                <th width="7%">Kurang</th>
                                <th width="7%">Cukup</th>
                                <th width="7%">Baik</th>
                                <th width="7%">Sangat Baik</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $header = array();
                            $no = 1;

                            foreach ($indicators as $idx => $rowVal) {

                                foreach ($categories as $rowCategory) {
                                    if ($rowCategory->id === $rowVal->evaluation_category_id) {
                                        $header[$rowCategory->category][] = $rowVal;
                                    }
                                }
                            }

                            foreach ($header as $key => $value) { ?>
                                <tr class="table-warning">
                                    <td class="text-center">{{$no}}</td>
                                    <td colspan="7">{{$key}}</td>
                                </tr>

                                <?php
                                foreach ($value as $idx => $valRow) { ?>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>{{$valRow->sub_indicator}}</td>
                                        @if($valRow->weight !== null)
                                        <td>{{$valRow->description}}</td>
                                        <td class="text-center">
                                            <div class="custom-control custom-radio">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][offer]">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][evaluation_indicator_detail_id]" value="{{$valRow->id}}">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="1{{$no.$idx}}" value="1" name="evaluation_details[{{$no}}][{{$idx}}][value]">
                                                <label for="1{{$no.$idx}}" class="custom-control-label"></label>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="custom-control custom-radio">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][offer]">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][evaluation_indicator_detail_id]" value="{{$valRow->id}}">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="2{{$no.$idx}}" value="2" name="evaluation_details[{{$no}}][{{$idx}}][value]">
                                                <label for="2{{$no.$idx}}" class="custom-control-label"></label>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="custom-control custom-radio">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][offer]">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][evaluation_indicator_detail_id]" value="{{$valRow->id}}">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="3{{$no.$idx}}" value="3" name="evaluation_details[{{$no}}][{{$idx}}][value]">
                                                <label for="3{{$no.$idx}}" class="custom-control-label"></label>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="custom-control custom-radio">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][offer]">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][evaluation_indicator_detail_id]" value="{{$valRow->id}}">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="4{{$no.$idx}}" value="4" name="evaluation_details[{{$no}}][{{$idx}}][value]">
                                                <label for="4{{$no.$idx}}" class="custom-control-label"></label>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="custom-control custom-radio">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][offer]">
                                                <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][evaluation_indicator_detail_id]" value="{{$valRow->id}}">
                                                <input class="custom-control-input custom-control-input-danger custom-control-input-outline" type="radio" id="5{{$no.$idx}}" value="5" name="evaluation_details[{{$no}}][{{$idx}}][value]">
                                                <label for="5{{$no.$idx}}" class="custom-control-label"></label>
                                            </div>
                                        </td>
                                        @else
                                        <td colspan="6">
                                            <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][value]">
                                            <input type="hidden" name="evaluation_details[{{$no}}][{{$idx}}][evaluation_indicator_detail_id]" value="{{$valRow->id}}">
                                            <textarea name="evaluation_details[{{$no}}][{{$idx}}][offer]" class="form-control" placeholder="{{$valRow->sub_indicator}}..."></textarea>
                                        </td>
                                        @endif
                                    </tr>
                                <?php
                                }
                                ?>
                            <?php
                                $no++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-right">
                    <button class="btn btn-success" id="#save" type="button">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@push('js')
<script>
    $(document).ready(() => {
        $('button').on('click', function(e) {
            e.preventDefault();

            $(this).html('Save');

            Swal.fire({
                title: 'Anda Yakin ?',
                text: "Simpan Data Ini !",
                // type: 'warning',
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
                        url: "{{ route('storevaluation') }}",
                        success: function(response) {
                            if (response.status == 200) {
                                // table.ajax.reload(null, false);
                                toastr.success(response.message);
                                window.location.href = "http://localhost/recruitment/dashboard";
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