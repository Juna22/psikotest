<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\Menu;
use App\Models\User;
use App\Models\Ts_grouptest_header;
use App\Models\Ts_grouptest_detail;
use App\Models\Ts_leveljab;
use App\Models\Ts_test_header;
use App\Models\Ts_test_detail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class TsUserManualController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());

        $out = '<table id="dt-table" class="table table-striped table-bordered table-sm" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th class="text-center" width="70px">Action</th>
                        </tr>
                    </thead>';

        $arr_0 = $this->get_menu(0);
        if (!empty($arr_0)) {
            foreach ($arr_0 as $r0) {


                if ($r0->link_menu == '#') {
                    $out .= '<tr>';
                    $out .= '<td style="padding-left:5px"><i class="fas ' . $r0->icon_menu . '"></i> ' . $r0->menu . '</td>';
                    $out .= '<td align="center"></td>';
                    $out .= '</tr>';
                    $arr_1 = $this->get_menu($r0->id);
                    if (!empty($arr_1)) {
                        foreach ($arr_1 as $r1) {

                            $par_edit = URL::to('/admin/usermanual') . '/' . encrypt($r1->id) . '/edit';

                            $out .= '<tr>';
                            $out .= '<td style="padding-left:25px"><i class="fas fa-dot-circle"></i> ' . $r1->menu . '</td>';

                            if ($access_user->edit == 't') {
                                $out .= '<td align="center">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-cog"></i><span class="caret"></span>
                                                <span class="sr-only">Toggle Dropdown</span>
                                            </button>
                                            <ul class="dropdown-menu" role="menu" style="min-width: 60px">
                                                <li>
                                                    <div class="row">
                                                        <div class="btn-group-vertical">';
                                $out .= "<button class='btn btn-default' type='button'  onClick=window.location='$par_edit'>Edit</button>";
                                $out .= '<button class="btn btn-default"type="button" onClick="show(\'' . encrypt($r1->id) . '\')">Show</button>';
                                $out .= '</div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>';
                            } else {
                                $out .= '<td align="center">
                                 <button class="btn btn-danger btn-xs" type="button" onClick="show(\'' . encrypt($r1->id) . '\')">
                                    <i class="fas fa-search"></i> 
                                 </button>
                                </td>';
                            }


                            $out .= '</tr>';
                        }
                    }
                } else {

                    $par_edit = URL::to('/admin/usermanual') . '/' . encrypt($r0->id) . '/edit';

                    $out .= '<tr>';
                    $out .= '<td style="padding-left:5px"><i class="fas ' . $r0->icon_menu . '"></i> ' . $r0->menu . '</td>';


                    if ($access_user->edit == 't') {
                        $out .= '<td align="center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-danger dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-cog"></i><span class="caret"></span>
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu" style="min-width: 60px">
                                            <li>
                                                <div class="row">
                                                    <div class="btn-group-vertical">';
                        $out .= "<button class='btn btn-default' type='button'  onClick=window.location='$par_edit'>Edit</button>";
                        $out .= '<button class="btn btn-default"type="button" onClick="show(\'' . encrypt($r0->id) . '\')">Show</button>';

                        $out .= '                   </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </td>';
                    } else {
                        $out .= '<td align="center">
                                 <button class="btn btn-danger btn-xs" type="button" onClick="show(\'' . encrypt($r0->id) . '\')">
                                    <i class="fas fa-search"></i> 
                                 </button>
                                </td>';
                    }


                    $out .= '</tr>';
                }


            }
        }

        $out .= '</table>';


        $data['tabledata'] = $out;

        $data['head_title'] = 'User Manual';
        return view('admin.usermanual.index', $data);
    }

    public function edit($id)
    {
        $id = decrypt($id);

        $data['data'] = Menu::find($id);
        $data['head_title'] = $data['data']->menu . ' :: Edit User Manual';
        $data['action'] = url('admin/usermanual/' . encrypt($id));
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';

        return view('admin.usermanual.form', $data);
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $datas = Menu::find($id);

        try {
            $datas->update([
                'instruction' => $request->instruction
            ]);

            return redirect(url('admin/usermanual'))->with('success', 'Data Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Data Updated Failed : ' . $e->getMessage());
        }
    }

    public function show($id)
    {

        $id = decrypt($id);

        $data = Menu::find($id);

        return response()->json([
            'modalisi' => $data->instruction,
        ]);
    }

    public function get_menu($parent)
    {
        return Menu::join('user_accesses', 'user_accesses.menuid', '=', 'menus.id')
            ->where('parent_id', $parent)->orderBy('ordering', 'asc')->get(['menus.*']);

    }
}