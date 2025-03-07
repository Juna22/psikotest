@extends('layouts.app')
@include('layouts.action-ajax')
@section('content')

<div class="card card-danger card-outline">
    <div class="card-header">
        <h3 class="card-title text-danger">
            <i class="fas fa-newspaper"></i> Detail Hasil
        </h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr class="table-secondary">
                        <th class="text-center">No</th>
                        <th>Kategori Soal</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center">Nilai Pilihan Ganda</th>
                        <th class="text-center">Nilai Esay</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="text-center">1</th>
                        <th>{{$answers->MtCategory->name}}</th>
                        <th class="text-center">{{$answers->date_start}}</th>
                        <th class="text-center">{{($answers->point * $answers->MtCategory->bobot_pilihan) / 100}}</th>
                        <th class="text-center">{{($answers->esay_point * $answers->MtCategory->bobot_esay) / 100}}</th>
                    </tr>

                    <tr class="table-warning">
                        <td colspan="5"><strong>Comment Mentor :</strong></td>
                    </tr>
                    <?php
                    foreach ($answers->mtAnswerComment as $key => $value) {
                        if ($value->user->mentor == 't') {
                    ?>
                            <tr class="">
                                <td width="15%">{{$value->user->name}}</td>
                                <td colspan="2" width="60%"> : <i>{{$value->comment}}</i></td>
                                <td class="text-center" colspan="2" width="25%"> {{$value->date_comment}}</td>
                            </tr>
                    <?php
                        }
                    }
                    ?>

                    <tr class="table-warning">
                        <td colspan="5"><strong>Comment HRD</strong></td>
                    </tr>
                    <?php
                    foreach ($answers->mtAnswerComment as $key => $value) {
                        if ($value->user->mentor == 'f') {
                    ?>
                            <tr class="">
                                <td width="15%"><strong>{{$value->user->name}}</strong></td>
                                <td colspan="2" width="60%"> : <i>{{$value->comment}}</i></td>
                                <td class="text-center" width="25%" colspan="2">{{$value->date_comment}}</td>
                            </tr>
                    <?php
                        }
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection