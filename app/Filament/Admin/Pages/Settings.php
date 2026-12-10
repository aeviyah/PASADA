<?php

namespace App\Filament\Admin\Pages;

use App\Models\SystemSetting;
use App\Support\Audit;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class Settings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationGroup = 'System';

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.admin.settings';

    public ?array $data = [];

    public static function shouldRegisterNavigation(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backup')
                ->label(__('pasada.backup'))
                ->icon('heroicon-o-arrow-down-tray')
                ->url(route('backup.download'), shouldOpenInNewTab: false),
        ];
    }

    public function mount(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $values = [];
        foreach (array_keys(SystemSetting::DEFAULTS) as $key) {
            $values[$key] = SystemSetting::get($key);
        }

        $this->form->fill($values);
    }

    public function form(Form $form): Form
    {
        $minutes = fn (string $name) => TextInput::make($name)->integer()->minValue(0)->maxValue(1440)->required();
        $money = fn (string $name) => TextInput::make($name)->numeric()->prefix('₱')->minValue(0)->maxValue(99999)->required();

        return $form->schema([
            TextInput::make('company_name')->required()->maxLength(120),
            TextInput::make('print_footer')->required()->maxLength(160),
            $minutes('booking_cutoff_minutes'),
            $minutes('cancel_window_minutes'),
            $money('earning_per_trip'),
            $money('earning_per_rider'),
        ])->columns(2)->statePath('data');
    }

    public function save(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        foreach ($this->form->getState() as $key => $value) {
            SystemSetting::put($key, (string) $value);
        }

        Audit::log('settings.updated');
        Notification::make()->title('Settings saved')->success()->send();
    }
}
