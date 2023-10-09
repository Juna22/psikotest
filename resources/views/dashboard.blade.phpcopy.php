@extends('layouts.app')

@section('content')
<!-- top tiles -->
<div class="row tile_count">
    <div class="col-md-2 col-sm-4 col-xs-6 tile_stats_count">
        <span class="count_top"><i class="fa fa-user"></i> Total Karyawan</span>
        <div class="count" id="js-totemp"></div>
        <span class="count_bottom"><i class="green">Karyawan</i></span>
    </div>
    <div class="col-md-8 col-sm-4 col-xs-6 tile_stats_count">
        <span class="count_top">&nbsp;</span>
        <div class="count"><img width='65' height='65' src={{ asset('admin/production/images/logo-pt-arna.png') }}> PT.
            ARWANA CITRAMULIA TBK</div>
        <span class="count_bottom">&nbsp;</span>
    </div>
</div>
<!-- /top tiles -->

<div class="row">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Informasi <small>Tambahan</small></h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                            aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Settings 1</a>
                            </li>
                            <li><a href="#">Settings 2</a>
                            </li>
                        </ul>
                    </li>
                    <li><a class="close-link"><i class="fa fa-close"></i></a>
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <article class="media event">
                    <a class="pull-left date">
                        <p class="month">Aug</p>
                        <p class="day">11</p>
                    </a>
                    <div class="media-body">
                        <a class="title" href="#">Hari Idul Adha</a>
                        <p>Arwana Merawakan Idul Adha.</p>
                    </div>
                </article>
                <article class="media event">
                    <a class="pull-left date">
                        <p class="month">Aug</p>
                        <p class="day">17</p>
                    </a>
                    <div class="media-body">
                        <a class="title" href="#">Hari Kemerdekaan</a>
                        <p>Arwana merayakan kemerdekaan untuk semua karyawan.</p>
                    </div>
                </article>
                <article class="media event">
                    <a class="pull-left date">
                        <p class="month">Aug</p>
                        <p class="day">23</p>
                    </a>
                    <div class="media-body">
                        <a class="title" href="#">Hari ulang tahun Bpk. Andre</a>
                    </div>
                </article>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="x_panel tile fixed_height_320">
            <div class="x_title">
                <h2>Karyawan Habis Kontrak</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                            aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Settings 1</a>
                            </li>
                            <li><a href="#">Settings 2</a>
                            </li>
                        </ul>
                    </li>
                    <li><a class="close-link"><i class="fa fa-close"></i></a>
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>
            {{ Auth::user()->role }}
            {{-- @foreach ($exp_contract as $exp)
            <ul class="list-unstyled top_profiles scroll-view"> 
              <li class="media event">
                <a class="pull-left border-blue profile_thumb">
                  <i class="fa fa-user blue"></i>
                </a>
                <div class="media-body">
                  <a class="title" href="#">{{$exp->emp_name}}</a>
            <p>{{$exp->department}}</p>
            <p> <small>{{name_date($exp->expired_contract)}}</small>
            </p>
        </div>
        </li>
        <br>
        <div class="media-body" align="center">
            <button type="button" class="btn btn-success btn-sm">List Detail</button>
        </div>
        </ul>
        @endforeach --}}
    </div>
</div>

<div class="col-md-4 col-sm-4 col-xs-12">
    <div class="x_panel tile fixed_height_320 overflow_hidden">
        <div class="x_title">
            <h2>Karyawan Tidak Hadir</h2>
            <ul class="nav navbar-right panel_toolbox">
                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i
                            class="fa fa-wrench"></i></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="#">Settings 1</a>
                        </li>
                        <li><a href="#">Settings 2</a>
                        </li>
                    </ul>
                </li>
                <li><a class="close-link"><i class="fa fa-close"></i></a>
                </li>
            </ul>
            <div class="clearfix"></div>
        </div>
        <ul class="list-unstyled top_profiles scroll-view">
            {{-- @foreach ($absent as $absent)
              <li class="media event">
                <div class="media-body">
                  <a class="pull-left border-green profile_thumb">
                    <i class="fa fa-user green"></i>
                  </a>                      
                  <p><a class="title" href="#"><small>{{$absent->emp_name}}</small></a></p>
            <p><small>{{$absent->department}}</small></p>
    </div>
    </li>
    @endforeach --}}
    <br>
    <div class="media-body" align="center">
        <button type="button" class="btn btn-success btn-sm">List Detail</button>
    </div>
    </ul>
</div>
</div>

