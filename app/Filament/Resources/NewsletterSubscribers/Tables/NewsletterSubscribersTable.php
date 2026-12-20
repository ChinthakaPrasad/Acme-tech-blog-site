<?php

namespace App\Filament\Resources\NewsletterSubscribers\Tables;

use App\Models\NewsletterSubscriber;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class NewsletterSubscribersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('state')->badge()
                    ->state(fn (NewsletterSubscriber $r) => $r->unsubscribed_at ? 'unsubscribed' : ($r->confirmed_at ? 'active' : 'unconfirmed'))
                    ->color(fn (string $state) => match ($state) {
                        'active' => 'success', 'unsubscribed' => 'danger', default => 'warning',
                    }),
                TextColumn::make('created_at')->label('Subscribed')->dateTime('M j, Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('state')->options(['active' => 'Active', 'unconfirmed' => 'Unconfirmed', 'unsubscribed' => 'Unsubscribed'])
                    ->query(fn (Builder $q, array $data) => match ($data['value'] ?? null) {
                        'active' => $q->whereNotNull('confirmed_at')->whereNull('unsubscribed_at'),
                        'unconfirmed' => $q->whereNull('confirmed_at')->whereNull('unsubscribed_at'),
                        'unsubscribed' => $q->whereNotNull('unsubscribed_at'),
                        default => $q,
                    }),
            ])
            ->headerActions([
                \Filament\Actions\Action::make('export')->label('Export active (CSV)')->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        $rows = NewsletterSubscriber::whereNotNull('confirmed_at')->whereNull('unsubscribed_at')->pluck('email');

                        return response()->streamDownload(function () use ($rows) {
                            echo "email\n".$rows->implode("\n")."\n";
                        }, 'subscribers-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
                    }),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('confirm')->label('Mark confirmed')
                        ->action(fn (Collection $records) => $records->each->update(['confirmed_at' => now(), 'unsubscribed_at' => null])),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
