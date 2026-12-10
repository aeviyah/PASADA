<?php

namespace App\Filament\Driver\Pages;

use App\Models\Trolley;
use App\Models\TrolleyPhoto;
use App\Services\AppearanceService;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Storage;

class SkitCustomizer extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';
    protected static ?string $navigationGroup = 'Fleet';
    protected static ?string $title = 'My Skit Look';
    protected static string $view = 'filament.driver.customizer';

    public ?array $data = [];

    public function mount(): void
    {
        $trolley = $this->trolley();
        $this->form->fill(['photos' => []]);
    }

    public function trolley(): ?Trolley
    {
        $profile = auth()->user()?->driverProfile;
        return $profile ? Trolley::query()->where('driver_id', $profile->id)->first() : null;
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\FileUpload::make('photos')->image()->multiple()->maxFiles(4)->maxSize(2048)->disk('local')->directory('private/trolley-photos')->visibility('private')->helperText('Optional: up to four JPG, PNG or WebP photos, maximum 2 MB each.'),
        ])->columns(2)->statePath('data');
    }

    /** The editor lives on "My Skit"; this duplicate entry stays out of the menu. */
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public function versions()
    {
        return $this->trolley()?->appearances()->latest('version')->limit(5)->get() ?? collect();
    }

    public function look(): array
    {
        $trolley = $this->trolley();

        return $trolley ? $trolley->look() : AppearanceService::DEFAULTS;
    }

    /** Called by the visual editor: saves a draft or sends the look to the admin, plus any photos picked below. */
    public function submitLook(array $config, bool $send = true): bool
    {
        $trolley = $this->trolley();
        if (! $trolley) {
            Notification::make()->title('No skit is assigned to you')->danger()->send();

            return false;
        }

        try {
            $paths = $this->form->getState()['photos'] ?? [];
            $appearance = app(AppearanceService::class)->save($trolley, $config, auth()->user(), $send);
            foreach (array_slice($paths, 0, 4) as $path) {
                TrolleyPhoto::create([
                    'trolley_id' => $trolley->id,
                    'uploaded_by' => auth()->id(),
                    'path' => $path,
                    'mime_type' => Storage::disk('local')->mimeType($path) ?: 'application/octet-stream',
                    'size_bytes' => Storage::disk('local')->size($path),
                    'is_approved' => false,
                ]);
            }
            $this->form->fill(['photos' => []]);
            Notification::make()->title($send ? 'Submitted for admin approval' : 'Draft saved')->body('Version '.$appearance->version)->success()->send();

            return true;
        } catch (\Throwable $e) {
            Notification::make()->title('Could not save skit appearance')->body($e->getMessage())->danger()->send();

            return false;
        }
    }
}
