<?php

namespace App\Filament\Resources\Categories\RelationManagers;

use App\Models\Task;
use App\Models\UserTask;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\CreateAction;
use Filament\Tables\Filters\Filter;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms;
use Illuminate\Support\Facades\Auth;

class TasksRelationManager extends RelationManager
{
    protected static string $relationship = 'tasks';
    protected static ?string $recordTitleAttribute = 'title';

    // ⬇️ v4: Schema, bukan Form
    public function form(Schema $schema): Schema
    {
        $isLocked = fn(?Task $record) => $record?->isTaken() === true;

        return $schema->schema([
            Forms\Components\TextInput::make('title')
                ->label('Judul')
                ->required()
                ->maxLength(255)
                ->disabled($isLocked),

            Forms\Components\TextInput::make('vcf_data')
                ->label('VCF (path/teks/URL)')
                ->maxLength(2048)
                ->disabled($isLocked),

            Forms\Components\Textarea::make('description')
                ->label('Deskripsi')
                ->rows(3)
                ->disabled($isLocked),

            Forms\Components\TextInput::make('whatsapp_group_link')
                ->label('Link WA Group')
                ->url()
                ->maxLength(2048)
                ->disabled($isLocked),

            Forms\Components\Select::make('difficulty_level')
                ->label('Tingkat Kesulitan')
                ->options(Task::DIFFICULTIES)
                ->required()
                ->disabled($isLocked),

            Forms\Components\DateTimePicker::make('expired_at')
                ->label('Expired At')
                ->seconds(false)
                ->native(false)
                ->disabled($isLocked),

            Forms\Components\Toggle::make('is_expired')
                ->label('Tandai expired')
                ->inline(false)
                ->disabled($isLocked),

            Forms\Components\TextInput::make('priority_order')
                ->label('Urutan Prioritas')
                ->numeric()
                ->default(0)
                ->disabled($isLocked),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('priority_order')
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->wrap(),
                Tables\Columns\TextColumn::make('difficulty_level')
                    ->label('Kesulitan')
                    ->badge()
                    ->formatStateUsing(fn($state) => Task::DIFFICULTIES[$state] ?? $state)
                    ->color(fn(Task $r) => $r->getDifficultyBadgeColorAttribute()),
                Tables\Columns\IconColumn::make('is_expired')->label('Expired?')->boolean(),
                Tables\Columns\TextColumn::make('expired_at')->label('Expired At')->dateTime('d M Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('priority_order')->label('Prioritas')->sortable(),
                Tables\Columns\TextColumn::make('activeUserTask.count')->label('Active Taken')->counts('activeUserTask'),
            ])
            ->filters([
                Tables\Filters\Filter::make('available')->label('Hanya Available')->query(fn(Builder $q) => $q->available()),
                Tables\Filters\TernaryFilter::make('expired')->label('Status Expired')->trueLabel('Sudah')->falseLabel('Belum')
                    ->queries(
                        true: fn(Builder $q) => $q->expired(),
                        false: fn(Builder $q) => $q->active(),
                        blank: fn(Builder $q) => $q
                    ),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Task')
                    ->mutateFormDataUsing(function (array $data): array {
                        // Pastikan admin_id selalu terisi dengan user yang sedang login
                        $currentUserId = Auth::id();

                        if (!$currentUserId) {
                            // Jika tidak ada user yang login, ambil admin pertama dari database
                            $adminUser = \App\Models\User::whereIn('role', ['admin', 'superadmin'])->first();
                            $currentUserId = $adminUser?->id ?? 1;
                        }

                        $data['admin_id'] = $currentUserId;
                        $data['expired_at'] = $data['expired_at'] ?? now()->addDays(3);
                        return $data;
                    })
                    ->after(fn() => $this->js('window.location.reload()')),
            ])
            ->actions([
                EditAction::make()
                    ->visible(fn(Task $r) => $r->canBeEdited())
                    ->mutateFormDataUsing(function (array $data): array {
                        // Pastikan admin_id tetap terisi saat edit
                        if (!isset($data['admin_id']) || !$data['admin_id']) {
                            $currentUserId = Auth::id();

                            if (!$currentUserId) {
                                $adminUser = \App\Models\User::whereIn('role', ['admin', 'superadmin'])->first();
                                $currentUserId = $adminUser?->id ?? 1;
                            }

                            $data['admin_id'] = $currentUserId;
                        }
                        return $data;
                    }),
                DeleteAction::make()->requiresConfirmation()->visible(fn(Task $r) => !$r->isTaken()),
            ])
            ->bulkActions([
                DeleteBulkAction::make()
                    ->visible(fn($records) => collect($records)->every(fn(Task $t) => !$t->isTaken())),
            ]);
    }
}
