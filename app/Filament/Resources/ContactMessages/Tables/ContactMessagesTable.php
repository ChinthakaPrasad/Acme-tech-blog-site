<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordClasses(fn (ContactMessage $r) => $r->read_at ? null : 'font-semibold')
            ->columns([
                IconColumn::make('read_at')->label('Read')->boolean()->state(fn (ContactMessage $r) => (bool) $r->read_at),
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('subject')->limit(40),
                TextColumn::make('message')->limit(60),
                TextColumn::make('created_at')->since()->sortable(),
            ])
            ->recordActions([
                EditAction::make()->label('Open')->after(fn (ContactMessage $r) => $r->update(['read_at' => $r->read_at ?? now()])),
                Action::make('toggleRead')->label('Mark read')->icon('heroicon-o-check')
                    ->visible(fn (ContactMessage $r) => ! $r->read_at)
                    ->action(fn (ContactMessage $r) => $r->update(['read_at' => now()])),
                Action::make('reply')->icon('heroicon-o-envelope')
                    ->url(fn (ContactMessage $r) => 'mailto:'.$r->email.'?subject='.rawurlencode('Re: '.($r->subject ?: 'Your message'))),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
