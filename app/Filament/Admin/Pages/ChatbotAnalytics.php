<?php

namespace App\Filament\Admin\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChatbotAnalytics extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'System';

    protected static string $view = 'filament.admin.chatbot-analytics';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasRole('admin');
    }

    /** Return the most frequently asked prompts recorded by the assistant. */
    public function top()
    {
        if (! Schema::hasTable('ai_logs') || ! Schema::hasColumn('ai_logs', 'prompt')) {
            return collect();
        }

        return DB::table('ai_logs')
            ->whereNotNull('prompt')
            ->where('prompt', '<>', '')
            ->select('prompt', DB::raw('COUNT(*) as c'))
            ->groupBy('prompt')
            ->orderByDesc('c')
            ->limit(10)
            ->get();
    }

    /**
     * Show questions that did not match a known local intent.
     * The actual ai_logs schema stores `intent`; it has no `feature` or
     * `answered` columns.
     */
    public function unanswered()
    {
        if (! Schema::hasTable('ai_logs') || ! Schema::hasColumn('ai_logs', 'intent') || ! Schema::hasColumn('ai_logs', 'prompt')) {
            return collect();
        }

        return DB::table('ai_logs')
            ->where('intent', 'unknown')
            ->whereNotNull('prompt')
            ->where('prompt', '<>', '')
            ->select('prompt', DB::raw('COUNT(*) as c'))
            ->groupBy('prompt')
            ->orderByDesc('c')
            ->limit(10)
            ->get();
    }
}
