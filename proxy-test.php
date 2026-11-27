<?php
// proxy-test.php — proxy ke API antrian LAMA (publik, tanpa auth).
// Dipakai untuk dev/testing di luar jaringan RS: API baru (proxy.php) butuh
// x-api-key + IP LAN 172.16.24.137 yang tidak bisa dijangkau dari luar.

// Bentuk JSON API lama sudah sama dengan yang dibaca script.js:
//   { status: "success", message: "...", data: [ {...}, ... ] }
// jadi file ini cuma meneruskan body apa adanya — tanpa normalisasi.

header('Content-Type: application/json');
header('Cache-Control: no-store');

$url = 'https://infoantrian.rsamcmuhammadiyah.com/antrian/getAntrianbyunit';

$ctx = stream_context_create(['http' => [
    'timeout' => 10,
    'ignore_errors' => true,
]]);

$body = @file_get_contents($url, false, $ctx);

if ($body === false) {
    http_response_code(502);
    echo json_encode(['status' => 'error', 'message' => 'Tidak bisa menghubungi server antrian', 'data' => []]);
    exit;
}

// Teruskan apa adanya. Kalau server balas HTML error, script.js gagal
// JSON.parse -> data lama dipertahankan, tidak crash.
echo $body;
