<?php
// === ENKRIPSI / DEKRIPSI AES ===
function encryptAES($data, $key) {
    $iv = substr(hash('sha256', $key), 0, 16);
    return openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
}

function decryptAES($data, $key) {
    $iv = substr(hash('sha256', $key), 0, 16);
    return openssl_decrypt($data, 'AES-256-CBC', $key, 0, $iv);
}

// === STRING <-> BIT ===
function strToBits($str) {
    $bits = '';
    for ($i = 0; $i < strlen($str); $i++) {
        $bits .= str_pad(decbin(ord($str[$i])), 8, '0', STR_PAD_LEFT);
    }
    return $bits;
}

function bitsToStr($bits) {
    $str = '';
    for ($i = 0; $i < strlen($bits); $i += 8) {
        $str .= chr(bindec(substr($bits, $i, 8)));
    }
    return $str;
}

// === LSB ENCODE ===
function lsbEncode($srcPath, $destPath, $message, $key) {
    $im = imagecreatefrompng($srcPath);
    if (!$im) return false;

    $encrypted = encryptAES($message, $key);
    $len = strlen($encrypted);

    // simpan panjang pesan di 32 bit pertama
    $lenBits = str_pad(decbin($len), 32, '0', STR_PAD_LEFT);
    $bits = $lenBits . strToBits($encrypted);

    $width = imagesx($im);
    $height = imagesy($im);
    $bitIndex = 0;

    for ($y = 0; $y < $height; $y++) {
        for ($x = 0; $x < $width; $x++) {
            if ($bitIndex >= strlen($bits)) break 2;

            $rgb = imagecolorat($im, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;

            $r = ($r & 0xFE) | intval($bits[$bitIndex++]);

            $color = imagecolorallocate($im, $r, $g, $b);
            imagesetpixel($im, $x, $y, $color);
        }
    }

    imagepng($im, $destPath);
    imagedestroy($im);
    return true;
}

// === LSB DECODE ===
function lsbDecode($srcPath, $key) {
    $im = imagecreatefrompng($srcPath);
    if (!$im) return false;

    $width = imagesx($im);
    $height = imagesy($im);
    $bits = '';

    for ($y = 0; $y < $height; $y++) {
        for ($x = 0; $x < $width; $x++) {
            $rgb = imagecolorat($im, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $bits .= ($r & 1);
        }
    }

    // ambil 32 bit pertama untuk panjang pesan
    $lenBits = substr($bits, 0, 32);
    $len = bindec($lenBits);
    $msgBits = substr($bits, 32, $len * 8);

    $decoded = bitsToStr($msgBits);
    return decryptAES($decoded, $key);
}
?>
