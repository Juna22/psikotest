@extends('layouts.app')
@include('layouts.action-ajax')
@section('content')
    <div class="row">
        <div class="col-md-3">

            <div class="card card-danger card-outline">
                <div class="card-body box-profile">
                    <div class="text-center">
                        <img class="profile-user-img img-fluid img-circle" src="{{ asset('foto/user.png') }}"
                            alt="User profile picture">
                    </div>
                    <h3 class="profile-username text-center">{{ Auth::user()->name }}</h3>
                    <p class="text-muted text-center">{{ Auth::user()->tgl_lahir }}</p>
                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>No. KTP</b> <a class="float-right">{{ Auth::user()->no_ktp }}</a>
                        </li>

                        @if (!empty(Auth::user()->id_karyawan))
                            <li class="list-group-item">
                                <b>ID Karyawan</b> <a class="float-right">{{ Auth::user()->id_karyawan }}</a>
                            </li>
                        @endif

                        <li class="list-group-item">
                            <b>Email</b> <a class="float-right">{{ Auth::user()->email }}</a>
                        </li>
                        <li class="list-group-item">
                            <b>No. Hp</b> <a class="float-right">{{ Auth::user()->phone }}</a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="col-md-9">

            <div class="card card-danger card-outline">
                <div class="card-header p-0 pt-1">
                    <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link {{ empty(old('tabs_id')) ? 'active' : '' }}"
                                id="custom-tabs-one-information-tab" data-toggle="pill" href="#custom-tabs-one-information"
                                role="tab" aria-controls="custom-tabs-one-information"
                                aria-selected="true">Information</a>
                        </li>
                        {{-- <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-curriculum-tab" data-toggle="pill"
                                href="#custom-tabs-one-curriculum" role="tab" aria-controls="custom-tabs-one-curriculum"
                                aria-selected="false">Application Form</a>
                        </li> --}}
                        <li class="nav-item" onclick="reloadtable()">
                            <a class="nav-link" id="custom-tabs-one-activity-tab" data-toggle="pill"
                                href="#custom-tabs-one-activity" role="tab" aria-controls="custom-tabs-one-activity"
                                aria-selected="false">Activity</a>
                        </li>
                        {{-- <li class="nav-item">
                            <a class="nav-link {{ old('tabs_id') == 'settings' ? 'active' : '' }}"
                                id="custom-tabs-one-settings-tab" data-toggle="pill" href="#custom-tabs-one-settings"
                                role="tab" aria-controls="custom-tabs-one-settings" aria-selected="false">Settings</a>
                        </li> --}}
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="custom-tabs-one-tabContent">
                        <div class="tab-pane fade {{ empty(old('tabs_id')) ? 'active show' : '' }}"
                            id="custom-tabs-one-information" role="tabpanel"
                            aria-labelledby="custom-tabs-one-information-tab">
                            {!! $tab_info['informations'] !!}
                        </div>

                        <div class="tab-pane fade {{ old('tabs_id') == 'activity' ? 'active show' : '' }}"
                            id="custom-tabs-one-activity" role="tabpanel" aria-labelledby="custom-tabs-one-activity-tab">
                            <div class="table-responsive">
                                <table id="dtActivity" class="table table-bordered table-hover table-sm"
                                    style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th style="width:3%;text-align: center">#</th>
                                            <th style="width:3%;text-align: center">Action</th>
                                            <th style="width:20%;text-align: left">Position</th>
                                            <th style="width:12%;text-align: center">Date Start</th>
                                            <th style="width:12%;text-align: center">End Date</th>
                                            <th style="width:50%;text-align: left">Description</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ old('tabs_id') == 'curriculum' ? 'active show' : '' }}"
                            id="custom-tabs-one-curriculum" role="tabpanel"
                            aria-labelledby="custom-tabs-one-curriculum-tab">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Quick Example</h3>
                                </div>


                            </div>
                        </div>

                        <div class="tab-pane fade {{ old('tabs_id') == 'settings' ? 'active show' : '' }}"
                            id="custom-tabs-one-settings" role="tabpanel" aria-labelledby="custom-tabs-one-settings-tab">

                            <div class="col-md-6">
                                <form id="ResetPwdForm" class="form-horizontal" method="POST"
                                    action="{{ route('changepwd') }}">
                                    @csrf

                                    <input type="hidden" name="tabs_id" id="tabs_id" value="settings">
                                    <div class="form-group">
                                        <label for="username">User ID</label>
                                        <input type="text" name="username" class="form-control form-control-sm"
                                            id="username" placeholder="Enter User ID" value="{{ Auth::user()->username }}"
                                            readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Old Password</label>
                                        <input type="password" name="password"
                                            class="form-control form-control-sm @error('password') is-invalid @enderror"
                                            id="password" placeholder="Password" value="{{ old('password') }}">
                                        @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="newpass">New Password</label>
                                        <input type="password" name="newpass"
                                            class="form-control form-control-sm @error('newpass') is-invalid @enderror"
                                            id="newpass" placeholder="Password" value="{{ old('newpass') }}">

                                        @error('newpass')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-danger btn-sm">Update</button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div>

    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            var table = $('#dtActivity').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('getactivity') }}",
                    type: 'GET',
                },
                columns: [{
                        className: "text-center",
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        className: "text-center",
                        name: 'action',
                        data: 'action'
                    },
                    {
                        className: "text-left",
                        data: 'lvl_nama',
                        name: 'lvl_nama'
                    },
                    {
                        className: "text-center",
                        data: 'tgl_mulai',
                        name: 'tgl_mulai'
                    },
                    {
                        className: "text-center",
                        data: 'tgl_selesai',
                        name: 'tgl_selesai'
                    },
                    {
                        className: "text-left",
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                ]
            });


        });

        function reloadtable() {
            $('#dtActivity').DataTable().ajax.reload();
        }
    </script>
@endpush
