<?php

namespace App\Support;

use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

/** Menjana kod QR (PNG, data URI) supaya boleh dibenamkan dalam PDF dan halaman web. */
class Qr
{
    public static function dataUri(string $text, int $scale = 6): string
    {
        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64' => true,
            'scale' => $scale,
            'quietzoneSize' => 1,
            'imageTransparent' => false,
        ]);

        return (new QRCode($options))->render($text);
    }
}