<div class="row">
    <div class="col-md-8 col-sm-8 col-xs-8">
        <div class="dashboard_graph">

            <div class="row x_title">
                <div class="col-md-6">
                    <h3>Statistic Karyawan Baru & Karyawan Keluar</h3>
                </div>
                <div class="col-md-6">
                    <div id="reportrange" class="pull-right"
                        style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc">
                        <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                        <span>December 30, 2014 - January 28, 2015</span> <b class="caret"></b>
                    </div>
                </div>
            </div>

            <div class="col-md-9 col-sm-9 col-xs-12">
                <div id="placeholder33" style="height: 260px; display: none" class="demo-placeholder"></div>
                <div style="width: 100%;">
                    <div id="canvas_dahs" class="demo-placeholder" style="width: 100%; height:270px;"></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3 col-xs-12 bg-white">
                <div class="x_title">
                    <h2>Statistic</h2>
                    <div class="clearfix"></div>
                </div>

                <div class="col-md-12 col-sm-12 col-xs-6">
                    <div>
                        <p>New Hire</p>
                        <div class="">
                            <div class="progress progress_sm" style="width: 10%;">
                                <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="80"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <p>Exit Employee</p>
                        <div class="">
                            <div class="progress progress_sm" style="width: 76%;">
                                <div class="progress-bar bg-green" role="progressbar" data-transitiongoal="60"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="clearfix"></div>
        </div>
    </div>

    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="x_panel tile fixed_height_320 overflow_hidden">
            <div class="x_title">
                <h2>Statistic Total Kehadiran</h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                            aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                            <li><a href="#">Settings 1</a>
                            </li>
                            <li><a href="#">Settings 2</a>
                            </li>
                        </ul>
                    </li>
                    <li><a class="close-link"><i class="fa fa-close"></i></a>
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="" style="width:100%">
                    <tr>
                        {{-- <th style="width:37%;">
                    <p>{{str_date($tgl_pertama)}} - {{str_date($tgl_terakhir)}}</p>
                        </th> --}}
                        <th>
                            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7">
                                <p class="">Device</p>
                            </div>
                            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
                                <p class="">Progress</p>
                            </div>
                        </th>
                    </tr>
                    {{-- <tr>
                  <td>
                    <canvas id="canvas1" height="140" width="140" style="margin: 15px 10px 10px 0"></canvas>
                  </td>
                  <td>
                    <table class="tile_info">
                      <tr>
                        <td>
                          <p><i class="fa fa-square green"></i>Hadri </p>
                        </td>
                        <td>{{$hadir->jml_absen}}</td>
                    </tr>
                    <tr>
                        <td>
                            <p><i class="fa fa-square blue"></i>Cuti </p>
                        </td>
                        <td>{{$cuti->jml_cuti}}</td>
                    </tr>
                    <tr>
                        <td>
                            <p><i class="fa fa-square purple"></i>Sakit </p>
                        </td>
                        <td>{{$sakit->jml_sakit}}</td>
                    </tr>
                    <tr>
                        <td>
                            <p><i class="fa fa-square red"></i>Tidak Hadir </p>
                        </td>
                        <td>{{$tdk_hadir->jml_absen}}</td>
                    </tr>
                </table>
                </td>
                </tr> --}}
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
$(document).ready(function() {
    $('#world-map-gdp').vectorMap({
        map: 'world_mill_en',
        backgroundColor: 'transparent',
        zoomOnScroll: false,
        series: {
            regions: [{
                values: gdpData,
                scale: ['#E6F2F0', '#149B7E'],
                normalizeFunction: 'polynomial'
            }]
        },
        onRegionTipShow: function(e, el, code) {
            el.html(el.html() + ' (GDP - ' + gdpData[code] + ')');
        }
    });
});
</script>
<!-- /jVectorMap -->

<!-- Skycons -->
<script>
$(document).ready(function() {
    var icons = new Skycons({
            "color": "#73879C"
        }),
        list = [
            "clear-day", "clear-night", "partly-cloudy-day",
            "partly-cloudy-night", "cloudy", "rain", "sleet", "snow", "wind",
            "fog"
        ],
        i;

    for (i = list.length; i--;)
        icons.set(list[i], list[i]);

    icons.play();
});
</script>
<!-- /Skycons -->

