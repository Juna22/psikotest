@php
$waktu_selesai = session()->get('waktu_selesai');
date_default_timezone_set('Asia/Jakarta');
@endphp


@extends('layouts.app')
@include('layouts.action-ajax')
@section('content')
<div class="card">
    <div class="card-header bg-danger">
        <h5 class="text-center mb-1 text-white"><strong>WAKTU ANDA</strong></h5>
        <h1 class="text-center mb-1 text-white"><strong><span id="minute">00</span> : <span id="second">00</span></strong></h1>
    </div>
</div>
<form id="frm-addAnswer" method="POST" action="{{route('storemttest')}}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="date_start" value="{{session()->get('waktu_mulai')}}">
    <input type="hidden" name="mt_test_header_id" value="{{$det_->id}}">
    <input type="hidden" name="mt_category_id" value="{{$check->category_id}}">
    <div class="row">
        <div class="col-lg-8">
            <div class="bipolar">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    @php
                    $no = 1;
                    for ($i = 0; $i < count($soal); $i++) { $question=$soal[$i]; @endphp
                         <div class="tab-pane fade <?php echo $i == 0 ? "active show" : "" ?>" id="tab<?php echo $i; ?>" role="tabpanel" aria-labelledby="<?php echo $i; ?>">

                        <div class="card card-body position-relative p-3">
                            <div class="ribbon-wrapper">
                                <div class="ribbon bg-warning">
                                    Soal {{ $no; }}
                                </div>
                            </div>
                            <h6>{{ $question->question }}</h6>
                            <input type="hidden" name="answers[<?php echo $i ?>][question]" value="<?php echo $question->id ?>">
                            <input type="hidden" name="answers[<?php echo $i ?>][score]" value="<?php echo $question->score ?>">
                            <br>
                            <section class="radio-section mb-3">
                                <div class="radio-list">
                                    <input type="hidden" name="answers[<?php echo $i ?>][answer]" value="0">
                                    <div class="row">


                                        <?php
                                        foreach ($question->mtDetails as $key => $value) {
                                        ?>
                                            <div class="col-lg-6">
                                                <div class="radio-item">
                                                    <input type="radio" name="answers[<?php echo $i ?>][answer]" id="radio1<?php echo $key . $i ?>" value="<?php echo $value->id ?>">
                                                    <label for="radio1<?php echo $key . $i ?>" style="font-weight: 400;"><?php echo $value->answer ?></label>
                                                </div>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </section>
                            <br>

                            <?php
                            if ($i < count($soal) - 1) { ?>
                                <div class="text-right" style="position: absolute; right: 15px;bottom: 15px;">
                                    <ul role="tablist" class="nav nav-tabs text-right" style="border-bottom: 0px solid">
                                        <li class="nav-item text-right">
                                            <a href="#tab<?= $i + 1 ?>" id="next<?php echo $i ?>" data-toggle="pill" role="tab" class="nav-link btn btn-warning btn-sm next" onclick="setActive('{{$i. '^'.$i+1}}')">Next</a>
                                        </li>
                                    </ul>
                                </div>
                            <?php
                            }
                            ?>
                        </div>

                </div>


                @php
                $no++;
                }
                @endphp

            </div>

        </div>

        <!-- esay  -->
        <div class="esay">
            <div class="tab-content" id="custom-tabs-one-tabContent">
                @php
                $no = 1;
                for ($i = 0; $i < count($esay); $i++) { $question=$esay[$i]; @endphp 
                    <div class="tab-pane fade <?php echo $i == 0 ? "active show" : "" ?>" id="tabe<?php echo $i; ?>" role="tabpanel" aria-labelledby="esay<?php echo $i; ?>">

                    <div class="card card-body position-relative p-3">
                        <div class="ribbon-wrapper">
                            <div class="ribbon bg-warning">
                                Soal {{ $no; }}
                            </div>
                        </div>
                        <h6>{{ $question->question }}</h6>
                        <input type="hidden" name="esays[<?php echo $i ?>][mt_question_esay_id]" value="<?php echo $question->id ?>">
                        <input type="hidden" name="esays[<?php echo $i ?>][max_score]" value="<?php echo $question->max_score ?>">
                        <hr>
                        <textarea name="esays[<?php echo $i ?>][answer]" class="form-control" rows="5" placeholder="Jawaban..."></textarea>
                        <br>
                        <br>

                        <?php
                        if ($i < count($esay) - 1) { ?>
                            <div class="text-right" style="position: absolute; right: 15px;bottom: 15px;">
                                <ul role="tablist" class="nav nav-tabs text-right" style="border-bottom: 0px solid">
                                    <li class="nav-item text-right">
                                        <a href="#tabe<?= $i + 1 ?>" id="next_esay<?php echo $i ?>" data-toggle="pill" role="tab" class="nav-link btn btn-warning btn-sm next_esay" onclick="setActiveEsay('{{$i. '^'.$i+1}}')">Next</a>
                                    </li>
                                </ul>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
            </div>


            @php
            $no++;
            }
            @endphp

        </div>
    </div>

    </div>

    <div class="col-lg-4">
        <!-- <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4">
                        <strong>Nama Lengkap</strong>
                    </div>
                    <div class="col-md-8">: <i style="font-style: italic;">{{ $user->full_name }}</i></div>
                    <div class="col-lg-4">
                        <strong>NIK/No. KTP</strong>
                    </div>
                    <div class="col-md-8">: <i style="font-style: italic;">{{ $user->nik }}</i></div>
                </div>
                <hr>
                <h5 class="text-center mb-2" style="color:#1b2850 ;"><strong>WAKTU ANDA</strong></h5>
                <h1 class="text-center mb-2" style="color:#1b2850 ;"><strong><span id="minute">00</span> : <span id="second">00</span></strong></h1>
                
            </div>
        </div> -->
        <div class="card card-danger card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">PILIHAN GANDA</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#custom-tabs-one-profile" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">ESAY</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="custom-tabs-one-tabContent">
                    <div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                        <ul class="nav nav-tabs" role="tablist" style="border-bottom: 0px solid">
                            @php
                            for ($i = 0; $i < count($soal); $i++) { $question=$soal[$i]; @endphp <li class="nav-item m-1">
                                <a href="#tab<?php echo $i; ?>" id="pilgan<?php echo $i; ?>" data-toggle="pill" role="tab" aria-controls="<?php echo $i; ?>" class="nav-link btn btn-warning btn-sm e_bipolar <?php echo ($i == 0) ? 'active' : ''  ?>" onCLick="bipolar()"><?php echo $i + 1 ?></a>
                                </li>

                                @php
                                }
                                @endphp
                        </ul>
                    </div>
                    <div class="tab-pane fade" id="custom-tabs-one-profile" role="tabpanel" aria-labelledby="custom-tabs-one-profile-tab">
                        <ul class="nav nav-tabs" role="tablist" style="border-bottom: 0px solid">
                            @php
                            for ($i = 0; $i < count($esay); $i++) { $question=$esay[$i]; @endphp <li class="nav-item m-1">
                                <a href="#tabe<?php echo $i; ?>" id="esay<?php echo $i; ?>" data-toggle="pill" role="tab" aria-controls="esay<?php echo $i; ?>" class="nav-link btn btn-sm btn-warning me-2 float-end e_esay" onCLick="esay()"><?php echo $i + 1 ?></a>
                                </li>

                                @php
                                }
                                @endphp
                        </ul>
                    </div>
                </div>
            </div>

        </div>
        <div class="card card-body">
            <!-- <div class="text-right mt-2"> -->
            <button class="btn btn-success" type="submit">Kirim Jawaban</button>
            <!-- </div> -->
        </div>

    </div>

    </div>
</form>

@endsection

<!-- jQuery -->
<script src="{{ asset('admin/endusers/plugins/jquery/jquery.min.js') }}"></script>
<script>
    var iMax = <?php echo count($soal) - 1 ?>;
    var waktu_selesai = new Date("<?php echo $waktu_selesai; ?>").getTime();
    // Update the count down every 1 second
    var x = setInterval(function() {

        // Get today's date and time
        var now = new Date().getTime();

        // Find the distance between now and the count down date
        var distance = waktu_selesai - now;

        // Time calculations for days, hours, minutes and seconds
        // var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        // var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // If the count down is over, write some text
        if (distance < 0) {
            clearInterval(x);
            document.getElementById("frm-addAnswer").submit();
        } else {
            $('#minute').text(minutes + " menit");
            $('#second').text(seconds + " detik");
        }
    }, 1000);

    $(document).ready(function() {
        $('.esay').hide();
    });

    function bipolar(val) {
        $('.e_esay').removeClass('active');
        $('.next').removeClass('active');
        $('.next_esay').removeClass('active');
        $('.esay').hide();
        $('.bipolar').show();
    }

    function esay(val) {
        $('.e_bipolar').removeClass('active');
        $('.bipolar').hide();
        $('.esay').show();
        $('.next').removeClass('active');
        $('.next_esay').removeClass('active');
    }

    function setActive(param) {
        let exp = param.split("^");
        $('#pilgan' + exp[0]).removeClass('active');
        $('#pilgan' + exp[1]).addClass('active');
        // $('#next' + exp[0]).removeClass('active');
        // $('#next' + exp[0]).attr('aria-selected', 'false');
    }

    function setActiveEsay(param) {
        let exp = param.split("^");
        $('#esay' + exp[0]).removeClass('active');
        $('#esay' + exp[1]).addClass('active');
        // $('#nexte' + exp[0]).removeClass('active');
        // $('#nexte' + exp[0]).attr('aria-selected', 'false');
    }
</script>