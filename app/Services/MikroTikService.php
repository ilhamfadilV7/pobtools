<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

require_once app_path('Libraries/RouterOS/RouterOSAPI.php');

class MikroTikService
{
    protected $api;

    public function __construct()
    {
        $this->api = new \RouterosAPI();
    }

    public function connect()
    {
        $host = env('MIKROTIK_HOST');
        $user = env('MIKROTIK_USER');
        $pass = env('MIKROTIK_PASS');

        $result = $this->api->connect($host, $user, $pass);

        if (!$result) {
            Log::error("Gagal konek ke MikroTik: $host | user: $user");
        }

        return $result;
    }

    public function getInterfaces()
    {
        if ($this->connect()) {
            $this->api->write('/interface/print');
            $response = $this->api->read(false);
            $parsed = $this->api->parseResponse($response);
            $this->api->disconnect();

            return $parsed;
        }

        return null;
    }

    public function getIPAddresses()
    {
        if ($this->api->connect(env('MIKROTIK_HOST'), env('MIKROTIK_USER'), env('MIKROTIK_PASS'))) {
            $this->api->write('/ip/address/print');
            $response = $this->api->read();
            $this->api->disconnect();
            return $response;
        }
        return [];
    }

    public function ping($ip)
    {
        if ($this->api->connect(env('MIKROTIK_HOST'), env('MIKROTIK_USER'), env('MIKROTIK_PASS'))) {
            $this->api->write('/ping', false);
            $this->api->write('=address=' . $ip, false);
            $this->api->write('=count=3');
            $response = $this->api->read();
            $this->api->disconnect();

            // Pastikan selalu array
            return is_array($response) ? $response : [];
        }

        // Return array dengan pesan error
        return [['message' => 'Gagal ping: tidak bisa konek ke Mikrotik']];
    }

    public function getPppActive()
    {
        if ($this->api->connect(env('MIKROTIK_HOST'), env('MIKROTIK_USER'), env('MIKROTIK_PASS'))) {
            $this->api->write('/ppp/active/print');
            $response = $this->api->read(false);
            $parsed = $this->api->parseResponse($response);
            $this->api->disconnect();
            return $parsed;
        }

        return []; // jika gagal konek, return array kosong
    }

    public function getPppWithStatus()
    {
        if (!$this->api->connect(env('MIKROTIK_HOST'), env('MIKROTIK_USER'), env('MIKROTIK_PASS'))) {
            Log::error('Gagal konek MikroTik untuk getPppWithStatus');
            return [];
        }

        // Ambil semua user PPP
        $this->api->write('/ppp/secret/print');
        $secrets = $this->api->read(false);
        $allUsers = $this->api->parseResponse($secrets);

        // Ambil yang aktif
        $this->api->write('/ppp/active/print');
        $active = $this->api->read(false);
        $activeUsers = $this->api->parseResponse($active);

        $this->api->disconnect();

        // Map user aktif berdasarkan name
        $activeMap = collect($activeUsers)->keyBy('name');

        // Gabungkan info, dan tandai up/down
        $result = collect($allUsers)->map(function ($user) use ($activeMap) {
            return [
                'name' => $user['name'],
                'ip' => $activeMap[$user['name']]['address'] ?? null,
                'status' => $activeMap->has($user['name']) ? 'up' : 'down',
            ];
        });

        return $result;
    }
}
