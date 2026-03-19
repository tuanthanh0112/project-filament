<?php

namespace App\Filament\Resources\BrandProductResource\Pages;

use App\Filament\Resources\BrandProductResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBrandProduct extends CreateRecord
{
    protected static string $resource = BrandProductResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
