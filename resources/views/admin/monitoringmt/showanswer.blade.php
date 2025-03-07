@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')

@php
$exp = explode(',', $answers->answer);
$total_ = array();
$check_ = array();

foreach($exp as $idx => $val) {
$total_[] = $val;
$exp_ = explode('=' , $val);
if($exp_[1] > 0) {
$check_[] = $val;
}
}

@endphp

<form id="frm-addPenilai" method="POST" action="{{route('admin.store')}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{$answers->id}}">
    <div class="container-fluid mb-3">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-clipboard-list"></i>
                            {{ $head_title }} {{$answers->MtCategory->name}}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="" class="form-label">NIK</label>
                                    <input type="text" class="form-control" value="{{$answers->MtHeader->user->no_ktp}}" disabled>
                                </div>
                                <!-- <strong>Start : </strong> <i>{{$answers->date_start}}</i> -->
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="" class="form-label">Nama</label>
                                    <input type="text" class="form-control" value="{{$answers->MtHeader->user->name}}" disabled>
                                </div>
                                <!-- <strong>Kategori : </strong> <i>{{$answers->MtCategory->name}}</i> -->
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-1">
                                <strong>Start</strong>
                            </div>
                            <div class="col-md-3">
                                : <i>{{$answers->date_start}}</i>
                            </div>
                            <div class="col-md-1">
                                <strong>End</strong>
                            </div>
                            <div class="col-md-3">
                                : <i>{{$answers->date_end}}</i>
                            </div>
                        </div>
                        <br>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm" id="penilaian" width="100%">
                                <thead>
                                    <tr class="table-secondary">
                                        <th class="text-center">#</th>
                                        <th>Kategori Soal</th>
                                        <th width="200" class="text-center">Jawaban Benar/Soal</th>
                                        <th class="text-center">Poin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">1</td>
                                        <td>{{$answers->MtCategory->name . ' Pilihan Ganda'}}</td>
                                        <td class="text-center">{{count($check_) . '/' . count($total_)}}</td>
                                        <td class="text-center">{{$answers->point}}</td>
                                    </tr>
                                    <tr class="table-info">
                                        <td colspan="2"><strong>NILAI PILIHAN GANDA</strong></td>
                                        <td class="text-center"><strong>({{$answers->point . '*'.$answers->MtCategory->bobot_pilihan . '%'}})</strong></td>
                                        <td class="text-center table-success"><strong>{{($answers->point*$answers->MtCategory->bobot_pilihan) / 100}}</strong></td>
                                    </tr>
                                </tbody>

                                <?php
                                if (count($answers->mtAnswerEsay) > 0) { ?>
                                    <tr class="">
                                        <td colspan="4">&nbsp;</td>
                                    </tr>
                                    <thead>
                                        <tr class="table-secondary">
                                            <th>#</th>
                                            <th>{{$answers->MtCategory->name . ' Esay'}}</th>
                                            <th class="text-center">Max Poin</th>
                                            <th class="text-center">Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        foreach ($answers->mtAnswerEsay as $idx => $rowEsay) {
                                        ?>
                                            <tr>
                                                <td rowspan="2" class="text-center">{{$no}} <input type="hidden" name="mt_answer_esays[{{$idx}}][id]" value="{{$rowEsay->id}}"> <input type="hidden" name="mt_answer_esays[{{$idx}}][mt_question_esay_id]" value="{{$rowEsay->mt_question_esay_id}}"> <input type="hidden" name="mt_answer_esays[{{$idx}}][max_score]" value="{{$rowEsay->max_score}}"> <input type="hidden" name="mt_answer_esays[{{$idx}}][mt_test_header_id]" value="{{$rowEsay->mt_test_header_id}}"> <input type="hidden" name="mt_answer_esays[{{$idx}}][date_start]" value="{{$rowEsay->date_start}}"> <input type="hidden" name="mt_answer_esays[{{$idx}}][date_finish]" value="{{$rowEsay->date_finish}}"> <input type="hidden" name="mt_answer_esays[{{$idx}}][mt_answer_id]" value="{{$rowEsay->mt_answer_id}}"> <input type="hidden" name="mt_answer_esays[{{$idx}}][answer]" value="{{$rowEsay->answer}}"></td>
                                                <td><strong>Pertanyaan</strong> : {{$rowEsay->mtEsay->question}}</td>
                                                <td rowspan="2" class="text-center"><input type="text" class="form-control text-center max" id="max{{$idx}}" value="{{$rowEsay->max_score}}" disabled></td>
                                                <td rowspan="2"><input type="number" class="form-control text-center score" id="point{{$idx}}" min="0" max="{{$rowEsay->max_score}}" name="mt_answer_esays[{{$idx}}][score]" value="{{$rowEsay->score}}"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jawaban</strong> : <i>{{$rowEsay->answer}}</i></td>
                                            </tr>
                                        <?php
                                            $no++;
                                        }

                                        ?>
                                        <tr class="">
                                            <td colspan="3">TOTAL POIN</td>
                                            <td class="text-center"><strong class="nilai"></strong><input type="hidden" class="_nilai" name="esay_point"></td>
                                        </tr>
                                        <tr class="table-info">
                                            <td colspan="2"><strong>NILAI ESAY</strong></td>
                                            <td class="text-center"><strong class="rumus"></strong></td>
                                            <td class="text-center"><strong class="nilai_tot"></strong></td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-success">
                                            <th colspan="3">TOTAL NILAI</th>
                                            <th class="text-center"><strong class="total"></strong></th>
                                        </tr>
                                    </tfoot>
                                <?php
                                } else { ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Data Null</td>
                                    </tr>
                                <?php
                                }

                                ?>

                            </table>
                        </div>
                        <div class="form-group text-right">
                            <div class="custom-control custom-checkbox">
                                <input type="hidden" name="status" value="f">
                                <input class="custom-control-input custom-control-input-danger" type="checkbox" id="customCheckbox4" name="status" value="t" {{($answers->status == 't') ? 'checked' : ''}}>
                                <label for="customCheckbox4" class="custom-control-label">Centang Jika Lulus</label>
                            </div>
                        </div>
                        <hr>
                        <label for="" class="form-label">Komentar</label>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr class="table-warning">
                                        <td colspan="3"><strong>Comment Mentor</strong></td>
                                    </tr>
                                    <?php
                                    foreach ($answers->MtAnswerComment as $idx => $valComment) {
                                        if ($valComment->user->mentor == 't') {
                                    ?>
                                            <tr class="">
                                                <td width="15%">{{$valComment->user->name}}</td>
                                                <td width="65%"> : <i>{{$valComment->comment}}</i></td>
                                                <td class="text-center" width="20%"> {{$valComment->date_comment}}</td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                    <tr class="table-warning">
                                        <td colspan="3"><strong>Comment HRD</strong></td>
                                    </tr>
                                    <?php
                                    foreach ($answers->MtAnswerComment as $idx => $valComment) {
                                        if ($valComment->user->mentor == 'f') {
                                    ?>
                                            <tr class="">
                                                <td width="15%">{{$valComment->user->name}}</td>
                                                <td width="65%"> : <i>{{$valComment->comment}}</i></td>
                                                <td class="text-center" width="20%"> {{$valComment->date_comment}}</td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Beri Komentar</label>
                            <textarea name="comment" class="form-control" rows="5" placeholder="Beri komentar..."></textarea>
                        </div>
                        <div class="mb-5 text-right">
                            <button class="btn btn-success" type="submit">Simpan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

<script src="{{ asset('admin/endusers/plugins/jquery/jquery.min.js') }}"></script>
<script>
    $(document).ready(function() {
        calculate(0, 0);
        $("#penilaian").delegate(".score", "keyup change", function() {
            var qty = $(this);
            var tr = $(this).parent().parent();
            var max = tr.find('.max').val();

            if (parseInt(qty.val()) > parseInt(max)) {
                toastr.warning('nilai maksimal ' + ' ' + max);
                qty.val('');
            }
            calculate(0, 0);
        });


        function calculate() {
            var net_total = 0;
            var bobot_esay = <?php echo $answers->MtCategory->bobot_esay ?>;
            var nilai_pilgan = <?php echo ($answers->point*$answers->MtCategory->bobot_pilihan) / 100 ?>;

            $(".score").each(function(data) {
                net_total += isNaN(parseInt($(this).val())) ? 0 : parseInt($(this).val());
            });

            $('.nilai').text(net_total);
            $('._nilai').val(net_total);

            let nilai_tot = (parseInt(net_total) * bobot_esay) / 100
            $('.nilai_tot').text(nilai_tot);

            $('.rumus').text('(' + net_total + '*' + bobot_esay + '%)');
            $('.total').text(parseFloat(nilai_tot) + parseFloat(nilai_pilgan));
        }
    })
  
</script>