<?php

namespace App\Filament\Admin\Pages;

use App\Models\Announcement;
use App\Services\DocumentExporter;
use App\Services\InsightsService;
use App\Support\Audit;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class Insights extends Page
{
    protected static ?string $navigationGroup = 'Reports';

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';

    protected static ?string $title = 'Insights and drafts';

    protected static string $view = 'filament.admin.insights';

    public string $draft = '';

    public string $draftTitle = '';

    public static function shouldRegisterNavigation(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function mount(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('write')->label('Write a draft')->icon('heroicon-o-pencil-square')
                ->form([
                    Select::make('type')->options(['advisory' => 'Service advisory', 'delay' => 'Delay notice', 'schedule' => 'Schedule announcement'])->required(),
                    TextInput::make('topic')->required()->maxLength(100),
                    DatePicker::make('date')->required()->default(today()),
                    Textarea::make('notes')->maxLength(500),
                ])
                ->action(function (array $data) {
                    $this->draftTitle = $data['topic'];
                    $this->draft = app(InsightsService::class)->draft($data['type'], $data['topic'], $data['date'], (string) ($data['notes'] ?? ''));
                }),
            Action::make('pdf')->label('Report (PDF)')->icon('heroicon-o-printer')
                ->action(fn () => DocumentExporter::download('pdf', [
                    'title' => 'Insights Report',
                    'headings' => ['Finding'],
                    'rows' => array_map(fn ($line) => [$line], app(InsightsService::class)->summary()),
                ])),
        ];
    }

    public function publish(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->validate(['draftTitle' => 'required|max:120', 'draft' => 'required|max:2000']);
        Announcement::create(['title' => $this->draftTitle, 'body' => $this->draft, 'is_published' => true]);
        Audit::log('announcement.published', $this->draftTitle);
        Notification::make()->title('Published')->success()->send();
        $this->reset('draft', 'draftTitle');
    }

    protected function getViewData(): array
    {
        return ['findings' => app(InsightsService::class)->summary()];
    }
}
