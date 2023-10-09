@extends('admin_layouts.admin_app')
@section('content')
    <div class="row">
        <div class="col-md-12">

            <div class="card card-danger card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i>
                        Reset Password
                    </h3>
                </div>
                <div class="card-body">
                    <div class="col-md-6">
                        <form id="ResetPwdForm" class="form-horizontal" method="POST" action="{{ route('changepwd') }}">
                            @csrf

                            <input type="hidden" name="tabs_id" id="tabs_id" value="settings">
                            <div class="form-group">
                                <label for="username">User ID</label>
                                <input type="text" name="username" class="form-control form-control-sm" id="username"
                                    placeholder="Enter User ID" value="{{ Auth::user()->username }}" readonly>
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
@endsection
