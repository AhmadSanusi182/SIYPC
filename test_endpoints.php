<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Str;

$base = 'http://localhost/YPC/public/api';
$admin = User::where('email', 'admin@ypc.local')->first();
if (!$admin) {
    echo "Admin user not found\n";
    exit(1);
}

$token = base64_encode($admin->id . ':' . Str::random(60));

echo "Using token: " . substr($token, 0, 20) . "...\n\n";

$endpoints = [
    'GET /me' => "$base/me",
    'GET /jenjang' => "$base/jenjang",
    'GET /siswa' => "$base/siswa",
    'GET /santri' => "$base/santri",
    'GET /kesehatan' => "$base/kesehatan",
];

function call_endpoint($url, $token)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $token",
        'Accept: application/json',
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$http, $err, $res];
}

foreach ($endpoints as $label => $url) {
    echo "Calling $label -> $url\n";
    [$http, $err, $res] = call_endpoint($url, $token);
    echo "HTTP: $http\n";
    if ($err) {
        echo "Curl error: $err\n\n";
        continue;
    }
    echo $res . "\n\n";
}

echo "Done.\n";
