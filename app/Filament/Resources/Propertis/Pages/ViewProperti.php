<?php

namespace App\Filament\Resources\Propertis\Pages;

use App\Filament\Resources\Propertis\PropertiResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProperti extends ViewRecord
{
    protected static string $resource = PropertiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function getMaxContentWidth(): ?string
    {
        return 'full';
    }


}
