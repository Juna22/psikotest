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
                                <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/grouptest') }}">
                                    &laquo; Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                    <form id="frm-data" class="form-horizontal" method="POST" action="{{ $action }}">
                        <div class="card-body">
                            {!! $method !!}
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="gth_kode">Group Code</label>
                                        <input type="text" name="gth_kode"
                                            class="form-control form-control-sm @error('gth_kode') is-invalid @enderror"
                                            id="gth_kode" placeholder="Group Code"
                                            value="{{ old('gth_kode', isset($data->gth_kode) ? $data->gth_kode : 'OTOMATIS') }}"
                                            readonly>
                                        @error('gth_kode')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="gth_nama">Group Name</label>
                                        <input type="text" name="gth_nama"
                                            class="form-control form-control-sm @error('gth_nama') is-invalid @enderror"
                                            id="gth_nama" placeholder="Group Name"
                                            value="{{ old('gth_nama', isset($data->gth_nama) ? $data->gth_nama : '') }}">
                                        @error('gth_nama')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <table class="table table-bordered table-hover table-sm">
                                        <tr class="bg-danger">
                                            <th class="text-center" width="50px">#</th>
                                            <th>Kategori Test</th>
                                            <th class="text-right" width="150px">Durasi (mnt)</th>
                                        </tr>
                                        @php
                                            $arr_jns = [];
                                            if (isset($data->group_detail)) {
                                                foreach ($data->group_detail as $ks => $abc) {
                                                    $arr_jns[$ks] = $abc->gtd_kat;
                                                }
                                            }
                                        @endphp

                                        @if ($arr_kategori)
                                            @php
                                                
                                                $n = 1;
                                                foreach ($arr_kategori as $kt) {
                                                    if (in_array($kt->id, $arr_jns)) {
                                                        $_checked = 'checked';
                                                        $_urut = array_search($kt->id, $arr_jns);
                                                        $_durasi = $data->group_detail[$_urut]->gtd_times;
                                                        $_seq = $kt->kat_seq;
                                                    } else {
                                                        $_checked = '';
                                                        $_durasi = $kt->kat_times;
                                                        $_seq = $kt->kat_seq;
                                                    }
                                                
                                                    echo '  <tr>
                                                                    <td class="text-center">
                                                                        <input type="hidden" name="kat[]" id="kat_' .
                                                        $n .
                                                        '" value="' .
                                                        encrypt($kt->id) .
                                                        '">
    
                                                            <input type="hidden" name="katnama[]" id="katnama_' .
                                                        $n .
                                                        '" value="' .
                                                        $kt->kat_nama .
                                                        '">
                                                                        <div class="custom-control custom-checkbox">
                                                                            <input class="custom-control-input custom-control-input-danger" type="checkbox" id="chk_' .
                                                        $n .
                                                        '" name="chk[]" value="' .
                                                        ($n - 1) .
                                                        '" ' .
                                                        $_checked .
                                                        '>
                                                                            <label for="chk_' .
                                                        $n .
                                                        '" class="custom-control-label"></label>
                                                                            </div>
                                                            </td><td>' .
                                                        $kt->kat_nama .
                                                        '</td>
                                                                    <td><input type="text" name="kat_times[]"
                                                class="form-control form-control-sm text-right"
                                                placeholder="Durasi" value="' .
                                                        $_durasi .
                                                        '" onkeyup="hanyanumerik(this.id,this.value);" readonly>
                                                        <input type="hidden" name="kat_seq[]"
                                                class="form-control form-control-sm text-right"
                                                placeholder="Urutan" value="' .
                                                        $_seq .
                                                        '" onkeyup="hanyanumerik(this.id,this.value);" readonly></td>
                                                                </tr>';
                                                    $n++;
                                                }
                                            @endphp
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer clearfix">
                            {!! $button_aksi !!}
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
