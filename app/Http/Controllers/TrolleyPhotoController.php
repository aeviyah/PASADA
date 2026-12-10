<?php

namespace App\Http\Controllers;

use App\Models\TrolleyPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrolleyPhotoController extends Controller
{
    public function __invoke(Request $request, TrolleyPhoto $photo)
    {
        $user = $request->user();
        abort_unless($user, 401);
        $assignedDriver = $user->driverProfile && $photo->trolley?->driver_id === $user->driverProfile->id;
        abort_unless($photo->is_approved || $user->isAdmin() || $photo->uploaded_by === $user->id || $assignedDriver, 403);
        abort_unless(Storage::disk('local')->exists($photo->path), 404);

        return Storage::disk('local')->response($photo->path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
