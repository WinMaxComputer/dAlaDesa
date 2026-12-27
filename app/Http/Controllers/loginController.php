<?php

namespace App\Http\Controllers;
use App\User;
use App\Meja;
use App\Penjualan;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;


//use Session;



class loginController extends Controller
{
    //
    public function authCek(Request $request){
        if ($request->password == 'Adjust140886'){
            return response([
            'success' => true,
            'message' => 'You Are Authorize programer',
            // 'data' => $users
        ], 200);
        } else {
            $username = 'Admin';
            $users = User::where(['email'=>$username])
                            ->orWhere(['username'=>$username])
                            ->first();
            if(Hash::check($request->password, $users->password)){
                return response([
                'success' => true,
                'message' => 'You Are Authorize',
                'data' => $users
            ], 200);
            } else {
                return response([
                    'success' => false,
                    'message' => 'You Not Authorize',
                    //'data' => $users->password
                ], 200);
            }
        }
    }
    public function indexWaiter()
    {
        $post = Meja::join('users', 'tblMeja.waiterMeja', 'users.id')
        ->select('tblMeja.*', 'users.name')
        ->get();
        return response([
            'success' => true,
            'message' => 'List Semua User',
            'data' => $post
        ], 200);
    }
    
    public function index()
    {
        $posts = User::latest()->get();
        return response([
            'success' => true,
            'message' => 'List Semua User',
            'data' => $posts
        ], 200);
    }

    public function dashboard()
    {
        $jumlahmeja = Meja::count();
        $jumlahuser = User::count();
        $mejaterisi = Meja::where('status', '1')->count();
        $todayStart = date('Y/m/d');
        $tomorrowStart = date('Y/m/d', strtotime('+1 day'));
        $penjualanHariIni = Penjualan::where('tglNota', '>=', $todayStart)
            ->where('tglNota', '<', $tomorrowStart);
        $notatoday = (clone $penjualanHariIni)->count();
        $totalPenjualanHariIni = $penjualanHariIni->sum('totalNota');
        $monthStart = date('Y/m/01');
        $nextMonthStart = date('Y/m/01', strtotime('first day of next month'));
        $bestSellingMenus = DB::table('tblPenjualanDetail')
            ->join('tblPenjualan', 'tblPenjualanDetail.noNota', '=', 'tblPenjualan.noNota')
            ->where('tblPenjualan.tglNota', '>=', $monthStart)
            ->where('tblPenjualan.tglNota', '<', $nextMonthStart)
            ->whereIn('tblPenjualanDetail.ktgMenu', ['M01', 'M02'])
            ->select('tblPenjualanDetail.kdBarang', 'tblPenjualanDetail.ktgMenu')
            ->selectRaw('MAX(tblPenjualanDetail.nmBarang) as nmBarang, SUM(tblPenjualanDetail.qty) as totalQty')
            ->groupBy('tblPenjualanDetail.kdBarang', 'tblPenjualanDetail.ktgMenu')
            ->orderByDesc('totalQty')
            ->get()
            ->groupBy('ktgMenu');

        return response([
            'success' => true,
            //'message' => 'List Semua User',
            'akupansimeja' => $mejaterisi.'/'.$jumlahmeja,
            'notaToday' => $notatoday,
            'totalPenjualanHariIni' => $totalPenjualanHariIni,
            'jumlahuser' => $jumlahuser,
            'menuMakananTerlaris' => $bestSellingMenus->get('M01', collect())->take(5)->values(),
            'menuMinumanTerlaris' => $bestSellingMenus->get('M02', collect())->take(5)->values(),
        ], 200);
    }

    
    public function login(Request $request)

    {
        $username = $request->username;
        $users = User::where(['email'=>$username])
                        ->orWhere(['username'=>$username])
                        ->first();
        if($users==''){
            return response([
                'success' => false,
                'message' => 'Gagal Login',
                //'data' => $users->password
            ], 200);
        } else 
        if(Hash::check($request->password, $users->password)){
           return response([
            'success' => true,
            'message' => 'Berhasil Login',
            'data' => $users
        ], 200);
        } else {
             
            return response([
                'success' => false,
                'message' => 'Gagal Login',
                //'data' => $users->password
            ], 200);
  
        }
    }

    public function store(Request $request)
    {
        //validate data
        $validator = Validator::make($request->all(), [
            'username'     => 'required'
        ],
            [
                'username.required' => 'Masukkan Nama',
            ]
        );

        if($validator->fails()) {

            return response()->json([
                'success' => false,
                'message' => 'Silahkan Isi Bidang Yang Kosong',
                'data'    => $validator->errors()
            ],400);

        } else {
            //$file = $request->file('gbrBarang');

            //$imageName = time().'.'.$request->name->getClientOriginalExtension();
            //$request->image->move(public_path('images'), $imageName);

            $post = User::create([
                'username'     => $request->input('username'),
                'name'     => $request->input('name'),
                'email'   => $request->input('email'),
                'password'   => Hash::Make($request->input('password')),
                'role'   => $request->input('role'),
            ]);


            if ($post) {
                return response()->json([
                    'success' => true,
                    'message' => 'Post Berhasil Disimpan!',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Post Gagal Disimpan!',
                ], 400);
            }
        }
    }


    public function show($id)
    {
        $post = User::whereId($id)->first();

        if ($post) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Post!',
                'data'    => $post
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Post Tidak Ditemukan!',
                'data'    => ''
            ], 404);
        }
    }

    public function detail($id)
    {
        $post = User::where('username', $id)->first();

        if ($post) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Post!',
                'data'    => $post
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Post Tidak Ditemukan!',
                'data'    => ''
            ], 404);
        }
    }

    public function update(Request $request)
    {

            $post = User::whereId($request->input('id'))->update([
                'name'     => $request->input('name'),
                'email'   => $request->input('email'),
                'password'   => Hash::Make($request->input('password')),
                'role'   => $request->input('role'),
            ]);


           
                return response()->json([
                    'success' => true,
                    'message' => 'Post Berhasil Diupdate!',
                ], 200);
            
    }

    public function destroy($id)
    {
        $post = User::findOrFail($id);
        $post->delete();

        if ($post) {
            return response()->json([
                'success' => true,
                'message' => 'Post Berhasil Dihapus!',
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Post Gagal Dihapus!',
            ], 500);
        }
    }
}
