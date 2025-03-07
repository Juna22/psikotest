@php
$oldgroup = old('group_kode');
@endphp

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
                            <a class="btn btn-warning btn-sm" type="button" href="{{ url('admin/datatest') }}">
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
                            <div class="col-md-8">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name">Nama</label>
                                            <div class="input-group mb-3">
                                                <input type="text" name="name"
                                                    class="form-control form-control-sm @error('name') is-invalid @enderror"
                                                    id="name" placeholder="Nama"
                                                    value="{{ old('name', isset($data->user->name) ? $data->user->name : '') }}"
                                                    readonly required>

                                                <div class="input-group-append" style="cursor: pointer;"
                                                    onclick="show_peserta('{{ $method }}')">
                                                    <span class="input-group-text"><i
                                                            class="fas fa-search text-danger"></i></span>
                                                </div>
                                                @error('name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input type="hidden" name="no_ktp" id="no_ktp" value="{{ old('no_ktp', isset($data->no_ktp) ? $data->no_ktp : '') }}">
                                            <input type="text" name="email" maxlength="16"
                                                class="form-control form-control-sm @error('email') is-invalid @enderror"
                                                id="email" placeholder="Email"
                                                value="{{ old('email', isset($data->email) ? $data->email : '') }}"
                                                readonly
                                                onkeyup="hanyanumerik(this.id,this.value);copyvalues('username',this.value);"
                                                required>
                                            @error('no_ktp')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="lvl_kode">Level Jabatan</label>
                                            <select name="lvl_kode"
                                                class="form-control select2 form-control-sm @error('lvl_kode') is-invalid @enderror"
                                                id="lvl_kode" style="width: 100%;" required>
                                                <option value="">...</option>
                                                @if ($arr_jabs)
                                                @php
                                                foreach ($arr_jabs as $lv) {
                                                $selected = old('lvl_kode', isset($data->lvl_kode) ? $data->lvl_kode : '') == $lv->lvl_kode ? 'selected' : '';
                                                echo '<option value="' . $lv->lvl_kode . '" ' . $selected . '>' . $lv->lvl_nama . '</option>';
                                                }
                                                @endphp
                                                @endif

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="group_kode">Group Test</label>
                                            <select name="group_kode"
                                                class="form-control select2 form-control-sm @error('group_kode') is-invalid @enderror"
                                                id="group_kode" style="width: 100%;"
                                                onchange="ReloadTest(this.id,this.value)" required>
                                                @if (empty($fl_readonly_mulai))
                                                <option value="">...</option>
                                                @endif
                                                @if ($arr_groups)
                                                @php
                                                foreach ($arr_groups as $gr) {
                                                $selected = old('group_kode', isset($data->group_kode) ? $data->group_kode : '') == $gr->gth_kode ? 'selected' : '';
                                                echo '<option value="' . $gr->gth_kode . '" ' . $selected . '>' . $gr->gth_nama . '</option>';
                                                }
                                                @endphp
                                                @endif

                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="tgl_mulai">Tgl Mulai</label>
                                            <input type="date" name="tgl_mulai"
                                                class="form-control form-control-sm @error('tgl_mulai') is-invalid @enderror"
                                                id="tgl_mulai" placeholder="Tgl Mulai"
                                                value="{{ old('tgl_mulai', isset($data->tgl_mulai) ? $data->tgl_mulai : '') }}"
                                                required {{ $fl_readonly_mulai }}>
                                            @error('tgl_mulai')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="jam_mulai">&nbsp;</label>
                                            <input type="time" name="jam_mulai"
                                                class="form-control form-control-sm @error('jam_mulai') is-invalid @enderror"
                                                id="jam_mulai" placeholder="Jam"
                                                value="{{ old('jam_mulai', isset($data->jam_mulai) ? $data->jam_mulai : '') }}"
                                                required {{ $fl_readonly_mulai }}>
                                            @error('jam_mulai')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="tgl_selesai">Tgl Selesai</label>
                                            <input type="date" name="tgl_selesai"
                                                class="form-control form-control-sm @error('tgl_selesai') is-invalid @enderror"
                                                id="tgl_selesai" placeholder="Tgl Selesai"
                                                value="{{ old('tgl_selesai', isset($data->tgl_selesai) ? $data->tgl_selesai : '') }}"
                                                required>
                                            @error('tgl_selesai')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="jam_selesai">&nbsp;</label>
                                            <input type="time" name="jam_selesai"
                                                class="form-control form-control-sm @error('jam_selesai') is-invalid @enderror"
                                                id="jam_selesai" placeholder="Jam"
                                                value="{{ old('jam_selesai', isset($data->jam_selesai) ? $data->jam_selesai : '') }}"
                                                required>
                                            @error('jam_selesai')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>                                    
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="keterangan">Keterangan</label>
                                            <textarea name="keterangan" class="form-control form-control-sm @error('keterangan') is-invalid @enderror"
                                                 placeholder="Keterangan" rows="2" required>{{ old('keterangan', isset($data->keterangan) ? $data->keterangan : '') }}</textarea>
                                            @error('keterangan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group">
                                    <label for="subject">Subject Email</label>
                                    <input type="subject" name="subject" class="form-control form-control-sm" placeholder="Subject email..." value="INVITATION - PSYCHOTEST SESSION PT. ARWANA CITRAMULIA" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="keterangan">Body Email</label>
                                            <textarea name="body" class="form-control form-control-sm @error('keterangan') is-invalid @enderror"
                                                id="body" placeholder="Keterangan" rows="2" required>
                                                <table class="MsoNormalTable" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100.0%;mso-cellspacing:0cm;mso-yfti-tbllook:1184;mso-padding-alt:
 0cm 0cm 0cm 0cm">
 <tbody><tr>
  <td valign="top" style="padding:0cm 0cm 0cm 0cm">
  <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-size:10.5pt;
  font-family:&quot;Arial&quot;,sans-serif">Dear <b>xxx,</b><o:p></o:p></span></p>
  <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-size:10.5pt;
  font-family:&quot;Arial&quot;,sans-serif">Thank you for your interested in joining <b>PT.
  Arwana Citramulia</b>, Tbk. We appreciate the time you've been taken for <b>Interview
  with HR </b>before.<o:p></o:p></span></p>
  <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-size:10.5pt;
  font-family:&quot;Arial&quot;,sans-serif">Now, we would like to invite you to join <b>Psychotest
  Session </b>that will be held on:<o:p></o:p></span></p>
  <table class="MsoNormalTable" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100.0%;mso-cellspacing:0cm;mso-yfti-tbllook:1184;mso-padding-alt:
   0cm 0cm 0cm 0cm">
   <tbody><tr style="mso-yfti-irow:0;mso-yfti-firstrow:yes;height:14.05pt">
    <td width="94" valign="top" style="width:70.65pt;border:solid #A3A3A3 1.0pt;
    padding:4.0pt 4.0pt 4.0pt 4.0pt;height:14.05pt;background-image:initial;
    background-position:initial;background-size: initial;background-repeat:
    initial;background-attachment:initial;background-origin: initial;
    background-clip: initial">
    <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-family:
    &quot;Arial&quot;,sans-serif;color:#222222">Date</span><span style="font-size:10.5pt;
    font-family:&quot;Arial&quot;,sans-serif"><o:p></o:p></span></p>
    </td>
    <td width="355" valign="top" style="width:266.45pt;border:solid #A3A3A3 1.0pt;
    border-left:none;padding:4.0pt 4.0pt 4.0pt 4.0pt;height:14.05pt;border-image: initial;
    background-image:initial;background-position:initial;background-size: initial;
    background-repeat:initial;background-attachment:initial;background-origin: initial;
    background-clip: initial">
    <p class="MsoNormal" style="margin-bottom:11.25pt"><font face="Arial, sans-serif">xxx</font></p>
    </td>
   </tr>
   <tr style="mso-yfti-irow:1;height:18.85pt">
    <td width="94" valign="top" style="width:70.65pt;border:solid #A3A3A3 1.0pt;
    border-top:none;padding:4.0pt 4.0pt 4.0pt 4.0pt;height:18.85pt;border-image: initial;
    background-image:initial;background-position:initial;background-size: initial;
    background-repeat:initial;background-attachment:initial;background-origin: initial;
    background-clip: initial">
    <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-family:
    &quot;Arial&quot;,sans-serif;color:#222222">Time</span><span style="font-size:10.5pt;
    font-family:&quot;Arial&quot;,sans-serif"><o:p></o:p></span></p>
    </td>
    <td width="355" valign="top" style="width:266.45pt;border-top:none;border-left:
    none;border-bottom:solid #A3A3A3 1.0pt;border-right:solid #A3A3A3 1.0pt;
    padding:4.0pt 4.0pt 4.0pt 4.0pt;height:18.85pt;background-image:initial;
    background-position:initial;background-size: initial;background-repeat:
    initial;background-attachment:initial;background-origin: initial;
    background-clip: initial">
    <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-family:
    &quot;Arial&quot;,sans-serif;color:#222222">This linked will be expired on xxx</span><span style="font-family:&quot;Arial&quot;,sans-serif">, xxx WIB</span><span style="font-size:10.5pt;font-family:&quot;Arial&quot;,sans-serif"><o:p></o:p></span></p>
    </td>
   </tr>
   <tr style="mso-yfti-irow:2;height:18.85pt">
    <td width="94" valign="top" style="width:70.65pt;border:solid #A3A3A3 1.0pt;
    border-top:none;padding:4.0pt 4.0pt 4.0pt 4.0pt;height:18.85pt;border-image: initial;
    background-image:initial;background-position:initial;background-size: initial;
    background-repeat:initial;background-attachment:initial;background-origin: initial;
    background-clip: initial">
    <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-family:
    &quot;Arial&quot;,sans-serif;color:#222222">ID</span><span style="font-size:10.5pt;
    font-family:&quot;Arial&quot;,sans-serif"><o:p></o:p></span></p>
    </td>
    <td width="355" valign="top" style="width:266.45pt;border-top:none;border-left:
    none;border-bottom:solid #A3A3A3 1.0pt;border-right:solid #A3A3A3 1.0pt;
    padding:4.0pt 4.0pt 4.0pt 4.0pt;height:18.85pt;background-image:initial;
    background-position:initial;background-size: initial;background-repeat:
    initial;background-attachment:initial;background-origin: initial;
    background-clip: initial">
    <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-family:
    &quot;Arial&quot;,sans-serif;color:#222222">Username</span><span style="font-family:
    &quot;Arial&quot;,sans-serif"> : xxx</span><span style="font-size:10.5pt;
    font-family:&quot;Arial&quot;,sans-serif"><o:p></o:p></span></p>
    <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-family:
    &quot;Arial&quot;,sans-serif;color:#222222">Password</span><span style="font-family:
    &quot;Arial&quot;,sans-serif">&nbsp; <span style="color:#222222">: </span>xxx</span><span style="font-size:10.5pt;font-family:&quot;Arial&quot;,sans-serif"><o:p></o:p></span></p>
    </td>
   </tr>
   <tr style="mso-yfti-irow:3;mso-yfti-lastrow:yes;height:14.05pt">
    <td width="94" valign="top" style="width:70.65pt;border:solid #A3A3A3 1.0pt;
    border-top:none;padding:4.0pt 4.0pt 4.0pt 4.0pt;height:14.05pt;border-image: initial;
    background-image:initial;background-position:initial;background-size: initial;
    background-repeat:initial;background-attachment:initial;background-origin: initial;
    background-clip: initial">
    <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-family:
    &quot;Arial&quot;,sans-serif;color:#222222">Recruiter</span><span style="font-size:
    10.5pt;font-family:&quot;Arial&quot;,sans-serif"><o:p></o:p></span></p>
    </td>
    <td width="355" valign="top" style="width:266.45pt;border-top:none;border-left:
    none;border-bottom:solid #A3A3A3 1.0pt;border-right:solid #A3A3A3 1.0pt;
    padding:4.0pt 4.0pt 4.0pt 4.0pt;height:14.05pt;background-image:initial;
    background-position:initial;background-size: initial;background-repeat:
    initial;background-attachment:initial;background-origin: initial;
    background-clip: initial">
    <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-family:
    &quot;Arial&quot;,sans-serif;color:#222222">&nbsp; </span><span style="font-family:
    &quot;Arial&quot;,sans-serif">xxx</span><span style="font-size:10.5pt;font-family:
    &quot;Arial&quot;,sans-serif"><o:p></o:p></span></p>
    </td>
   </tr>
  </tbody></table>
  <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-size:10.5pt;
  font-family:&quot;Arial&quot;,sans-serif">&nbsp;<o:p></o:p></span></p>
  <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-size:10.5pt;
  font-family:&quot;Arial&quot;,sans-serif">&nbsp;<b>Note: </b>Please open the Link
  according the time above, because its only be accessed once.<o:p></o:p></span></p>
  <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-size:10.5pt;
  font-family:&quot;Arial&quot;,sans-serif">Please send back to me the <b>CV Update,
  Ijazah</b> <b>and Transcript Nilai </b>before<b> xxx, xxx</b>&nbsp;at xxx WIB.<o:p></o:p></span></p>
  <p class="MsoNormal" style="margin-bottom:11.25pt"><span style="font-size:10.5pt;
  font-family:&quot;Arial&quot;,sans-serif">Thank you for your attention and if you have
  any question regarding the position or if there any problem with the link,
  please feel free to contact me on xxx.<o:p></o:p></span></p>
  <table class="MsoNormalTable" border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100.0%;mso-cellspacing:0cm;mso-yfti-tbllook:1184;mso-padding-alt:
   0cm 0cm 0cm 0cm">
   <tbody><tr>
    <td valign="top" style="padding:0cm 0cm 0cm 0cm"><br>
    </td>
   </tr>
  </tbody></table>
  </td>
 </tr>
</tbody></table>
                                            
</textarea>
                                            @error('keterangan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-primary btn-sm mr-2" onclick="showPreview()" type="button"> <i class="fas fa-eye"></i> Preview</button>

                            </div>

                            <div class="col-md-4">
                                <div class="table-responsive" id="data-test">
                                    {!! $tabletest !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-right clearfix">

                        {!! $button_aksi !!}
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade modal-form" id="modal-form" data-backdrop="static">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Daftar Peserta Test</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <input type="text" name="txtcari" class="form-control" id="txtcari"
                                        placeholder="Search..." onkeypress="get_peserta('{{ $method }}')">
                                    <div class="input-group-append" style="cursor: pointer;"
                                        onclick="get_peserta('{{ $method }}')">
                                        <span class="input-group-text"><i
                                                class="fas fa-search text-danger"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="isi-modal"
                        style="display:block;max-height:400px;overflow-y:auto;-ms-overflow-style:-ms-autohiding-scrollbar;">
                        <table class="table table-hover table-bordered table-sm" style="width:99%;">
                            <tr>
                                <th class="text-center" width="50px">#</th>
                                <th>Nama</th>
                                <th class="text-center" width="200px">No. Ktp</th>
                                <th class="text-center" width="150px">ID Karyawan</th>
                                <th width="250px">Email</th>
                                <th class="text-center" width="80px">Plant</th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade modal-form" id="modal_aside_left" tabindex="-1" role="dialog"  aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-body">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="bg-light p-10" style="padding: 50px;width: 100%;">
                        <tr>
                            <td>&nbsp;</td>
                            <td style="display: block;padding: 10px;width: 100%;max-width: 100%;">
                                <div style="box-sizing: border-box;display: block;padding: 10px;max-width: 100%;">
                                    <table class="bg-white" style="width: 75%;border-radius: 5px;margin : 0 auto;">
                                        <tr>
                                            <td style="padding: 25px;"><img src="https://recruitment.arwanacitra.com/foto/logo-pt-arna2.png" width="153" height="40" alt="image"></td>
                                        </tr>   
                                        <tr>
                                            <td style="padding-left: 25px;">
                                                <span style="font-size: 30px;">Psikotest Invitation</span>
                                                <br>
                                                <span>PT. Arwana Citramulia Tbk</span>
                                                <br>
                                                <span><i class="fa fa-calendar-alt"></i>&nbsp; <span id="isi_start"></span> &nbsp; <b>s.d</b> &nbsp; <span id="isi_end"></span></span>                                             
                                            </td>
                                        </tr>   
                                        <tr>
                                            <td><hr style="border:3px solid #f6f6f6;"></td>
                                        </tr>                                                                         
                                        <tr>
                                            <td style="padding-left: 25px;padding-bottom: 25px;">
                                            <!-- <p>Hi &nbsp;<b id="isi_name"></b> ,</p> -->
                                               <div id="isi_body"></div>
                                                <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-danger">
                                                    <tbody>
                                                        <tr>
                                                            <td align="left">
                                                                <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td> <a href="https://api-portal.arwanacitra.com/recruitmenttest" class="btn btn-sm text-white" target="_blank">Kunjungi Halaman</a> </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>                                                        
                                                    </tbody>
                                                </table>
                                                <br>
                                                <br>
                                                <br>
                                                <span>Regards,</span>
                                                <br>
                                                <span><b>PT Arwana Citramulia Tbk</b></span>
                                                <br>
                                                <br>
                                                <br>
                                                <p><b>HR Department</b></p>
                                                <!-- <br>
                                                <br>
                                                <span style="font-size: 10px;line-height: normal;">Sentra Niaga Puri Indah Blok T2/24</span>
                                                <br>
                                                <span style="font-size: 12px;line-height: 0;">Jakarta 11610</span>
                                                <br>
                                                <span style="font-size: 12px;line-height: 0;">Indonesia</span>
                                                <br>
                                                <span style="font-size: 12px;line-height: 0;">Phone : +6221 58302363 | Fax : +6221 58302361</span>
                                                <br>
                                                <span style="font-size: 12px;line-height: 0;">Website : www.arwanacitra.com</span> -->
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link href="{{ asset('admin/vendors/summernote/dist/summernote.min.css') }}" rel="stylesheet">
@endpush


@push('js')
<script src="{{ asset('admin/vendors/summernote/dist/summernote.min.js') }}"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function show_peserta(method) {
        if (method != '') {
            toastr.error('Peserta tidak bisa diganti!');
        } else {
            $('#modal-form').modal('show');
            $('#txtcari').val('');
            $("#isi-modal").html('');
        }
    }

    function showPreview() {
        $('#isi_body').html('');
        $('#modal_aside_left').modal('show');
        $('#isi_body').append($('#body').val());
        $('#isi_name').text($('#name').val());
        $('#isi_start').text($('#tgl_mulai').val() + ' / ' + $('#jam_mulai').val());
        $('#isi_end').text($('#tgl_selesai').val() + ' / ' + $('#jam_selesai').val());
    }

    $("#body").summernote();

    $("#txtcari").keyup(function(e) {
        if (e.keyCode == 13) {
            get_peserta('{{ $method }}');
        }
    });

    function setUser(name, ktp, id_karyawan, email) {
        $('#name').val(name);
        $('#no_ktp').val(ktp);
        $('#email').val(email);
        $('#modal-form').modal('hide');
    }

    function get_peserta(method) {

        if (method != '') {
            toastr.error('Peserta tidak bisa diganti!');
        } else {
            $("#isi-modal").html('Get data . . .');
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {
                    txtcari: $('#txtcari').val()
                },
                url: "{{ url('admin/datatest/getpesertatest') }}",
                success: function(response) {
                    $("#isi-modal").html(response.pesertalist);
                },
                error: function(response) {
                    var errors = response.responseJSON;
                    console.log(errors.message);
                    toastr.error(errors.message);
                }
            });
        }


    }

    function ReloadTest(id, val) {
        $("#data-test").html('');
        $.ajax({
            type: "POST",
            dataType: "json",
            data: {
                kode: val
            },
            url: "{{ route('loadtabletest') }}",
            success: function(response) {
                // console.log(response);
                $("#data-test").html(response.tablelist);
            },
            error: function(response) {
                var errors = response.responseJSON;
                console.log(errors.message);
                toastr.error(errors.message);
            }
        });
    }

    $(document).ready(function() {
        if ('{{ $oldgroup }}' != '') {
            ReloadTest('id', '{{ $oldgroup }}');
        }
    });
</script>
@endpush