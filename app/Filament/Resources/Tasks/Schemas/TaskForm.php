<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                Select::make('admin_id')
                    ->relationship('admin', 'name')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('vcf_data')
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('whatsapp_group_link')
                    ->required(),
                TextInput::make('difficulty_level')
                    ->required()
                    ->default('easy'),
                DateTimePicker::make('expired_at')
                    ->required(),
                Toggle::make('is_expired')
                    ->required(),
                TextInput::make('priority_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
