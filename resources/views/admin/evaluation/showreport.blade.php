@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')
<div class="container-fluid">
    <div class="card card-danger card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit"></i>
                {{ $head_title }}
            </h3>

            <div class="card-tools">
                <div class="btn-group">
                    <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/evaluation-report') }}">
                        &laquo; Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="item form-group row">
                <label class="control-label col-md-2 col-sm-2 col-xs-12 mb-2">NIK</label>
                <div class="col-md-4 col-sm-4 col-xs-12 mb-2">
                    <input type="text" class="form-control" value="{{$evaluation->user->no_ktp}}" readonly="">
                </div>
                <label class="control-label col-md-2 col-sm-2 col-xs-12 mb-2">Kode Periode</label>
                <div class="col-md-4 col-sm-4 col-xs-12 mb-2">
                    <input type="text" class="form-control" value="{{$evaluation->schedule->code}}" readonly="">
                </div>
                <label class="control-label col-md-2 col-sm-2 col-xs-12 mb-2">Nama MT
                </label>
                <div class="col-md-4 col-sm-4 col-xs-12 mb-2">
                    <input type="text" class="form-control" value="{{$evaluation->user->name}}" readonly="">
                </div>
                <label class="control-label col-md-2 col-sm-2 col-xs-12 mb-2">Tgl. Evaluasi</label>
                <div class="col-md-4 col-sm-4 col-xs-12 mb-2">
                    <input type="text" class="form-control" value="{{date('Y-m-d', strtotime($evaluation->created_at))}}" readonly="">
                </div>
                <label class="control-label col-md-2 col-sm-2 col-xs-12 mb-2">Trainer</label>
                <div class="col-md-4 col-sm-4 col-xs-12 mb-2">
                    <input type="text" class="form-control" value="{{$evaluation->trainer->name}}" readonly="">
                </div>
                <label class="control-label col-md-2 col-sm-2 col-xs-12 mb-2">Kategori</label>
                <div class="col-md-4 col-sm-4 col-xs-12 mb-2">
                    <input type="text" class="form-control" value="{{$evaluation->schedule->mtCategory->name}}" readonly="">
                </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr class="bg-danger text-center">
                            <th width="45%">Aspek Nilai</th>
                            <th width="15%">Bobot (%)</th>
                            <th width="20%">Score</th>
                            <th width="20%">Real Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $header = array();

                        foreach ($evaluation->detail as $idx => $rowVal) {
                            foreach ($categories as $rowCategory) {
                                if ($rowCategory->id === $rowVal->indicator->evaluation_category_id) {
                                    $header[$rowCategory->category][] = $rowVal;
                                }
                            }
                        }


                        $c_real = array();
                        foreach ($header as $key => $valHeader) { ?>
                            <tr class="table-warning">
                                <td colspan="4"><strong>{{$key}}</strong></td>
                            </tr>
                            <?php

                            foreach ($valHeader as $idx => $valRow) {
                                $c_real[] = ((!empty($valRow->indicator->weight)) ? (($valRow->indicator->weight * $valRow->value) / 100) : 0);
                            ?>
                                <tr>
                                    <td>{{$valRow->indicator->sub_indicator}}</td>
                                    @if($valRow->indicator->weight != null)
                                    <td class="text-center">{{!empty($valRow->indicator->weight) ? $valRow->indicator->weight : 0}} %</td>
                                    <td class="text-center">{{$valRow->value}}</td>
                                    <td class="text-center">{{(!empty($valRow->indicator->weight)) ? (($valRow->indicator->weight * $valRow->value) / 100) : 0}}</td>

                                    @else
                                    <td colspan="3">{{$valRow->offer}}</td>

                                    @endif
                                </tr>
                        <?php
                            }
                        }
                        ?>
                        <tr class="table-info">
                            <td colspan="3"><strong>AKUMULASI NILAI</strong></td>
                            <td class="text-center"><strong>{{(array_sum($c_real))}}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr class="table-secondary text-center">
                                    <th colspan="2">GRADE</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <tr>
                                    <td width="50%"><strong>4.5 - 5</strong></td>
                                    <td width="50%"><strong>A</strong></td>
                                </tr>
                                <tr>
                                    <td width="50%"><strong>4 - 4.5</strong></td>
                                    <td width="50%"><strong>B</strong></td>
                                </tr>
                                <tr>
                                    <td width="50%"><strong>3.5 - 4</strong></td>
                                    <td width="50%"><strong>C</strong></td>
                                </tr>
                                <tr>
                                    <td width="50%"><strong>3 - 3.5</strong></td>
                                    <td width="50%"><strong>C+</strong></td>
                                </tr>
                                <tr>
                                    <td width="50%"><strong>
                                            < 3</strong>
                                    </td>
                                    <td width="50%"><strong>D</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-8 text-center">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <tbody>
                                <tr>
                                    <td>
                                        <h4>NILAI GRADE</h4>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span style="font-size: 95px;">
                                            <?php
                                            $grade = '';

                                            if ((array_sum($c_real)) <= floatval(5) && ((array_sum($c_real))) >= floatval(4.5)) {
                                                $grade = 'A';
                                            } else if ((array_sum($c_real)) <= floatval(4.5) && ((array_sum($c_real))) >= floatval(4)) {
                                                $grade = 'B';
                                            } else if ((array_sum($c_real)) <= floatval(4) && ((array_sum($c_real))) >= floatval(3.5)) {
                                                $grade = 'C';
                                            } else if ((array_sum($c_real)) <= floatval(3.5) && ((array_sum($c_real))) >= floatval(3)) {
                                                $grade = 'C+';
                                            } else {
                                                $grade = 'D';
                                            }

                                            ?>
                                            {{$grade}}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection