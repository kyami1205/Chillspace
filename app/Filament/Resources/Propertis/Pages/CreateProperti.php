<?php

namespace App\Filament\Resources\Propertis\Pages;

use App\Filament\Resources\Propertis\PropertiResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProperti extends CreateRecord
{
    protected static string $resource = PropertiResource::class;

    public function getMaxContentWidth(): ?string
    {
        return 'full';
    }
}
