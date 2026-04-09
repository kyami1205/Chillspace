<?php

use App\Filament\Resources\Propertis\PropertiResource;
use Filament\Facades\Filament;

// Mock request context if needed, usually Artisan command has no request context
// but Filament needs to know the current panel.
// We might need to force the panel.

echo "Checking PropertiResource URL...\n";

try {
    $url = PropertiResource::getUrl('index', panel: 'admin');
    echo "URL for index: " . $url . "\n";
} catch (\Exception $e) {
    echo "Error generating URL: " . $e->getMessage() . "\n";
}

try {
    $slug = PropertiResource::getSlug();
    echo "Slug: " . $slug . "\n";
} catch (\Exception $e) {
    echo "Error getting slug: " . $e->getMessage() . "\n";
}
