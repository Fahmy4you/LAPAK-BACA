<?php

namespace App\Helper;

use Illuminate\Support\Str;

class Signature {
    public static function makeSignatureWithKeyApp(string $payload): string {
        return hash_hmac('sha256', $payload, config('app.key'));
    }

    public static function createSignatureKodePembayaran($username, $idDenda) {
        return "LapakBaca_USR{$username}_DND{$idDenda}_" . time() . "_" . Str::random(5);
    }
}
