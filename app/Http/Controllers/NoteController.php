<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    // Display list of notes
   public function index(Request $request)
    {
        if(session()->has('language')) {
            \App::setLocale(session('language'));
        } else {
            \App::setLocale('en'); // default
        }
        $query = Note::with('attachments');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%");
            });
    }

    // Always show only active notes unless a status filter is set
    if ($request->filled('status')) {
        $query->where('is_active', $request->status === 'active' ? 1 : 0);
    } else {
        $query->where('is_active', 1); // Only active notes by default
    }

    $notes = $query->orderByDesc('created_at')->paginate(10)->appends($request->query());

    return view('notes.index', compact('notes'));
    }

    // Show create note form
    public function create()
    {
        return view('notes.create');
    }

    // Store a new note
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'is_active' => 'required|boolean',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpeg,png,jpg,mp3,mp4,m4a,mov|max:102400'
        ]);

        $note = Note::create($validated);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('attachments', 'public');
                    Attachment::create([
                        'note_id' => $note->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => strtolower($file->getClientOriginalExtension()),
                    ]);
                }
            }
        }

        return redirect()->route('notes.index')->with('success', 'Note created successfully.');
    }

    // Show a single note
    public function show(Request $request, $id)
    {
    $note = Note::with('attachments')->findOrFail($id);

    // Get status filter from query (?status=active or ?status=inactive)
    $status = $request->query('status'); // null, 'active', or 'inactive'

    if ($status) {
        $isActive = ($status === 'active');
        // If note's status does not match the filter, redirect
        if ((bool)$note->is_active !== $isActive) {
            return redirect()->route('notes.index')->with('error', 'Note not found for this filter.');
        }
    }

    return view('notes.show', compact('note'));
    }

    // Show edit note form
    public function edit($id)
    {
        $note = Note::with('attachments')->findOrFail($id);
        return view('notes.edit', compact('note'));
    }

    // Update an existing note
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpeg,png,jpg,mp3,mp4,m4a,mov|max:102400'
        ]);

        $note = Note::findOrFail($id);
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        $note->update($validated);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('attachments', 'public');
                    Attachment::create([
                        'note_id' => $note->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => strtolower($file->getClientOriginalExtension()),
                    ]);
                }
            }
        }

        return redirect()->route('notes.index')->with('success', 'Note updated successfully.');
    }

    // Delete a note and its attachments
    public function destroy($id)
    {
        $note = Note::with('attachments')->findOrFail($id);

        foreach ($note->attachments as $attachment) {
            if (Storage::disk('public')->exists($attachment->file_path)) {
                Storage::disk('public')->delete($attachment->file_path);
            }
            $attachment->delete();
        }

        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Note deleted successfully.');
    }

    // Toggle note active status
    public function toggle($id)
    {
        $note = Note::findOrFail($id);
        $note->is_active = !$note->is_active;
        $note->save();

        return redirect()->route('notes.index')->with('success', 'Note status toggled successfully.');
    }

    // Download attachment
    public function downloadAttachment($id)
    {
        $attachment = Attachment::findOrFail($id);

        if (Storage::disk('public')->exists($attachment->file_path)) {
            return response()->download(storage_path("app/public/{$attachment->file_path}"), $attachment->file_name);
        }

        return redirect()->back()->with('error', 'File not found.');
    }
}
