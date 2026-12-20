<?php

namespace App\Filament\Widgets;

use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BlogStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Published articles', Post::published()->count())
                ->description(Post::where('status', 'draft')->count().' drafts')->icon('heroicon-o-document-text')->color('primary'),
            Stat::make('Total views', number_format((int) Post::sum('view_count')))->icon('heroicon-o-eye')->color('success'),
            Stat::make('Pending comments', Comment::where('status', 'pending')->count())->icon('heroicon-o-chat-bubble-left-right')->color('warning'),
            Stat::make('Subscribers', NewsletterSubscriber::whereNotNull('confirmed_at')->whereNull('unsubscribed_at')->count())
                ->description(NewsletterSubscriber::whereNull('confirmed_at')->count().' unconfirmed')->icon('heroicon-o-envelope')->color('info'),
            Stat::make('Unread messages', ContactMessage::whereNull('read_at')->count())->icon('heroicon-o-inbox')->color('danger'),
        ];
    }
}
