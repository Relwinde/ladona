<?php

return [

    /*
    | Shop identity printed on documents (delivery slips, ...).
    */

    'name' => env('SHOP_NAME', 'La Dona'),

    'phone' => env('SHOP_PHONE', '+226 25 65 95 59'),

    // PNG/JPG only: mpdf renders raster images more reliably than SVG.
    'logo' => public_path('assets/img/logo-rect.png'),

];
