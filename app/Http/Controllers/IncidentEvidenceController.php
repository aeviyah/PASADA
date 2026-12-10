<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IncidentEvidenceController extends Controller
{
    public function __invoke(Request $request, Incident $incident)
    {
        $user = $request->user();
        abort_unless($user && ($user->isStaff() || $incident->driver?->user_id === $user->id), 403);
        abort_unless($incident->evidence_path && Storage::disk('local')->exists($incident->evidence_path), 404);

        return Storage::disk('local')->response($incident->evidence_path, null, [
            'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store',
        ]);
    }
}
