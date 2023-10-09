<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\User;
use Illuminate\Support\Facades\URL;
use Yajra\DataTables\Facades\DataTables;

class TsGetPesertaTestController extends Controller
{
    public function index()
    {

        if (request()->ajax()) {
            $datas = User::orderBy('name')->where('is_admin', false)->where('status', 'Y')->whereIn('plant', UserHelper::checkPlantAccess())->get();

            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/peserta') . '/' . $id . '/edit';
                    $par_show = URL::to('/admin/peserta') . '/' . $id;

                    $menu = '';
                    $menu .= "<td align='center'>";
                    $menu .= "	<div class='btn-group'>";
                    $menu .= "		<button type='button' class='btn btn-danger dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
                    $menu .= "				<i class='fas fa-cog'></i><span class='caret'></span>";
                    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
                    $menu .= '			</button>';
                    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
                    $menu .= '			<li>';
                    $menu .= "				<div class='row'>";
                    $menu .= "					<div class='btn-group-vertical'>";
                    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";

                    $menu .= '					</div>';
                    $menu .= '				</div>';
                    $menu .= '			</li>';
                    $menu .= '		</ul>';
                    $menu .= '	</div>';
                    $menu .= ' </td>';
                    return $menu;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }
}