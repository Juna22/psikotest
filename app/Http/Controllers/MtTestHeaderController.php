<?php

namespace App\Http\Controllers;

use App\Helpers\UserHelper;
use App\Models\MtCategories;
use App\Models\MtTestDetail;
use App\Models\MtTestHeader;
use App\Models\User;
use App\Models\ExternalUser;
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
use PhpOffice\PhpSpreadsheet\Reader\Xml\Style\Alignment;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use PDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MtTestHeaderController extends Controller
{
    public function index()
    {
        $access_user = UserHelper::checkMenuAccess(Route::current()->uri());       

        // dd($postsWithUsers);
        if (request()->ajax()) {

            $date_from = isset($_REQUEST['date_from']) ? $_REQUEST['date_from'] . ' 00:00:00' : date('Y-m-01 00:00:00');
            $date_to = isset($_REQUEST['date_to']) ? $_REQUEST['date_to'] . ' 23:23:59' : date('Y-m-d 23:23:59');

            $users = DB::connection('external_pgsql')->table('users')->get();
            $mt_test_header = DB::table('mt_test_headers')->join('mt_categories', DB::raw('CAST(mt_test_headers.group_kode AS INTEGER)'), '=', 'mt_categories.id')->where('mt_test_headers.tgl_mulai', '>=', $date_from)
            ->where('mt_test_headers.tgl_mulai', '<=', $date_to)
            ->whereNull('kode_batch')->get();
            // $category = MtCategories::all();
            
            $datas = $mt_test_header->map(function ($post) use ($users) {
                $user = $users->firstWhere('employee_code', $post->no_ktp);
                $post->user_name = $user ? $user->name : 'Unknown';
                return $post;
            });

            // $datas = DB::table('mt_test_headers')->join(DB::connection('external_pgsql')->raw('users'), 'mt_test_headers.no_ktp', '=', 'users.employee_code')->select('mt_test_headers.*', 'users.name as name')
            //     ->where('mt_test_headers.tgl_mulai', '>=', $date_from)
            //     ->where('mt_test_headers.tgl_mulai', '<=', $date_to)
            //     ->whereNull('kode_batch')
            //     // ->whereIn('users.plant', UserHelper::checkPlantAccess())
            //     ->orderBy('mt_test_headers.tgl_mulai', 'desc')
            //     // ->orderBy('users.plant', 'asc')
            //     ->get();

                // dd($datas);

            return DataTables::of($datas)
                ->addIndexColumn()
                ->addColumn('name', function ($row) {
                    return $row->user_name;
                })
                ->addColumn('category', function ($row) {
                    return $row->name;
                })

                ->addColumn('mulai', function ($row) {
                    return date('d-m-Y', strtotime($row->tgl_mulai));
                })

                ->addColumn('action', function ($row) {
                    $access_user = UserHelper::checkMenuAccess(Route::current()->uri());
                    $id = encrypt($row->id);

                    $par_edit = URL::to('/admin/mttest') . '/' . $id . '/edit';
                    // $par_show = URL::to('/admin/mttest') . '/' . $id;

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
                    // $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_show'>View</button>";

                    if ($access_user->edit == 't') {
                        $menu .= "						<button class='btn btn-default' type='button' onClick=window.location='$par_edit'>Edit</button>";
                    }
                    if ($access_user->delete == 't') {
                        $menu .= "						<button class='btn btn-default delete' type='button' data-id='$id'>Delete</button>";
                    }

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

        $data['head_title'] = 'List MT Test ( Group )';
        return view('admin.mttest.index', $data, compact('access_user'));
    }

    public function create()
    {
        $data['head_title'] = 'MT Test - Form Add';
        $data['method'] = '';
        $data['fl_readonly'] = '';
        $data['action'] = url('admin/mttest');
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Simpan
                                </button>';
        $data['tabletest'] = '';
        $data['arr_groups'] = MtCategories::orderBy('id')->get();
        // $data['users'] = User::where('status', 'Y')->where('is_admin', 'f')->get();
        $data['users'] = ExternalUser::all();
        // $users = ExternalUser::all();
        // dd($users);

        $data['fl_readonly_mulai'] = '';

        return view('admin.mttest.form', $data);
    }

    public function store(Request $request)
    {
        // dd($request);
        $dataHeader = array();
        $dataDetail = array();

        // $request->validate(
        //     [
        //         'name' => 'required',
        //         'no_ktp' => 'required',
        //         'group_kode' => 'required',
        //         'tgl_mulai' => 'required',
        //         'jam_mulai' => 'required',
        //         'tgl_selesai' => 'required',
        //         'jam_selesai' => 'required',
        //         'keterangan' => 'required',
        //     ]
        // );

        $tgl_mulai = $request->tgl_mulai . ' ' . $request->jam_mulai . ':00';
        $tgl_selesai = $request->tgl_selesai . ' ' . $request->jam_selesai . ':00';

        if (strtotime($tgl_mulai) > strtotime($tgl_selesai)) {
            return redirect()->back()->with('error', 'Jam dan Tanggal Mulai Harus Lebih Kecil dari Jam dan Tanggal Selesai');
        } else {

            try {

                // $category = MtCategories::find($request->group_kode);
                // foreach ($request->categories as $iCategory => $valCategory) {
                foreach ($request->categories as $iCategory => $valCategory) {
                    if ($valCategory['status'] == 1) {
                        foreach ($request->mt_users as $iUser => $valUser) {
                            $head = MtTestHeader::insertGetId([
                                'no_ktp' => $valUser['no_ktp'],
                                'group_kode' => $valCategory['category_id'],
                                'tgl_mulai' => $tgl_mulai,
                                'tgl_selesai' => $tgl_selesai,
                                'keterangan' => $request->keterangan,
                                'finish' => 'N',
                            ]);
                            MtTestDetail::insert([
                                'id_header' => $head,
                                'start_at' => $tgl_mulai,
                                'finish_at' => $tgl_selesai,
                                'category_id' => $valCategory['category_id'],
                                'waktu' => $valCategory['duration']
                            ]);
                            // $dataDetail[$iCategory]['id_header'] = $head;
                            // $dataDetail[$iCategory]['start_at'] = $tgl_mulai;
                            // $dataDetail[$iCategory]['finish_at'] = $tgl_selesai;
                            // $dataDetail[$iCategory]['category_id'] = $valCategory['category_id'];
                            // $dataDetail[$iCategory]['waktu'] = $valCategory['duration'];
                        }

                        
                       
                    }
                    
                }
                
                // $category = MtCategories::find($request->group_kode);
                // $head = MtTestHeader::create([
                //     'no_ktp' => $request->no_ktp,
                //     'group_kode' => $request->group_kode,
                //     'tgl_mulai' => $tgl_mulai,
                //     'tgl_selesai' => $tgl_selesai,
                //     'keterangan' => $request->keterangan,
                //     'finish' => 'N',
                // ]);

                // MtTestDetail::insert([
                //     'id_header' => $head->id,
                //     'start_at' => $tgl_mulai,
                //     'finish_at' => $tgl_selesai,
                //     'category_id' => $request->group_kode,
                //     'waktu' => $category->duration
                // ]);

                return redirect(url('admin/mttest'))->with('success', 'Data Inserted Successfully');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Data Inserted Failed : ' . $e->getMessage());
            }
        }
    }


    public function edit($id)
    {
        $id = decrypt($id);

        $data['data'] = MtTestHeader::find($id);

        $data['data']['jam_mulai'] = date('H:i', strtotime($data['data']->tgl_mulai));
        $data['data']['tgl_mulai'] = date('Y-m-d', strtotime($data['data']->tgl_mulai));
        $data['data']['jam_selesai'] = date('H:i', strtotime($data['data']->tgl_selesai));
        $data['data']['tgl_selesai'] = date('Y-m-d', strtotime($data['data']->tgl_selesai));

        $data['head_title'] = 'Data Test ( Individu ) - Form Edit';
        $data['action'] = url('admin/mttest/' . encrypt($id));
        $data['method'] = '<input type="hidden" name="_method" value="put">';
        $data['fl_readonly'] = 'readonly';
        $data['button_aksi'] = '<button type="submit" class="btn btn-success btn-sm float-right">
                                    <i class="fas fa-save"></i> Ubah
                                </button>';
        $data['arr_groups'] = MtCategories::orderBy('id')->get();

        $data['fl_readonly_mulai'] = '';

        return view('admin.mttest.edit', $data);
    }


    public function update(Request $request, $id)
    {
        $id = decrypt($id);
        $datas = MtTestHeader::find($id);

        if ($datas->finish == 'Y') {
            return redirect()->back()->with('error', 'MT Test Finished.');
            exit();
        }

        $request->validate(
            [
                'name' => 'required',
                'no_ktp' => 'required',
                'group_kode' => 'required',
                'tgl_mulai' => 'required',
                'jam_mulai' => 'required',
                'tgl_selesai' => 'required',
                'jam_selesai' => 'required',
                'keterangan' => 'required',
            ]
        );

        $tgl_mulai = $request->tgl_mulai . ' ' . $request->jam_mulai . ':00';
        $tgl_selesai = $request->tgl_selesai . ' ' . $request->jam_selesai . ':00';

        if (strtotime($tgl_mulai) > strtotime($tgl_selesai)) {
            return redirect()->back()->with('error', 'Jam dan Tanggal Mulai Harus Lebih Kecil dari Jam dan Tanggal Selesai');
        } else {

            try {
                $datas->update([
                    'group_kode' => $request->group_kode,
                    'tgl_mulai' => $tgl_mulai,
                    'tgl_selesai' => $tgl_selesai,
                    'keterangan' => $request->keterangan
                ]);

                return redirect(url('admin/mttest'))->with('success', 'Data Inserted Successfully');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Data Inserted Failed : ' . $e->getMessage());
            }
        }
    }


    function check_test_start($id)
    {
        return MtTestDetail::where('id_header', $id)->whereNotNull('start_at')->first();
    }

    public function getpesertatest(Request $request)
    {
        $id = $request->id;

        $peserta = ExternalUser::find($id);

        return response()->json([
            'user' => $peserta
        ]);
    }
}
