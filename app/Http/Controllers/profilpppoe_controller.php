<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RouterosAPI;
use RouterOS\Client;
use RouterOS\Query;
use Illuminate\Support\Facades\Session;

class profilpppoe_controller extends Controller
{
    public function index(){

        $client = new Client([
            'host' => session('mikrotik_ip'),
            'port' => intval(session('mikrotik_port')),
            'user' => session('mikrotik_user'),
            'pass' => session('mikrotik_pass'),
        ]);

        $pppoeProfil = $client->query(new Query('/ppp/profile/print'))->read();
        $pppoePool = $client->query(new Query('/ip/pool/print'))->read();

        return view('pppoe.profil', compact('pppoeProfil','pppoePool'));
    }
    public function storeProfile(Request $request)
    {
        // Validasi dasar
        $request->validate([
            'name' => 'required|string|max:50',
            'rate_limit' => 'nullable|string',
            'only_one' => 'nullable|string',
        ]);

        // Ambil dari input manual kalau ada, kalau tidak pakai select
        $local = $request->input('local_address_manual') ?: $request->input('local_address_select');
        $remote = $request->input('remote_address_manual') ?: $request->input('remote_address_select');

        $client = new Client([
            'host' => session('mikrotik_ip'),
            'port' => intval(session('mikrotik_port')),
            'user' => session('mikrotik_user'),
            'pass' => session('mikrotik_pass'),
        ]);

        $addProfile = new Query('/ppp/profile/add');
        $addProfile->equal('name', $request->name);

        if ($local) {
            $addProfile->equal('local-address', $local);
        }
        if ($remote) {
            $addProfile->equal('remote-address', $remote);
        }
        if ($request->filled('rate_limit')) {
            $addProfile->equal('rate-limit', $request->rate_limit);
        }
        if ($request->filled('only_one')) {
            $addProfile->equal('only-one', $request->only_one);
        }

        $client->query($addProfile)->read();

        return redirect()->back()->with('success', 'Profil PPPoE berhasil ditambahkan');
    }

    public function simpanProfile(Request $request)
    {
        $client = new Client([
            'host' => session('mikrotik_ip'),
            'port' => intval(session('mikrotik_port')),
            'user' => session('mikrotik_user'),
            'pass' => session('mikrotik_pass'),
        ]);

        // Cari ID profil berdasarkan nama
        $query = new Query('/ppp/profile/print');
        $query->where('name', $request->name);
        $result = $client->query($query)->read();

        if (!empty($result)) {
            $profileId = $result[0]['.id'];

            // Update profil yang sudah ada
            $updateProfile = (new Query('/ppp/profile/set'))
                ->equal('.id', $profileId)
                ->equal('name', $request->name)
                ->equal('local-address', $request->local_address)
                ->equal('remote-address', $request->remote_address)
                ->equal('rate-limit', $request->rate_limit)
                ->equal('only-one', $request->only_one);

            $client->query($updateProfile)->read();

            return redirect()->back()->with('success', 'Profil PPPoE berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Profil PPPoE tidak ditemukan!');
    }

}
?>