<!-- Doughnut Chart -->
{{-- <script>
    $(document).ready(function() {
        var options = {
            legend: false,
            responsive: false
        };

        new Chart(document.getElementById("canvas1"), {
            type: 'doughnut',
            tooltipFillColor: "rgba(51, 51, 51, 0.55)",
            data: {
                labels: [
                    "Blackberry",
                    "Other",
                    "Leave",
                    "Present"
                ],
                datasets: [{
                    data: [{{ $sakit->jml_sakit }}, {{ $tdk_hadir->jml_absen }},
{{ $cuti->jml_cuti }}, {{ $hadir->jml_absen }}
],
backgroundColor: [
"#9B59B6",
"#E74C3C",
"#3498DB",
"#26B99A"
],
hoverBackgroundColor: [
"#9B59B6",
"#E74C3C",
"#3498DB",
"#26B99A"
]
}]
},
options: options
});
});
</script> --}}
<!-- /Doughnut Chart -->

<!-- bootstrap-daterangepicker -->
<script>
$(document).ready(function() {

    var cb = function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    };

    var optionSet1 = {
        startDate: moment().subtract(29, 'days'),
        endDate: moment(),
        minDate: '01/01/2012',
        maxDate: '12/31/2015',
        dateLimit: {
            days: 60
        },
        showDropdowns: true,
        showWeekNumbers: true,
        timePicker: false,
        timePickerIncrement: 1,
        timePicker12Hour: true,
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month')
                .endOf('month')
            ]
        },
        opens: 'left',
        buttonClasses: ['btn btn-default'],
        applyClass: 'btn-small btn-primary',
        cancelClass: 'btn-small',
        format: 'MM/DD/YYYY',
        separator: ' to ',
        locale: {
            applyLabel: 'Submit',
            cancelLabel: 'Clear',
            fromLabel: 'From',
            toLabel: 'To',
            customRangeLabel: 'Custom',
            daysOfWeek: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
            monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                'September', 'October', 'November', 'December'
            ],
            firstDay: 1
        }
    };
    $('#reportrange span').html(moment().subtract(29, 'days').format('MMMM D, YYYY') + ' - ' + moment()
        .format('MMMM D, YYYY'));
    $('#reportrange').daterangepicker(optionSet1, cb);
    $('#reportrange').on('show.daterangepicker', function() {
        console.log("show event fired");
    });
    $('#reportrange').on('hide.daterangepicker', function() {
        console.log("hide event fired");
    });
    $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
        console.log("apply event fired, start/end dates are " + picker.startDate.format(
            'MMMM D, YYYY') + " to " + picker.endDate.format('MMMM D, YYYY'));
    });
    $('#reportrange').on('cancel.daterangepicker', function(ev, picker) {
        console.log("cancel event fired");
    });
    $('#options1').click(function() {
        $('#reportrange').data('daterangepicker').setOptions(optionSet1, cb);
    });
    $('#options2').click(function() {
        $('#reportrange').data('daterangepicker').setOptions(optionSet2, cb);
    });
    $('#destroy').click(function() {
        $('#reportrange').data('daterangepicker').remove();
    });
});
</script>
<!-- /bootstrap-daterangepicker -->

<!-- gauge.js -->
<script>
var opts = {
    lines: 12,
    angle: 0,
    lineWidth: 0.4,
    pointer: {
        length: 0.75,
        strokeWidth: 0.042,
        color: '#1D212A'
    },
    limitMax: 'false',
    colorStart: '#1ABC9C',
    colorStop: '#1ABC9C',
    strokeColor: '#F0F3F3',
    generateGradient: true
};
var target = document.getElementById('foo'),
    gauge = new Gauge(target).setOptions(opts);

gauge.maxValue = 6000;
gauge.animationSpeed = 32;
gauge.set(3200);
gauge.setTextField(document.getElementById("gauge-text"));
</script>
<!-- /gauge.js -->
<script type="text/javascript">
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function loadTotEmployee() {
    $('#js-totemp').show().html(
        "<td colspan=11 align=center><img width='50' height='50' src={{ asset('admin/production/images/loading.gif') }}/></td>"
    );
    $.ajax({
        type: "GET",
        dataType: "json",
        url: "api/home/",
        success: function(response) {
            if (!response || response.length === 0) {
                $('#js-totemp').text("0");
            }
            $.each(response, function(key, value) {
                $('#js-totemp').text(value.emp_code);
            });
            //$('.js-data').html(rows);
        }
    });
}
loadTotEmployee();


function showSoal(id) {
    $.ajax({
        type: "GET",
        dataType: "json",
        url: "{{ url('/dashboard/showdetailtest') }}" + '/' + id,
        success: function(result) {
            if (result.message == 'success') {
                // alert(result.message);
                $('#ts_title').html(result.ts_title);
                $('#ts_body').html(result.ts_body);

            } else {
                alert(result.message);
            }
        },
        error: function(response) {
            var errors = response.responseJSON;
            console.log(errors.message);
        }
    });
}
</script>
@endpush