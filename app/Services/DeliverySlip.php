<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;

/**
 * Delivery slip for the courier, printed on an 80 mm thermal roll.
 */
class DeliverySlip
{
    private const WIDTH = 80;   // mm
    private const MARGIN = 4;   // mm

    // Tall enough for any order on the first pass, which only measures the content.
    private const MEASURE_HEIGHT = 2000; // mm

    public function render(Order $order): string
    {
        $order->loadMissing('items');

        $html = view('pdf.delivery-slip', [
            'order' => $order,
            'itemsCount' => $order->items->sum('quantity'),
        ])->render();

        // Two passes: the roll is cut right after the content, so the page height must fit it.
        $height = $this->measure($html);

        $mpdf = $this->make($height);
        $mpdf->WriteHTML($html);

        return $mpdf->Output('', 'S');
    }

    private function measure(string $html): int
    {
        $mpdf = $this->make(self::MEASURE_HEIGHT);
        $mpdf->WriteHTML($html);

        return (int) ceil($mpdf->y) + self::MARGIN;
    }

    private function make(int $height): Mpdf
    {
        $tempDir = storage_path('app/mpdf');
        File::ensureDirectoryExists($tempDir);

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => [self::WIDTH, $height],
            'default_font' => 'dejavusanscondensed',
            'default_font_size' => 8,
            'margin_left' => self::MARGIN,
            'margin_right' => self::MARGIN,
            'margin_top' => self::MARGIN,
            'margin_bottom' => 0,
            'margin_header' => 0,
            'margin_footer' => 0,
            'tempDir' => $tempDir,
            'autoPageBreak' => false,
        ]);

        $mpdf->SetTitle('Bordereau de livraison');
        $mpdf->SetAuthor(config('shop.name'));

        return $mpdf;
    }
}
