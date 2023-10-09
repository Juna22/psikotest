<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Input;

function aksi_kpi($par_show, $par_edit, $par_nilai, $par_data, $par_app1, $par_app2)
{
    $menu = '';
    $menu .= "<td align='center'>";
    $menu .= "	<div class='btn-group'>";
    $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
    $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
    $menu .= "				<span class='caret'></span>";
    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
    $menu .= '			</button>';
    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
    $menu .= '			<li>';
    $menu .= "				<div class='row'>";
    $menu .= "					<div class='btn-group-vertical'>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_nilai'>Nilai</button>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_app1'>App L1</button>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_app2'>App L2</button>";
    $menu .= "						<button class='btn btn-default hapus' type='button' data-id='$par_data'>Delete</button>";
    $menu .= '					</div>';
    $menu .= '				</div>';
    $menu .= '			</li>';
    $menu .= '		</ul>';
    $menu .= '	</div>';
    $menu .= ' </td>';
    echo $menu;
}

function aksi_all($par_show, $par_edit, $par_data)
{
    $menu = '';
    $menu .= "<td align='center'>";
    $menu .= "	<div class='btn-group'>";
    $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
    $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
    $menu .= "				<span class='caret'></span>";
    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
    $menu .= '			</button>';
    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
    $menu .= '			<li>';
    $menu .= "				<div class='row'>";
    $menu .= "					<div class='btn-group-vertical'>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
    $menu .= "						<button class='btn btn-default appl1' type='button' data-id='$par_data'>App L1</button>";
    $menu .= "						<button class='btn btn-default appl2' type='button' data-id='$par_data'>App L2</button>";
    $menu .= "						<button class='btn btn-default hapus' type='button' data-id='$par_data'>Delete</button>";
    $menu .= '					</div>';
    $menu .= '				</div>';
    $menu .= '			</li>';
    $menu .= '		</ul>';
    $menu .= '	</div>';
    $menu .= ' </td>';
    echo $menu;
}

function aksi_not_approve_one_page($par_show, $par_edit, $par_data)
{
    $menu = '';
    $menu .= "<td align='center'>";
    $menu .= "	<div class='btn-group'>";
    $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
    $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
    $menu .= "				<span class='caret'></span>";
    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
    $menu .= '			</button>';
    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
    $menu .= '			<li>';
    $menu .= "				<div class='row'>";
    $menu .= "					<div class='btn-group-vertical'>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";
    // $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
    $menu .= "						<button class='btn btn-default edit' type='button' data-toggle=modal data-target=.formAddDepartment data-id='$par_data'>Edit</button>";
    $menu .= "						<button class='btn btn-default delete' type='button' data-id='$par_data'>Delete</button>";
    $menu .= '					</div>';
    $menu .= '				</div>';
    $menu .= '			</li>';
    $menu .= '		</ul>';
    $menu .= '	</div>';
    $menu .= ' </td>';
    echo $menu;
}

function kpi_action($par_show, $par_edit, $par_nilai, $par_app1, $par_app2, $id, $check_by, $app1, $id_menu)
{
    // echo Auth::user()->accsess_id;
    if ($check_by == 'Y') {
        $menu1 = DB::table('tbl_groupaccsess_detail')
            ->where('group_id', Auth::user()->accsess_id)
            ->where('id_menu', $id_menu)
            ->orderBy('id', 'asc')
            ->first();

        $check_by = trim($check_by);
        $menu = '';
        $menu .= "<td align='center'>";
        $menu .= "	<div class='btn-group'>";
        $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
        $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
        $menu .= "				<span class='caret'></span>";
        $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
        $menu .= '			</button>';
        $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
        $menu .= '			<li>';
        $menu .= "				<div class='row'>";
        $menu .= "					<div class='btn-group-vertical'>";
        $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>$check_by</button>";
        if ($menu1->check_edit == 't' and $check_by == 'Y') {
            $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
            $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_nilai'>Nilai</button>";
            $menu .= "						<button class='btn btn-default check' type='button' data-id='$id'>Check</button>";
        }
        if ($check_by == 'Y') {
            $menu .= "						<button class='btn btn-default check' type='button' data-id='$id'>Check</button>";
        }
        if ($menu1->approve1 == 't' && $check_by == 'Y') {
            $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_app1'>App L1</button>";
        }
        if ($menu1->approve2 == 't' && $app1 != 'Y') {
            $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_app2'>App L2</button>";
        }
        if ($menu1->check_delete == 't' && $app1 != 'Y') {
            $menu .= "						<button class='btn btn-default hapus' type='button' data-id='$id'>Delete</button>";
        }
        $menu .= '					</div>';
        $menu .= '				</div>';
        $menu .= '			</li>';
        $menu .= '		</ul>';
        $menu .= '	</div>';
        $menu .= ' </td>';
        echo $menu;
    } else {
        echo 'Salah';
    }
}

