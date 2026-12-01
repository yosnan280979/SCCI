<?php

namespace App\Services;

/** TOTP compatible con Google Authenticator (RFC 6238), sin paquetes externos. */
class TotpService
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public function generarSecreto(int $bytes = 20): string
    {
        $raw = random_bytes($bytes);
        $bits = '';
        foreach (str_split($raw) as $b) $bits .= str_pad(decbin(ord($b)), 8, '0', STR_PAD_LEFT);
        $out = '';
        foreach (str_split($bits, 5) as $chunk) {
            if (strlen($chunk) === 5) $out .= self::ALPHABET[bindec($chunk)];
        }
        return $out;
    }

    private function decode(string $secret): string
    {
        $bits = '';
        foreach (str_split(strtoupper($secret)) as $c) {
            $pos = strpos(self::ALPHABET, $c);
            if ($pos === false) continue;
            $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
        }
        $out = '';
        foreach (str_split($bits, 8) as $chunk) {
            if (strlen($chunk) === 8) $out .= chr(bindec($chunk));
        }
        return $out;
    }

    public function code(string $secret, ?int $tiempo = null): string
    {
        $tiempo ??= time();
        $contador = (int) floor($tiempo / 30);
        $bin = pack('N2', 0, $contador);
        $hash = hash_hmac('sha1', $bin, $this->decode($secret), true);
        $offset = ord($hash[19]) & 0x0f;
        $parte = unpack('N', substr($hash, $offset, 4))[1] & 0x7fffffff;
        return str_pad((string) ($parte % 1000000), 6, '0', STR_PAD_LEFT);
    }

    public function verificar(string $secret, string $code): bool
    {
        $code = preg_replace('/\D/', '', $code);
        if (strlen($code) !== 6) return false;
        for ($d = -1; $d <= 1; $d++) {
            if (hash_equals($this->code($secret, time() + $d * 30), $code)) return true;
        }
        return false;
    }

    public function uri(string $secret, string $usuario): string
    {
        return 'otpauth://totp/SCCI:' . rawurlencode($usuario) . '?secret=' . $secret
            . '&issuer=SCCI&algorithm=SHA1&digits=6&period=30';
    }
}
