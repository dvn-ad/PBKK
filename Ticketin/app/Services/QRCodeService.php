<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QRCodeService
{
    /**
     * Menghasilkan QR Code asli dalam format SVG.
     */
    public function generateSvg(string $text, int $size = 240): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 4),
            new SvgImageBackEnd()
        );

        return (new Writer($renderer))->writeString($text, 'UTF-8', ErrorCorrectionLevel::M());
    }

    public function generateDataUrl(string $text, int $size = 240): string
    {
        return 'data:image/svg+xml;base64,' . base64_encode($this->generateSvg($text, $size));
    }

    /**
     * Render QR sebagai tabel HTML agar dapat dicetak dengan aman oleh Dompdf
     * (tanpa bergantung pada dukungan gambar SVG).
     */
    public function generateHtmlTable(string $text, int $cellSize = 4, int $quietZone = 4): string
    {
        $matrix = Encoder::encode($text, ErrorCorrectionLevel::M(), 'UTF-8')->getMatrix();
        $width  = $matrix->getWidth();
        $total  = $width + ($quietZone * 2);

        $html  = '<table style="border-collapse:collapse;border-spacing:0;margin:0 auto;background:#ffffff;">';
        for ($y = 0; $y < $total; $y++) {
            $html .= '<tr>';
            for ($x = 0; $x < $total; $x++) {
                $mx = $x - $quietZone;
                $my = $y - $quietZone;
                $dark = ($mx >= 0 && $my >= 0 && $mx < $width && $my < $width) && $matrix->get($mx, $my) === 1;
                $color = $dark ? '#000000' : '#ffffff';
                $html .= '<td style="width:' . $cellSize . 'px;height:' . $cellSize . 'px;padding:0;margin:0;background-color:' . $color . ';"></td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table>';

        return $html;
    }
}
