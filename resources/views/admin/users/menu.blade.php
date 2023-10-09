<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

function menu_users($arraccess)
{
    $menu1 = DB::table('menus')
        ->where('parent_id', '0')
        ->where('status', 'Y')
        ->orderBy('ordering', 'asc')
        ->get();
    $menu = '';
    $no = 0;
    foreach ($menu1 as $mn) {
        $checked_view = !empty($arraccess[$mn->id]['view']) ? $arraccess[$mn->id]['view'] : '';
        $checked_add = !empty($arraccess[$mn->id]['add']) ? $arraccess[$mn->id]['add'] : '';
        $checked_edit = !empty($arraccess[$mn->id]['edit']) ? $arraccess[$mn->id]['edit'] : '';
        $checked_delete = !empty($arraccess[$mn->id]['delete']) ? $arraccess[$mn->id]['delete'] : '';

        $menu .=
            "<tr>
                        <td style='padding-left:5px;'>
                            $mn->menu
                            <input type='hidden' name='menu[$no]' id='menu' value='" .
            encrypt($mn->id) .
            "' readonly>
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='view[$no]' id='view_" .
            $no .
            "' $checked_view>
                                <label for='view_" .
            $no .
            "' class='custom-control-label'></label>
                            </div>    
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='add[$no]' id='add_" .
            $no .
            "' $checked_add>
                                <label for='add_" .
            $no .
            "' class='custom-control-label'></label>
                            </div>    
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='edit[$no]' id='edit_" .
            $no .
            "' $checked_edit>
                                <label for='edit_" .
            $no .
            "' class='custom-control-label'></label>
                            </div>    
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='del[$no]' id='del_" .
            $no .
            "' $checked_delete>
                                <label for='del_" .
            $no .
            "' class='custom-control-label'></label>
                            </div>    
                        </td>
                    </tr>";
        $no++;

        $menu2 = DB::table('menus')
            ->where('parent_id', $mn->id)
            ->where('status', 'Y')
            ->orderBy('ordering', 'asc')
            ->get();

        foreach ($menu2 as $mn2) {
            $checked_view = !empty($arraccess[$mn2->id]['view']) ? $arraccess[$mn2->id]['view'] : '';
            $checked_add = !empty($arraccess[$mn2->id]['add']) ? $arraccess[$mn2->id]['add'] : '';
            $checked_edit = !empty($arraccess[$mn2->id]['edit']) ? $arraccess[$mn2->id]['edit'] : '';
            $checked_delete = !empty($arraccess[$mn2->id]['delete']) ? $arraccess[$mn2->id]['delete'] : '';

            $menu .=
                "<tr>
                    <td style='padding-left:25px;'>
                            $mn2->menu
                            <input type='hidden' name='menu[$no]' id='menu' value='" .
                encrypt($mn2->id) .
                "' readonly>
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='view[$no]' id='view_" .
                $no .
                "' $checked_view>
                                <label for='view_" .
                $no .
                "' class='custom-control-label'></label>
                            </div>    
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='add[$no]' id='add_" .
                $no .
                "' $checked_add>
                                <label for='add_" .
                $no .
                "' class='custom-control-label'></label>
                            </div>    
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='edit[$no]' id='edit_" .
                $no .
                "' $checked_edit>
                                <label for='edit_" .
                $no .
                "' class='custom-control-label'></label>
                            </div>    
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='del[$no]' id='del_" .
                $no .
                "' $checked_delete>
                                <label for='del_" .
                $no .
                "' class='custom-control-label'></label>
                            </div>    
                        </td>
                    </tr>";
            $no++;

            $menu3 = DB::table('menus')
                ->where('parent_id', $mn2->id)
                ->where('status', 'Y')
                ->orderBy('ordering', 'asc')
                ->get();

            foreach ($menu3 as $mn3) {
                $checked_view = !empty($arraccess[$mn3->id]['view']) ? $arraccess[$mn3->id]['view'] : '';
                $checked_add = !empty($arraccess[$mn3->id]['add']) ? $arraccess[$mn3->id]['add'] : '';
                $checked_edit = !empty($arraccess[$mn3->id]['edit']) ? $arraccess[$mn3->id]['edit'] : '';
                $checked_delete = !empty($arraccess[$mn3->id]['delete']) ? $arraccess[$mn3->id]['delete'] : '';

                $menu .=
                    "<tr>
                        <td style='padding-left:50px;'>
                            $mn3->menu
                            <input type='hidden' name='menu[$no]' id='menu' value='" .
                    encrypt($mn3->id) .
                    "' readonly>
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='view[$no]' id='view_" .
                    $no .
                    "' $checked_view>
                                <label for='view_" .
                    $no .
                    "' class='custom-control-label'></label>
                            </div>    
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='add[$no]' id='add_" .
                    $no .
                    "' $checked_add>
                                <label for='add_" .
                    $no .
                    "' class='custom-control-label'></label>
                            </div>    
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='edit[$no]' id='edit_" .
                    $no .
                    "' $checked_edit>
                                <label for='edit_" .
                    $no .
                    "' class='custom-control-label'></label>
                            </div>    
                        </td>
                        <td align='center' style='padding-left:10px;'>
                            <div class='custom-control custom-checkbox'>
                                <input class='custom-control-input custom-control-input-danger custom-control-input-outline' type='checkbox' value='t' name='del[$no]' id='del_" .
                    $no .
                    "' $checked_delete>
                                <label for='del_" .
                    $no .
                    "' class='custom-control-label'></label>
                            </div>    
                        </td>
                    </tr>";
                $no++;
            }
        }
    }
    echo $menu;
}
?>
