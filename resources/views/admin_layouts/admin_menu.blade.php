<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
//use Response;

function menu()
{
    $menu1 = DB::table('menus')
        ->where('user_accesses.view', 't')
        ->where('user_accesses.username', Auth::user()->username)
        ->where('menus.parent_id', 0)
        ->where('menus.status', 'Y')
        ->join('user_accesses', 'user_accesses.menuid', '=', 'menus.id')
        ->select('menus.id', 'menus.menu', 'menus.link_menu', 'menus.icon_menu')
        ->groupBy('menus.menu', 'menus.id', 'menus.link_menu', 'menus.icon_menu')
        ->orderBy('menus.ordering', 'asc')
        ->get();
    $menu = '';
    foreach ($menu1 as $mn) {
        if ($mn->link_menu == '#') {
            $menu .= "<li class='nav-item'>
                        <a href='#' class='nav-link'><i class='nav-icon $mn->icon_menu'></i>
                            <p>$mn->menu <i class='right fas fa-angle-left'></i></p>
                        </a>";
            $menu .= "<ul class='nav nav-treeview'>";

            $menu2 = DB::table('menus')
                ->where('user_accesses.view', 't')
                ->where('user_accesses.username', Auth::user()->username)
                ->where('menus.parent_id', $mn->id)
                ->where('menus.status', 'Y')
                ->join('user_accesses', 'user_accesses.menuid', '=', 'menus.id')
                ->select('menus.id', 'menus.menu', 'menus.link_menu', 'menus.icon_menu')
                ->groupBy('menus.menu', 'menus.id', 'menus.link_menu', 'menus.icon_menu')
                ->orderBy('menus.ordering', 'asc')
                ->get();

            foreach ($menu2 as $mn2) {
                if ($mn2->link_menu == '#') {
                    $menu .= "<li class='nav-item'>
                            <a href='#' class='nav-link'>
                                <i class='far fa-circle nav-icon'></i>
                                <p>
                                    $mn2->menu
                                    <i class='right fas fa-angle-left'></i>
                                </p>
                            </a>";

                    $menu .= "<ul class='nav nav-treeview'>";

                    $menu3 = DB::table('menus')
                        ->where('user_accesses.view', 't')
                        ->where('user_accesses.username', Auth::user()->username)
                        ->where('menus.parent_id', $mn2->id)
                        ->where('menus.status', 'Y')
                        ->join('user_accesses', 'user_accesses.menuid', '=', 'menus.id')
                        ->select('menus.id', 'menus.menu', 'menus.link_menu')
                        ->groupBy('menus.menu', 'menus.id', 'menus.link_menu')
                        ->orderBy('menus.ordering', 'asc')
                        ->get();
                    foreach ($menu3 as $mn3) {
                        if (!isset($mn3->menu)) {
                            $menu .= '<li class="nav-item">
                                    <a href="#" class="nav-link">
                                    <i class="far fa-dot-circle nav-icon"></i>
                                    <p>Tidak ada akses</p>
                                    </a>
                                </li>';
                        } else {
                            $linkmenu3 = url($mn3->link_menu);
                            $menu .= "<li class='nav-item'>
                                    <a href='$linkmenu3' class='nav-link'>
                                    <i class='far fa-dot-circle nav-icon'></i>
                                    <p>$mn3->menu</p>
                                    </a>
                                </li>";
                        }
                    }
                    $menu .= '</ul>';
                    $menu .= '</li>';
                } else {
                    $linkmenu2 = url($mn2->link_menu);
                    $menu .= "<li class='nav-item'>
                                    <a href='$linkmenu2' class='nav-link'>
                                    <i class='far fa-circle nav-icon'></i>
                                    <p>$mn2->menu</p>
                                    </a>
                                </li>";
                }
            }
            $menu .= '</ul>';
            $menu .= '</li>';
        } else {
            $linkmenu = url($mn->link_menu);

            $menu .= "<li class='nav-item'>
                                    <a href='$linkmenu' class='nav-link'>
                                    <i class='nav-icon $mn->icon_menu'></i>
                                    <p>$mn->menu</p>
                                    </a>
                                </li>";
        }
    }
    echo $menu;
}
?>
