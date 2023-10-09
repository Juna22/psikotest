<?php date_default_timezone_set('Asia/Jakarta'); ?>
@extends('layouts.app')
@include('layouts.action-ajax')
@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title text-danger">
                        <i class="fas fa-info-circle"></i> Test Info
                    </h3>
                </div>
                <div class="card-body">
                    <strong><i class="fas fa-pencil-alt mr-1"></i> Position</strong>
                    <p class="text-muted">
                        {{ $head_->level_jabatan->lvl_nama }}
                    </p>
                    <hr>
                    <strong><i class="fas fa-hourglass-start"></i> Start Date</strong>
                    <p class="text-muted">
                        {{ date('d-m-Y H:i:s', strtotime($head_->tgl_mulai)) }}
                    </p>
                    <hr>
                    <strong><i class="fas fa-hourglass-end"></i> End Date</strong>
                    <p class="text-muted">
                        {{ date('d-m-Y H:i:s', strtotime($head_->tgl_selesai)) }}
                    </p>
                    <hr>
                    <strong><i class="far fa-file-alt mr-1"></i> Notes</strong>
                    <p class="text-muted">{{ $head_->keterangan }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title text-danger">
                        <i class="fas fa-user-edit"></i> Test List
                    </h3>
                    <div class="card-tools">
                        <ul class="pagination pagination-sm">
                            <li class="page-item"><a href="{{ url('/') }}" class="page-link">&laquo; Back to
                                    Home</a></li>
                        </ul>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dtTest" class="table table-bordered table-hover table-sm" style="width: 100%">
                            <thead>
                                <tr>
                                    <th style="width:5%;text-align: center">#</th>
                                    <th style="width:70%;text-align: left">Test</th>
                                    <th style="width:15%;text-align: center">Duration (m)</th>
                                    <th style="width:10%;text-align: center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($list_soal as $row)
                                    <tr>
                                        <td style="text-align:center">{{ $loop->iteration }}</td>
                                        <td>{{ $row->soal_info->kat_nama }}</td>
                                        <td style="text-align:center" nowrap>{{ $row->waktu }}</td>
                                        <td style="text-align:center" nowrap>
                                            @if (strtotime(date('Y-m-d H:i:s')) >= strtotime($head_->tgl_mulai))
                                                @if (strtotime(date('Y-m-d H:i:s')) >= strtotime($head_->tgl_selesai))
                                                    @if (empty($row->finish_at))
                                                        <button class='btn btn-danger btn-xs' type='button'
                                                            onClick="javascript:void(0)" style="cursor: no-drop;">
                                                            <i class='fas fa-ban'></i> Expired
                                                        </button>
                                                    @else
                                                        <button class='btn btn-outline-success btn-xs' type='button'
                                                            onClick="javascript:void(0)">
                                                            <i class='fas fa-check'></i> Finish
                                                        </button>
                                                    @endif
                                                @elseif (empty($row->finish_at))
                                                    @php
                                                        $linkshow = URL::to('/dashboard/showtest') . '/' . encrypt($row->id);
                                                    @endphp

                                                    <button class="btn btn-outline-info btn-xs" type="button"
                                                        onClick="window.location='{{ $linkshow }}'">
                                                        <i class='fas fa-edit'></i> Start
                                                    </button>
                                                @else
                                                    <button class='btn btn-success btn-xs' type='button'
                                                        onClick="javascript:void(0)">
                                                        <i class='fas fa-check'></i> Finish
                                                    </button>
                                                @endif
                                            @else
                                                <button class='btn btn-warning btn-xs' type='button'
                                                    onClick="javascript:void(0)">
                                                    <i class='fas fa-spin fa-spinner'></i> Waiting
                                                </button>
                                            @endif
                                        </td>

                                    </tr>

                                    <?php $last_seq = $loop->iteration; ?>
                                @endforeach
                            </tbody>
                        </table>
                    </div>


                    <hr>
                    <strong><i class="far fa-file-alt mr-1"></i> Notes</strong>
                    <p class="text-muted">
                        - Soal tes harus dikerjakan sesuai urutan, mulai dari urutan <b>ke-1</b> s.d urutan
                        <b>ke-{{ $last_seq }}</b>. <br>
                        - Refresh halaman ini secara berkala.</b>
                </div>

            </div>
        </div>
    </div>
@endsection




@push('js')
    <script>
        $(document).ready(function() {
            $('#dtTest').DataTable();
        });
    </script>
@endpush
