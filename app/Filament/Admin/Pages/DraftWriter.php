<?php

namespace App\Filament\Admin\Pages;

use App\Models\Announcement;
use App\Support\DocumentExporter;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/** AI Draft Writer (admin only): drafts advisories / delay notices / SMS from a topic, date and notes. Admin edits, then publishes. */
class DraftWriter extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $title = 'AI Draft Writer';
    protected static string $view = 'filament.admin.draft';

    public ?array $data = ['kind' => 'advisory'];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->hasRole('admin');
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('kind')->options(['advisory' => 'Service advisory', 'delay' => 'Delay notice', 'schedule' => 'Schedule announcement', 'sms' => 'SMS text'])->required(),
            Forms\Components\TextInput::make('topic')->required()->minLength(2)->maxLength(120),
            Forms\Components\DatePicker::make('date')->rules(['nullable', 'date']),
            Forms\Components\Textarea::make('notes')->maxLength(500)->rows(2)->columnSpanFull(),
            Forms\Components\TextInput::make('title')->minLength(3)->maxLength(160)->columnSpanFull(),
            Forms\Components\Textarea::make('body')->minLength(3)->maxLength(2000)->rows(6)->columnSpanFull(),
        ])->columns(3)->statePath('data');
    }

    public function draft(): void
    {
        $d = $this->form->getState();
        $when = ! empty($d['date']) ? \Illuminate\Support\Carbon::parse($d['date'])->format('F j, Y') : 'today';
        $topic = $d['topic'] ?? 'service update';
        $notes = trim((string) ($d['notes'] ?? ''));
        [$title, $body] = match ($d['kind']) {
            'delay' => ["Delay notice: $topic", "Please be advised that $topic is delayed on $when. $notes We apologize for the inconvenience and thank you for your patience."],
            'schedule' => ["Schedule update: $topic", "Our schedule for $topic on $when has been updated. $notes Please check Available Trips for the latest departures."],
            'sms' => ["SMS", "PASADA: $topic on $when. $notes Thank you."],
            default => ["Service advisory: $topic", "Good day, riders. This is to inform you regarding $topic on $when. $notes Thank you for riding with PASADA."],
        };
        $this->data['title'] = $title;
        $this->data['body'] = trim(preg_replace('/\s+/', ' ', $body));
        \Illuminate\Support\Facades\DB::table('ai_logs')->insert(['user_id' => auth()->id(), 'feature' => 'draft', 'prompt' => mb_substr($topic, 0, 200), 'response' => $this->data['body'], 'engine' => 'local', 'answered' => 1, 'created_at' => now()]);
    }

    public function publish(): void
    {
        $d = $this->form->getState();
        $this->validateDraftContent();
        Announcement::create(['title' => $d['title'], 'body' => $d['body'], 'kind' => $d['kind'] === 'sms' ? 'advisory' : $d['kind'], 'is_published' => true, 'published_at' => now(), 'created_by' => auth()->id()]);
        Notification::make()->title('Published to Announcements')->icon('heroicon-o-megaphone')->send();
    }

    public function export(string $format)
    {
        $d = $this->form->getState();
        $this->validateDraftContent();

        return DocumentExporter::download($format, ['title' => $d['title'] ?? 'Draft', 'headings' => ['Text'], 'rows' => [[$d['body'] ?? '']], 'filename' => 'draft-'.now()->format('Ymd-His')]);
    }

    protected function validateDraftContent(): void
    {
        $this->validate([
            'data.title' => ['required', 'string', 'min:3', 'max:160'],
            'data.body' => ['required', 'string', 'min:3', 'max:2000'],
        ]);
    }
}
