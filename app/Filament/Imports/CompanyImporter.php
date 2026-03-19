<?php

namespace App\Filament\Imports;

use App\Models\Company;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Maatwebsite\Excel\Validators\Failure;

class CompanyImporter extends Importer
{
    protected static ?string $model = Company::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('address')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('city')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('state')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('zip')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('phone')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('email_company')
                ->requiredMapping()
                ->rules(['required', 'email', 'max:255']),
        ];
    }

    public function resolveRecord(): ?Company
    {
        // return Company::firstOrNew([
        //     // Update existing records, matching them by `$this->data['column_name']`
        //     'email' => $this->data['email'],
        // ]);

        return new Company();
    }

    public function model(array $row)
    {
        return new Company([
            'name' => $row[1],
            'address' => $row[2],
            'city' => $row[3],
            'state' => $row[4],
            'zip' => $row[5],
            'phone' => $row[6],
            'email_company' => $row[7],
        ]);
    }

    public function rules(): array
    {
        return [
            '1' => 'required',
            '2' => 'required',
            '3' => 'required',
            '4' => 'required',
            '5' => 'required',
            '6' => 'required',
            '7' => 'required',
        ];
    }

    public function onFailure(Failure $failure)
    {
        foreach ($failure->errors() as $error) {
            session()->flash('error', 'error at row ' . $failure->row() . ': ' . $error);
        }
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your company import has completed and ' . number_format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
