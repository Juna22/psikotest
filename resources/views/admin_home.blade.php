@extends('admin_layouts.admin_app')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-danger card-outline">
                <div class="card-body">
                    <p>Data test Bulan ini (individu)</p>
                    <div class="card-body table-responsive p-0" style="height: 300px;">
                        <table class="table table-head-fixed text-nowrap">
                            <thead>
                                <tr>
                                    <th>Tgl Mulai</th>
                                    <th>Plant</th>
                                    <th>Nama</th>
                                    <th>No. KTP</th>
                                    <th>Level</th>
                                    <th>Keterangan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                // dd($list_individu);
                                foreach ($list_individu as $key) {
                                    $par_show = URL::to('/admin/datatest') . '/' . Crypt::encrypt($key->id);;
                                    echo "
                                        <tr>
                                            <td>".date('d-m-Y', strtotime($key->tgl_mulai))."</td>
                                            <td>".$key->user->plant."</td>
                                            <td>".$key->user->name."</td>
                                            <td>$key->no_ktp</span></td>
                                            <td>". $key->level_jabatan->lvl_nama ."</td>
                                            <td>$key->keterangan</td>
                                            <td><button class='btn btn-default btn-sm' type='button' onClick=window.location='$par_show'>View</button></td>
                                        </tr>";
                                }
                                @endphp
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card card-danger card-outline">
                <div class="card-body">
                    <p>Data test Bulan ini (Group)</p>
                    <div class="card-body table-responsive p-0" style="height: 300px;">
                        <table class="table table-head-fixed text-nowrap">
                            <thead>
                                <tr>
                                    <th>Kode Batch</th>
                                    <th>Tgl Mulai</th>
                                    <th>Tgl Selesai</th>
                                    <th>Group Test</th>
                                    <th>Keterangan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                foreach ($list_group as $key) {
                                    $par_show = URL::to('/admin/datatestgroup') . '/' . Crypt::encrypt($key->id);
                                    echo "
                                        <tr>
                                            <td>$key->kode_batch</td>
                                            <td>".date('d-m-Y', strtotime($key->tgl_mulai))."</td>
                                            <td>".date('d-m-Y', strtotime($key->tgl_selesai))."</td>
                                            <td>". $key->group_test->gth_nama."</td>
                                            <td>$key->keterangan</td>
                                            <td><button class='btn btn-default btn-sm' type='button' onClick=window.location='$par_show'>View</button></td>
                                        </tr>";
                                }
                                @endphp
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
