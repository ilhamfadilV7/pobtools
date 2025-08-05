<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\MikroTikService;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\FilesystemOperator;
use League\Flysystem\DirectoryAttributes;
use League\Flysystem\FileAttributes;
use League\Flysystem\Filesystem;
use League\Flysystem\Ftp\FtpAdapter;
use League\Flysystem\Ftp\FtpConnectionOptions;
use League\Flysystem\StorageAttributes;
use Illuminate\Process\PendingProcess;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;




    public function root()
    {
        return view('homepage');
    }

    public function index()
    {
        try {
            $wilayah = DB::table('m_wilayah')->whereNotIn('nama_wilayah', ['test', 'tes2'])->get();

            return view('homepage', compact('wilayah'));
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    //v1
    // public function getMerchants(Request $request, MikroTikService $mikroTik)
    // {
    //     $month = $request->input('month', now()->month);
    //     $year = $request->input('year', now()->year);

    //     $selectedDate = Carbon::create($year, $month, 1);
    //     $daysInMonth = $selectedDate->daysInMonth;
    //     $startDate = $selectedDate->copy()->toDateString();
    //     $endDate = $selectedDate->copy()->endOfMonth()->toDateString();

    //     $merchants = DB::table('m_merchant')->limit(20)->get();
    //     $merchantIds = $merchants->pluck('merchant_id')->toArray();

    //     $devices = DB::table('m_merchant_device')
    //         ->whereIn('merchant_id', $merchantIds)
    //         ->get()
    //         ->groupBy('merchant_id');

    //     // Ambil semua data dari /ppp active
    //     $pppList = collect($mikroTik->getPppActive()); // berisi 'name' dan 'address'

    //     $merchants = $merchants->map(function ($merchant) use ($devices, $pppList) {
    //         $device = $devices[$merchant->merchant_id][0] ?? null;

    //         if ($device) {
    //             $deviceName = $device->device_name ?? '';
    //             $prefix = substr($deviceName, 0, 3);
    //             $suffix = substr($deviceName, 3);
    //             $normalizedName = $prefix . '-' . $suffix;

    //             $pppMatch = $pppList->first(function ($ppp) use ($normalizedName) {
    //                 return stripos($ppp['name'], $normalizedName) !== false;
    //             });

    //             $device->ip_address = $pppMatch['address'] ?? null;
    //             $device->status = $pppMatch ? 'up' : 'down';
    //         }

    //         $merchant->device = $device;
    //         return $merchant;
    //     });

    //     $transactions = DB::table('tr_merchant')
    //         ->select('merchant_id', DB::raw('DATE(trx_date) as tanggal'))
    //         ->distinct()
    //         ->whereIn('merchant_id', $merchantIds)
    //         ->whereBetween('trx_date', [$startDate, $endDate])
    //         ->get()
    //         ->groupBy('merchant_id');


    //     return view('list-merchant', compact(
    //         'merchants',
    //         'daysInMonth',
    //         'month',
    //         'year',
    //         'selectedDate',
    //         'transactions'
    //     ));
    // }


    //v2
    public function getMerchants(Request $request, MikroTikService $mikroTik)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $selectedDate = Carbon::create($year, $month, 1);
        $daysInMonth = $selectedDate->daysInMonth;
        $startDate = $selectedDate->copy()->toDateString();
        $endDate = $selectedDate->copy()->endOfMonth()->toDateString();

        $merchants = DB::table('m_merchant')->limit(20)->get();
        $merchantIds = $merchants->pluck('merchant_id')->toArray();

        $devices = DB::table('m_merchant_device')
            ->whereIn('merchant_id', $merchantIds)
            ->get()
            ->groupBy('merchant_id');

        $pppList = collect($mikroTik->getPppActive()); // berisi 'name' dan 'address'

        $transactions = DB::table('tr_merchant')
            ->select('merchant_id', DB::raw('DATE(trx_date) as tanggal'))
            ->distinct()
            ->whereIn('merchant_id', $merchantIds)
            ->whereBetween('trx_date', [$startDate, $endDate])
            ->get()
            ->groupBy('merchant_id');

        $merchants = $merchants->map(function ($merchant) use ($devices, $pppList, $transactions, $year, $month, $daysInMonth) {
            // ====== Tambahkan IP dan status PPP ======
            $device = $devices[$merchant->merchant_id][0] ?? null;

            if ($device) {
                $deviceName = $device->device_name ?? '';
                $prefix = substr($deviceName, 0, 3);
                $suffix = substr($deviceName, 3);
                $normalizedName = $prefix . '-' . $suffix;

                $pppMatch = $pppList->first(function ($ppp) use ($normalizedName) {
                    return stripos($ppp['name'], $normalizedName) !== false;
                });

                $device->ip_address = $pppMatch['address'] ?? null;
                $device->status = $pppMatch ? 'up' : 'down';
            }

            $merchant->device = $device;

            // ====== Hitung tanggal merah (tanpa transaksi) ======
            $merchantRedDates = [];

            $merchantTransactions = $transactions[$merchant->merchant_id] ?? collect();

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $tanggal = Carbon::create($year, $month, $day)->toDateString();

                $hasTransaksi = $merchantTransactions->firstWhere('tanggal', $tanggal);
                if (!$hasTransaksi) {
                    $merchantRedDates[] = $tanggal;
                }
            }

            $merchant->red_dates = $merchantRedDates;

            return $merchant;
        });

        return view('list-merchant', compact(
            'merchants',
            'daysInMonth',
            'month',
            'year',
            'selectedDate',
            'transactions'
        ));
    }



    public function showInterfaces(MikroTikService $mikroTik)
    {
        $interfaces = $mikroTik->getInterfaces();

        return view('mikrotik.interfaces', compact('interfaces'));
    }

    // public function ping(Request $request, MikroTikService $mikroTik)
    // {
    //     $ip = $request->query('ip');
    //     if (!$ip) {
    //         return response()->json(['result' => 'IP tidak diberikan'], 400);
    //     }

    //     $result = $mikroTik->ping($ip);

    //     $summary = collect($result)->pluck('time')->filter()->implode("\n");

    //     return response()->json(['result' => $summary ?: 'Tidak ada respon / timeout']);

    // }

    public function ping(Request $request, MikroTikService $mikroTik)
    {
        $ip = $request->input('ip');

        if (!$ip) {
            return response()->json(['result' => 'IP tidak diberikan'], 400);
        }

        $pingResult = $mikroTik->ping($ip);

        // Langsung return array hasil ping
        if (empty($pingResult)) {
            return response()->json(['result' => 'Tidak ada respon / timeout']);
        }

        return response()->json(['result' => $pingResult]);
    }




    public function browse(Request $request)
    {
        try {
            $disk = Storage::disk('ftpremote');
            $relativePath = $request->get('path', '/');
            /** @var FilesystemOperator $disk */

            if (str_contains($relativePath, '..')) {
                return response()->json(['error' => 'Invalid path'], 403);
            }
            Log::info('Browse path param', ['path' => $relativePath]);

            $listing = $disk->listContents($relativePath, false);

            $items = collect($listing)->map(function ($item) {
                if ($item instanceof DirectoryAttributes || $item instanceof FileAttributes) {
                    return [
                        'name' => basename($item->path()),
                        'path' => $item->path(),
                        'type' => $item->type(), // 'dir' atau 'file'
                    ];
                }

                return null; // skip unknown items
            })->filter();

            return response()->json([
                'currentPath' => $relativePath,
                'items' => $items->values(),
            ]);
        } catch (\Throwable $e) {
            Log::error('FTP browse error', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }






    // public function testFtpConnection()
    // {
    //     try {
    //         $disk = Storage::disk('ftpsource');
    //         /** @var FilesystemOperator $disk */


    //         // Convert generator to array FIRST
    //         $contents = iterator_to_array($disk->listContents('/local_store', false));

    //         Log::info('FTP contents: ', ['items' => $contents]);

    //         return response()->json([
    //             'success' => true,
    //             'contents' => $contents,
    //         ]);
    //     } catch (\Exception $e) {
    //         Log::error('FTP error: ' . $e->getMessage());
    //         return response()->json([
    //             'success' => false,
    //             'error' => $e->getMessage(),
    //         ]);
    //     }
    // }


    public function getFtpSource($host, $username, $password, $root = '/')
    {
        $options = FtpConnectionOptions::fromArray([
            'host' => $host,
            'username' => $username,
            'password' => $password,
            'root' => $root,
            'passive' => false,
            'ssl' => false,
            'timeout' => 10,
        ]);

        $adapter = new FtpAdapter($options);
        return new Filesystem($adapter);
    }


    public function getFilesByDateRange(Filesystem $filesystem, $startDate, $endDate)
    {

        $matchingFiles = [];

        // Buat list tanggal dalam format Ymd (20250501)
        $dates = [];
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($start->lte($end)) {
            $dates[] = $start->format('Ymd');
            $start->addDay();
        }

        // Ambil semua file dari FTP root (atau folder tertentu)
        // $contents = $filesystem->listContents('/mnt/mmcblk0p1/local_store', false);
        $contents = iterator_to_array($filesystem->listContents('/mnt/mmcblk0p1/test', false));

        // Log::debug('DAFTAR FILE FTP:', $contents->toArray());
        LOG::info('daftar file', ['items' => $contents]);

        foreach ($contents as $item) {
            if ($item->isFile()) {
                $filename = $item->path(); // contoh: abc-xyz_20250501_something.TXT

                Log::info($filename);

                foreach ($dates as $dateStr) {
                    if (strpos($filename, $dateStr) !== false) {
                        $matchingFiles[] = $filename;
                        break; // Lanjut file berikutnya
                    }
                }
            }
        }

        return $matchingFiles;
    }

    public function testGetFiles()
    {
        $filesystem = $this->getFtpSource('10.103.7.9', 'admin', 'admin', '/mnt/mmcblk0p1/test');

        $contents = iterator_to_array($filesystem->listContents('/', true)); // aman dipakai berkali-kali

        $fileList = [];

        foreach ($contents as $item) {
            Log::info('ITEM', ['path' => $item->path(), 'type' => $item->type()]);
            if ($item->isFile()) {
                $fileList[] = $item->path();
            }
        }

        return response()->json([
            'files' => $fileList
        ]);
    }

    // public function testFtpBasic()
    // {
    //     try {
    //         // Set root langsung ke lokasi file
    //         $filesystem = $this->getFtpSource('10.103.7.9', 'admin', 'admin', '/mnt/mmcblk0p1/test');

    //         // list langsung dari root-nya
    //         $contents = iterator_to_array($filesystem->listContents('/', false));

    //         $files = [];
    //         foreach ($contents as $item) {
    //             if ($item->isFile()) {
    //                 $files[] = $item->path();
    //             }
    //         }

    //         return response()->json([
    //             'found' => count($files),
    //             'files' => $files,
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'error' => $e->getMessage(),
    //         ]);
    //     }
    // }

    public function getTanggalMerah($id)
    {
        $month = now()->month;
        $year = now()->year;

        $start = Carbon::create($year, $month, 1);
        $end = $start->copy()->endOfMonth();
        $allDates = collect();
        while ($start->lte($end)) {
            $allDates->push($start->format('Y-m-d'));
            $start->addDay();
        }

        $transaksi = DB::table('tr_merchant')
            ->where('merchant_id', $id)
            ->whereBetween('trx_date', [$allDates->first(), $allDates->last()])
            ->selectRaw('DATE(trx_date) as tanggal')
            ->pluck('tanggal')
            ->toArray();

        $tanggalMerah = $allDates->diff($transaksi);

        return response()->json([
            'tanggal_merah' => $tanggalMerah->values(),
        ]);
    }




    public function userTest()
    {
        return response()->json([
            'user' => trim(shell_exec('whoami') ?: shell_exec('echo %USERNAME%'))
        ]);
    }
}
