<?php

namespace App\Http\Controllers;
use App\Models\RouterosAPI;
use Illuminate\Http\Request;
use RouterOS\Query;
use RouterOS\Client;
use App\Http\Controllers\monitoring_controller;
use function count;

class Dashboard_Controller extends Controller
{
    public function index()
    {

    $ether = [];
    $nama_router = 'Tidak ditemukan';
    $model_router = 'Tidak ditemukan';
    $board_name = 'Tidak ditemukan';
    $tanggal = 'Tidak ditemukan';
    $jumlah_pppoe = 0;
    $jumlah_active = 0;

    try {
        $client = new Client([
            'host' => session('mikrotik_ip'),
            'user' => session('mikrotik_user'),
            'pass' => session('mikrotik_pass'),
            'port' => intval(session('mikrotik_port', 8728)),
            'timeout' => 10,
        ]);

        $etherQuery = new Query('/interface/print');
        $ether = $client->query($etherQuery)->read();

        $identity = $client->query(new Query('/system/identity/print'))->read();
        $routerboard = $client->query(new Query('/system/routerboard/print'))->read();
        $resource = $client->query(new Query('/system/resource/print'))->read();
        $clock = $client->query(new Query('/system/clock/print'))->read();

        // Ambil data PPPoE
        $secrets = $client->query(new Query('/ppp/secret/print'))->read();
        $active = $client->query(new Query('/ppp/active/print'))->read();

        // Jumlah PPPoE
        $jumlah_pppoe = is_array($secrets) ? count($secrets) : 0;
        $jumlah_active = is_array($active) ? count($active) : 0;

        // Data router
        $nama_router = $identity[0]['name'] ?? 'Tidak ditemukan';
        $model_router = $routerboard[0]['model'] ?? 'Tidak ditemukan';
        $board_name = $resource[0]['board-name'] ?? 'Tidak ditemukan';
        $tanggal = $clock[0]['date'] ?? 'Tidak ditemukan';

    } catch (\Exception $e) {
        return 'Koneksi ke MikroTik gagal: ' . $e->getMessage();
    }

    return view('dashboard', [
        'nama_router' => $nama_router,
        'model_router' => $model_router,
        'board_name' => $board_name,
        'date' => $tanggal,
        'interf' => $ether,
        'jumlah_pppoe' => $jumlah_pppoe,
        'jumlah_active' => $jumlah_active,
    ]);
    }

    public function Data_Resources()
        {
            $API = new RouterosAPI();

            $ip = session('mikrotik_ip');
            $port = session('mikrotik_port');
            $user = session('mikrotik_user');
            $pass = session('mikrotik_pass');

            if ($API->connect ($ip, $port, $user, $pass)) {
                $Data = $API->comm('/system/resource/print');

            if (!empty($Data) && isset($Data['cpu-load'], $Data['uptime'], $Data['free-hdd-space'], $Data['total-hdd-space'])) {
                $cpuLoad = $Data['cpu-load'];
                $uptimeRaw = $Data['uptime'];
                $free_Hdd = $Data['free-hdd-space'];
                $total_Hdd = $Data['total-hdd-space'];

                preg_match('/(?:(\d+)w)?(?:(\d+)d)?(?:(\d+)h)?(?:(\d+)m)?(?:(\d+)s)?/', $uptimeRaw, $match);

                $weeks   = isset($match[1]) ? (int)$match[1] : 0;
                $days    = isset($match[2]) ? (int)$match[2] : 0;
                $hours   = isset($match[3]) ? str_pad($match[3], 2, '0', STR_PAD_LEFT) : '00';
                $minutes = isset($match[4]) ? str_pad($match[4], 2, '0', STR_PAD_LEFT) : '00';
                $seconds = isset($match[5]) ? str_pad($match[5], 2, '0', STR_PAD_LEFT) : '00';

                $totalDays = ($weeks * 7) + $days;

                $formatUptime = "{$totalDays}d {$hours}:{$minutes}:{$seconds}";

                $formatFreeHdd = $this->formatBytes($free_Hdd);

                $formattotalHdd = $this->formatBytes($total_Hdd);

                return response()->json([
                    'cpu' => $cpuLoad,
                    'uptime' => $formatUptime,
                    'free_hdd' => $formatFreeHdd,
                    'total_hdd' => $formattotalHdd
                ]);
            } else {
                return response()->json(['error' => 'Data tidak Di temukan'], 500);
            }
        }

    }
    private function formatBytes($bytes, $precision = 2)
        {
            $units = ['B', 'KB', 'MB', 'GB', 'TB'];
            $bytes = max($bytes, 0);
            $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
            $pow = min($pow, count($units) - 1);
            $bytes /= pow(1024, $pow);
            return round($bytes, $precision) . ' ' . $units[$pow];
        }

    public function getTrafik($eth)
        {
            $API = new RouterosAPI();

            $ip = session('mikrotik_ip');
            $port = session('mikrotik_port');
            $user = session('mikrotik_user');
            $pass = session('mikrotik_pass');

            if ($API->connect($ip, $port, $user, $pass)) {
                $interfaceData = $API->comm('/interface/monitor-traffic', [
                    "interface" => $eth,
                    "once" => "",
                ]);

                $API->disconnect();

                // Misalnya hasilnya dalam bit/s, bisa diubah ke Kbps atau Mbps
                return response()->json([
                    'rx' => $interfaceData['rx-bits-per-second'] ?? 0,
                    'tx' => $interfaceData['tx-bits-per-second'] ?? 0,
                ]);
            } else {
                return response()->json(['error' => 'Koneksi gagal'], 500);
            }
        }

    }
?>
