<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RouterosAPI;
use Illuminate\Support\Facades\Session;

class Login_controller extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'ip' => 'required|string',
            'port' => 'nullable|integer',
            'username' => 'required',
            'password' => 'required',
        ]);

        $API = new RouterosAPI();
        $API->debug = false;

        $ip = $request->ip;
        $port = $request->port ?? 8728;

        if ($API->connect($ip, $port, $request->username, $request->password)) {
            session([
                'mikrotik_ip' => $ip,
                'mikrotik_port' => $port,
                'mikrotik_user' => $request->username,
                'mikrotik_pass' => $request->password,
            ]);

            $API->disconnect();
            return redirect('/dashboard');
        } else {
            return back()->withErrors(['login' => 'Gagal login ke Sistem Monitoring. Cek kembali data anda yang di masukkan']);
        }
    }
}
?>
