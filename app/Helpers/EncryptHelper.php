<?php

namespace App\Helpers;

class EncryptHelper
{
    private static $key = 'KPIndi2001k!40cr@No98765Gudiya432KamleshWari210'; // use your own key or env('ENCRYPT_KEY')

     public static function encryptId($id)
    {
        $key = self::$key;
        $iv = substr(hash('sha256', $key . uniqid()), 0, 16); // randomize IV for each encryption
        $encrypted = openssl_encrypt($id, 'AES-256-CBC', $key, 0, $iv);
        
        // Combine IV + encrypted text to make decoding possible
        $combined = base64_encode($iv . '::' . $encrypted);

        // Make it URL-safe and remove padding
        return rtrim(strtr($combined, '+/', '-_'), '=');
    }

    public static function decryptId($encoded)
    {
        $key = self::$key;
        $decoded = base64_decode(strtr($encoded, '-_', '+/'));

        // Split IV and encrypted text
        list($iv, $encrypted) = explode('::', $decoded, 2);

        return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
    }
}
