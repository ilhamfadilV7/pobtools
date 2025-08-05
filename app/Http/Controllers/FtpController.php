<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;

class FtpController extends Controller
{
    //
    public function ambilFileFTP(Request $request)
    {

        $keyPath = 'C:/Users/ilham/.ssh/id_rsa'; // Private key di Windows
        $serverB = 'dev@192.168.10.131'; // Server tujuan
        $scriptPath = '/home/dev/config/test.sh'; // Script di Server B

        // $command = "\"C:\\Windows\\System32\\OpenSSH\\ssh.exe\" -i $keyPath $serverB 'ls -l' 2>&1";
        // $command = "\"C:\\Windows\\System32\\OpenSSH\\ssh.exe\" -i $keyPath $serverB '/home/dev/config/test.sh' 2>&1";
        $command = "\"C:\\Windows\\System32\\OpenSSH\\ssh.exe\" -i $keyPath $serverB 'ls -la' 2>&1";

        $output = shell_exec($command);
        Log::info("SSH Output: " . $output);

        if ($output !== null) {
            return response()->json([
                'message' => 'Berhasil menjalankan script',
                'output' => $output
            ]);
        } else {
            return response()->json([
                'message' => 'Gagal menjalankan perintah SSH'
            ], 500);
        }
    }
}
