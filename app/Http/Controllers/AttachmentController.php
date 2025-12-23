<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function destroy($id)
    {
        $attachment = Attachment::findOrFail($id);

        // Delete file from storage
        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        // Get note id for redirect
        $noteId = $attachment->note_id;

        // Delete DB record
        $attachment->delete();

        return redirect()
            ->route('notes.edit', $noteId)
            ->with('success', 'Attachment deleted successfully.');
    }
    

        public function download($id)
        {
            $attachment = Attachment::findOrFail($id);

            // Check if file exists
            if (!Storage::disk('public')->exists($attachment->file_path)) {
                abort(404, 'File not found.');
            }

            return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
        }
}
