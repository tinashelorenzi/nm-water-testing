<?php

namespace App\Filament\Resources\ContactSubmissions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContactSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('water_source'),
                Textarea::make('testing_required')
                    ->columnSpanFull(),
                Toggle::make('urgent')
                    ->required(),
                Textarea::make('additional_info')
                    ->columnSpanFull(),
                TextInput::make('contact_method')
                    ->required()
                    ->default('email'),
                TextInput::make('status')
                    ->required()
                    ->default('new'),
                Textarea::make('admin_notes')
                    ->columnSpanFull(),
            ]);
    }
}
