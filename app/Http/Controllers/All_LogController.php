<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\RouterosAPI;

class All_LogController extends Controller
{
    public function ambilDanSimpanLog()
    {
        $ip   = session('mikrotik_ip');
        $port = session('mikrotik_port');
        $user = session('mikrotik_user');
        $pass = session('mikrotik_pass');

        $API = new RouterosAPI();

        if ($API->connect($ip, $port, $user, $pass)) {
            $hasil = $API->comm('/log/print');

            if (isset($hasil['.id'])) {
                $hasil = [$hasil];
            }

            $total = 0;
            for ($i = 0; $i < count($hasil); $i++) {
                $id = $hasil[$i]['.id'] ?? null;

                if ($id) {
                    $sudahAda = DB::table('semua_log')->where('id', $id)->exists();

                    if (!$sudahAda) {
                        DB::table('semua_log')->insert([
                            'id'         => $id,
                            'time'       => $hasil[$i]['time'] ?? now()->format('H:i:s'),
                            'topics'     => $hasil[$i]['topics'] ?? '',
                            'message'    => $hasil[$i]['message'] ?? '',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $total++;
                    }
                }
            }

            $API->disconnect();
            return response()->json(['status' => "$total log berhasil disimpan"]);
        } else {
            return response()->json(['error' => 'Gagal konek ke Mikrotik']);
        }
    }

    public function ambilNotifikasi()
    {
        $notif = DB::table('semua_log')
            ->where('topics', 'like', '%ppp%')
            ->where(function($query) {
                $query->where('message', 'like', '%disconnected%')
                    ->orWhere('message', 'like', '%timeout%')
                    ->orWhere('message', 'like', '%terminating%')
                    ->orWhere('message', 'like', '%authentication failed%');
            })
            ->orderBy('time', 'desc')
            ->limit(10)
            ->get();

        return response()->json($notif);
    }
}
