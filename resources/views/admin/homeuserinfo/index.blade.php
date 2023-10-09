@extends('admin_layouts.admin_app')
@include('layouts.action-ajax')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i>
                            {{ $head_title }}
                        </h3>

                        <div class="card-tools">
                            <div class="btn-group">
                                @php
                                    $par_edit = URL::to('admin/homeuserinfo') . '/' . encrypt($datas->id) . '/edit';
                                    if ($access_user->edit == 't') {
                                        echo '<a class="btn btn-info btn-sm" type="button" href="' .
                                            $par_edit .
                                            '">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>';
                                    }
                                @endphp
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        {!! $datas->informations !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
