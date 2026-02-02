<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Status;
use App\Models\Produk;
use Carbon\Carbon;

class ApiController extends Controller
{
    public function import()
    {
        $url = 'https://recruitment.fastprint.co.id/tes/api_tes_programmer';
        $cookieFile = storage_path('app/cookie.txt');
        $userAgent = 'Mozilla/5.0'; 

        // 1. AMBIL WAKTU SERVER (Biar sinkron)
        if (file_exists($cookieFile)) unlink($cookieFile);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_USERAGENT, $userAgent);
        curl_setopt($ch, CURLOPT_HEADER, true);
        $response = curl_exec($ch);
        
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $headerRaw = substr($response, 0, $headerSize);
        curl_close($ch);

        // Parsing Jam Server
        preg_match('/Date:\s*(.+)/i', $headerRaw, $matches);
        if (isset($matches[1])) {
            $serverTime = Carbon::parse($matches[1])->setTimezone('Asia/Jakarta');
        } else {
            $serverTime = Carbon::now('Asia/Jakarta');
        }

        // 2. GENERATE CREDENTIAL OTOMATIS (Sesuai temuan '26')
        // Username: tesprogrammer + ddmmyy + C + Jam (format 24)
        $username = "tesprogrammer" . $serverTime->format('dmy') . "C" . $serverTime->format('H');
        
        // Password: bisacoding + d-m-y (Tahun 2 Digit!)
        // Format ini yang berhasil barusan: 02-02-26
        $passRaw = "bisacoding-" . $serverTime->format('d-m-y'); 
        $passwordHash = md5($passRaw);

        // 3. LOGIN & IMPORT
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'username' => $username,
            'password' => $passwordHash
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_USERAGENT, $userAgent);
        
        $result = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($result, true);

        // 4. SIMPAN DATA
        if (isset($data['data']) && isset($data['error']) && $data['error'] == 0) {
            $count = 0;
            foreach ($data['data'] as $item) {
                if ($item['status'] === "bisa dijual") {
                    $kategori = Kategori::firstOrCreate(['nama_kategori' => $item['kategori']]);
                    $status = Status::firstOrCreate(['nama_status' => $item['status']]);
                    Produk::updateOrCreate(
                        ['id_produk' => $item['id_produk']],
                        [
                            'nama_produk' => $item['nama_produk'],
                            'harga' => (int)$item['harga'],
                            'kategori_id' => $kategori->id_kategori,
                            'status_id' => $status->id_status,
                        ]
                    );
                    $count++;
                }
            }
            return redirect()->route('produk.index')->with('success', "Berhasil menarik $count data dari API!");
        }

        return redirect()->route('produk.index')->with('error', "Gagal Import: " . ($data['ket'] ?? 'Unknown Error'));
    }
}