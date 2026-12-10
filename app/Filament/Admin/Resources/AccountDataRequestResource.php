<?php

namespace App\Filament\Admin\Resources;

use App\Models\AccountDataRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class AccountDataRequestResource extends AdminResource
{
    protected static ?string $model = AccountDataRequest::class;
    protected static ?string $navigationGroup = 'System';
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $modelLabel = 'privacy request';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Placeholder::make('account')->content(fn (AccountDataRequest $record) => $record->user?->name ?? 'Unknown account'),
            Forms\Components\Select::make('request_type')->options(['access' => 'Data access', 'correction' => 'Data correction', 'anonymization' => 'Account anonymization'])->disabled(),
            Forms\Components\Textarea::make('details')->disabled(),
            Forms\Components\Select::make('status')->options(['pending' => 'Pending', 'processing' => 'Processing', 'completed' => 'Completed', 'rejected' => 'Rejected'])->required(),
        ]);
    }

    public static function table(Table $table): Table
{
    return $table->modifyQueryUsing(
        fn (Builder $query) => $query->with('user')
    )
        ->columns([
            Tables\Columns\TextColumn::make('user.name')
                ->label('Account')
                ->searchable(),

            Tables\Columns\TextColumn::make('request_type')
                ->badge(),

            Tables\Columns\TextColumn::make('status')
                ->badge(),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pending' => 'Pending',
                    'processing' => 'Processing',
                    'completed' => 'Completed',
                    'rejected' => 'Rejected',
                ]),
        ])
        ->actions([
            Tables\Actions\Action::make('updateStatus')
                ->label('Update status')
                ->form([
                    Forms\Components\Select::make('status')
                        ->options([
                            'pending' => 'Pending',
                            'processing' => 'Processing',
                            'completed' => 'Completed',
                            'rejected' => 'Rejected',
                        ])
                        ->required(),
                ])
                ->fillForm(fn (AccountDataRequest $record) => [
                    'status' => $record->status,
                ])
                ->action(function (AccountDataRequest $record, array $data) {
                    $record->update([
                        'status' => $data['status'],
                        'handled_by' => auth()->id(),
                        'handled_at' => in_array(
                            $data['status'],
                            ['completed', 'rejected'],
                            true
                        ) ? now() : null,
                    ]);
                }),
        ]);
}

    public static function canViewAny(): bool { return (bool) auth()->user()?->isAdmin(); }
    public static function canView(Model $record): bool { return static::canViewAny(); }
    public static function canCreate(): bool { return false; }
    public static function canDelete(Model $record): bool { return false; }
    public static function canDeleteAny(): bool { return false; }
    public static function getPages(): array { return ['index' => AccountDataRequestResource\Pages\ListAccountDataRequests::route('/')]; }
}
