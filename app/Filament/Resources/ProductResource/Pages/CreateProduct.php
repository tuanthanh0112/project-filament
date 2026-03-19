<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        $product = $this->record;

        // Create initial stock in record
        $product->stockIns()->create([
            'quantity' => $product->quantity,
            'cost' => $product->price,
            'received_at' => now(),
        ]);
    }
}
