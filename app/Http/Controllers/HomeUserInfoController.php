<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\Ts_infoforuser;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class HomeUserInfoController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
        $data['datas']      = Ts_infoforuser::first();
        $data['head_title'] = 'Home User Information';
        return view('admin.homeuserinfo.index', $data, compact('access_user'));
    }

    public function edit($id)
    {
        $id = decrypt($id);

        $data['data'] = Ts_infoforuser::find($id);

        $data['head_title']  = 'Home User Information - Form Edit';
        $data['method']      = '<input type="hidden" name="_method" value="put">';
        $data['action']      = url('admin/homeuserinfo/' . encrypt($id));
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';
        return view('admin.homeuserinfo.form', $data);
    }


    public function update(Request $request, $id)
    {
        $id    = decrypt($id);
        $datas = Ts_infoforuser::find($id);

        $request->validate(
            [
                'informations' => 'required'
            ]
        );

        try {
            $datas->update([
                'informations' => $request->informations
            ]);

            return redirect(url('admin/homeuserinfo'))->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
        }
    }
}
