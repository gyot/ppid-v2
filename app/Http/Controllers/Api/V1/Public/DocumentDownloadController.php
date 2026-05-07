<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Enums\PublicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class DocumentDownloadController extends Controller
{
    public function show(Document $document): RedirectResponse
    {
        abort_unless($document->status === PublicationStatus::Published, 404);
        abort_unless($document->file, 404);

        $document->increment('downloads_count');

        return redirect(Storage::disk($document->file->disk)->url($document->file->path));
    }
}