function target_action($par_show, $par_edit, $id, $id_menu)
{
    // echo Auth::user()->accsess_id;
    $menu1 = DB::table('tbl_groupaccsess_detail')
        ->where('group_id', Auth::user()->accsess_id)
        ->where('id_menu', $id_menu)
        ->orderBy('id', 'asc')
        ->first();

    $menu = '';
    $menu .= "<td align='center'>";
    $menu .= "	<div class='btn-group'>";
    $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
    $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
    $menu .= "				<span class='caret'></span>";
    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
    $menu .= '			</button>';
    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
    $menu .= '			<li>';
    $menu .= "				<div class='row'>";
    $menu .= "					<div class='btn-group-vertical'>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";
    if ($menu1->check_edit == 't') {
        $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
    }

    if ($menu1->check_delete == 't') {
        $menu .= "						<button class='btn btn-default hapus' type='button' data-id='$id'>Delete</button>";
    }
    $menu .= '					</div>';
    $menu .= '				</div>';
    $menu .= '			</li>';
    $menu .= '		</ul>';
    $menu .= '	</div>';
    $menu .= ' </td>';
    echo $menu;
}

function realisasi_action($par_show, $par_edit, $id, $id_menu)
{
    // echo Auth::user()->accsess_id;
    $menu1 = DB::table('tbl_groupaccsess_detail')
        ->where('group_id', Auth::user()->accsess_id)
        ->where('id_menu', $id_menu)
        ->orderBy('id', 'asc')
        ->first();

    $menu = '';
    $menu .= "<td align='center'>";
    $menu .= "	<div class='btn-group'>";
    $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
    $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
    $menu .= "				<span class='caret'></span>";
    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
    $menu .= '			</button>';
    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
    $menu .= '			<li>';
    $menu .= "				<div class='row'>";
    $menu .= "					<div class='btn-group-vertical'>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";
    if ($menu1->check_edit == 't') {
        $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
    }

    if ($menu1->check_delete == 't') {
        $menu .= "						<button class='btn btn-default hapus' type='button' data-id='$id'>Delete</button>";
    }
    $menu .= '					</div>';
    $menu .= '				</div>';
    $menu .= '			</li>';
    $menu .= '		</ul>';
    $menu .= '	</div>';
    $menu .= ' </td>';
    echo $menu;
}

function penentuan_action($par_show, $par_edit, $id, $id_menu)
{
    // echo Auth::user()->accsess_id;
    $menu1 = DB::table('tbl_groupaccsess_detail')
        ->where('group_id', Auth::user()->accsess_id)
        ->where('id_menu', $id_menu)
        ->orderBy('id', 'asc')
        ->first();

    $menu = '';
    $menu .= "<td align='center'>";
    $menu .= "	<div class='btn-group'>";
    $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
    $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
    $menu .= "				<span class='caret'></span>";
    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
    $menu .= '			</button>';
    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
    $menu .= '			<li>';
    $menu .= "				<div class='row'>";
    $menu .= "					<div class='btn-group-vertical'>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";
    if ($menu1->check_edit == 't') {
        $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
    }

    if ($menu1->check_delete == 't') {
        $menu .= "						<button class='btn btn-default hapus' type='button' data-id='$id'>Delete</button>";
    }
    $menu .= '					</div>';
    $menu .= '				</div>';
    $menu .= '			</li>';
    $menu .= '		</ul>';
    $menu .= '	</div>';
    $menu .= ' </td>';
    echo $menu;
}

function claim_action($par_show, $par_edit, $id, $id_menu)
{
    // echo Auth::user()->accsess_id;
    $menu1 = DB::table('tbl_groupaccsess_detail')
        ->where('group_id', Auth::user()->accsess_id)
        ->where('id_menu', $id_menu)
        ->orderBy('id', 'asc')
        ->first();

    $menu = '';
    $menu .= "<td align='center'>";
    $menu .= "	<div class='btn-group'>";
    $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
    $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
    $menu .= "				<span class='caret'></span>";
    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
    $menu .= '			</button>';
    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
    $menu .= '			<li>';
    $menu .= "				<div class='row'>";
    $menu .= "					<div class='btn-group-vertical'>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";
    if ($menu1->check_edit == 't') {
        $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
    }

    if ($menu1->check_delete == 't') {
        $menu .= "						<button class='btn btn-default hapus' type='button' data-id='$id'>Delete</button>";
    }
    $menu .= '					</div>';
    $menu .= '				</div>';
    $menu .= '			</li>';
    $menu .= '		</ul>';
    $menu .= '	</div>';
    $menu .= ' </td>';
    echo $menu;
}

function all_action($par_show, $par_edit, $par_data)
{
    $menu = '';
    $menu .= "<td align='center'>";
    $menu .= "	<div class='btn-group'>";
    $menu .= "		<button type='button' class='btn btn-primary btn-xs'><i class='fa fa-gear'></i></button>";
    $menu .= "		<button type='button' class='btn btn-primary dropdown-toggle btn-xs' data-toggle='dropdown' aria-expanded='false'>";
    $menu .= "				<span class='caret'></span>";
    $menu .= "			<span class='sr-only'>Toggle Dropdown</span>";
    $menu .= '			</button>';
    $menu .= "			<ul class='dropdown-menu' role='menu' style='min-width:60px'>";
    $menu .= '			<li>';
    $menu .= "				<div class='row'>";
    $menu .= "					<div class='btn-group-vertical'>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";
    $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
    $menu .= "						<button class='btn btn-default appl1' type='button' data-id='$par_data'>App L1</button>";
    $menu .= "						<button class='btn btn-default appl2' type='button' data-id='$par_data'>App L2</button>";
    $menu .= "						<button class='btn btn-default hapus' type='button' data-id='$par_data'>Delete</button>";
    $menu .= '					</div>';
    $menu .= '				</div>';
    $menu .= '			</li>';
    $menu .= '		</ul>';
    $menu .= '	</div>';
    $menu .= ' </td>';
    echo $menu;
}
?>
