<?php

namespace App\Filament\Resources;

use App\Filament\Exports\UserExporter;
use App\Filament\Imports\UserImporter;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Faker\Core\Color;
use Filament\Actions\Exports\Models\Export;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Tables\Actions\ActionGroup;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\ImportAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form

            ->schema([
                Section::make()
                ->columns([
                    'sm' => 1,
                    'xl' => 2,
                    '2xl' => 2,
                ])
                ->schema([
                    TextInput::make('name')
                    ->label('Name')
                    ->placeholder('user name')
                    ->required(),

                TextInput::make('email')
                    ->label('email')
                    ->email()
                    ->placeholder('user email')
                    ->unique('users', 'email', ignoreRecord:true)
                    ->validationMessages([
                        'unique' => 'Email already exists',
                    ])
                    ->required(),

                TextInput::make('password')
                    ->password()
                    ->label('password')
                    ->placeholder('user password')
                    ->required()
                    ->revealable()
                    ->regex(8)
                    ->regex('/[a-z]/')
                    ->regex('/[A-Z]/')
                    ->regex('/[0-9]/')
                    ->regex('/[@$!*?&]/')
                    ->helperText('Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, one number, and one special character.'),
                Select::make('roles')
                    ->label('Role')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload(),
                Toggle::make('active')->inline(),
                ])
                //

            ],

        );
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->sortable(),
                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Role')
                    ->sortable(),
                Tables\Columns\IconColumn::make('active')->label('active')
                    ->toggleable()
                    ->boolean()


            ])
            ->headerActions([
                // Tables\Actions\ImportAction::make()->importer(UserImporter::class)->Color('info'),
                Tables\Actions\ExportAction::make()->exporter(UserExporter::class)->color('info'),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\EditAction::make()->color('info'),
                ]),
                // Action::make('changePassword')
                // ->label('Change Password')
                // ->action(function (User $record){
                //     $token = Password::createToken($record);
                //     return redirect()->route('password.reset', ['user' => $record, 'token' => $token]);
                // })->icon('heroicon-o-lock-closed')->color('primary'),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
