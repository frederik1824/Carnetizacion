<?php

use App\Models\Carnet;

$carnets = Carnet::orderBy('id')->get();
$count = 0;

foreach ($carnets as $carnet) {
    // Format: 0001, 0002, etc. based on ID
    $newCode = str_pad($carnet->id, 4, '0', STR_PAD_LEFT);

    // Only update if different to avoid noise
    if ($carnet->tracking_code !== $newCode) {
        $carnet->tracking_code = $newCode;
        $carnet->saveQuietly(); // Use saveQuietly to avoid triggering observers if any
        $count++;
    }
}

echo "Updated $count carnets to new tracking code format.\n";
