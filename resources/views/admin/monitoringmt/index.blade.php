@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')

<div class="container-fluid">
    <div class="card card-danger card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-clipboard-list"></i>
                Penilaian MT
            </h3>

            <div class="card-tools">
                <div class="btn-group">
                    <button type="button" class="btn btn-default btn-xs ml-1" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form class="form-horizontal">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-label">Date</label>
                            <div class="input-group input-daterange" id="datepicker">
                                <input type="date" class="form-control form-control-sm  start" name="date_from" placeholder="start date" value="{{date('Y-m-d', strtotime('-1 week'))}}">
                                <span class="input-group-text form-control-sm ">to</span>
                                <input type="date" class="form-control form-control-sm  end" name="date_to" placeholder="end date" value="{{date('Y-m-d')}}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="" class="form-label">Category</label>
                            <select name="category" class="form-control form-control-sm  category" style="width: 100%;" data-placeholder="Category...">
                                <option value=""></option>
                                <?php
                                foreach ($mtCategories as $key => $valCategory) { ?>
                                    <option value="{{$valCategory->id}}">{{$valCategory->name}}</option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-danger btn-sm" type="button" style="margin-top: 32px;" href="javascript:void(0)" onclick="showData()">
                            Search
                        </button>
                    </div>
            </form>
            <br>
            <hr>
            <div class="table-responsive">
                <table id="dt-table" class="table table-striped table-bordered table-sm"  style="width:100%;">
                    <thead>
                        <tr class="table-secondary text-center">
                            <th>#</th>
                            <th>MT User</th>
                            <th>Kategori Test</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>_</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center">Data Null</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


@endsection

@push('js')
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function() {
        $('.category').select2({
            allowClear: true
        });

        var table = $('#dt-table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: "{{ route('monitoringmt.index') }}",
                type: 'GET',
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                    className: "text-center"
                },
                {
                    data: 'mt_user',
                    name: 'mt_user'
                },
                {
                    data: 'category',
                    name: 'category'
                },
                {
                    data: 'date_start',
                    name: 'date_start'
                },
                {
                    className: "text-center",
                    data: 'status',
                    name: 'status'
                },
                {
                    className: "text-center",
                    name: 'action',
                    data: 'action'
                },
            ]
        });

        showData();
    });

    function showData() {

        if ($('.category').val() == '') {
            $('#dt-table').DataTable()
    .ajax.url(
        "{{ route('monitoringmt.index') }}?date_from=" + $('.start').val() + "&date_to=" + $('.end').val()
    )
    .load();
        } else {
            $('#dt-table').DataTable()
    .ajax.url(
        "{{ route('monitoringmt.index') }}?category="+$('.category').val()+"&date_from=" + $('.start').val() + "&date_to=" + $('.end').val()
    )
    .load();  
        }

}
</script>
@endpush