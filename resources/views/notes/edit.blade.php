@extends('layouts.app')

@section('content')
<section class="widget-card mb-4 shadow p-3 p-sm-4 ">
  <h2 class="widget-title">Edit Note</h2>

  <!-- =======================
       Update Note Form
  ======================== -->
  <form class="row g-3 " action="{{ route('notes.update', $note->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <!-- Title -->
    <div class="col-12">
      <input type="text" 
             placeholder="Title" 
             class="form-control form-control-sm widget-input" 
             name="title" 
             value="{{ old('title', $note->title) }}" />
    </div>

    <!-- Content -->
    <div class="col-12">
      <textarea placeholder="Your note..." 
                class="form-control form-control-sm widget-input" 
                name="content" 
                rows="5">{{ old('content', $note->content) }}</textarea>
    </div>

    <!-- Active Checkbox -->
    <div class="form-check ms-3">
        <input class="form-check-input" 
               type="checkbox" 
               name="is_active" 
               id="is_active" 
               value="1" 
               {{ $note->is_active ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">Active</label>
    </div>

    <!-- File/Image Upload -->
    <div class="col-12">
      <label class="form-label fw-semibold text-secondary small mb-1">Add new files:</label>
      <input type="file" class="form-control form-control-sm widget-input" name="attachments[]" multiple>
    </div>

    <!-- Save Button -->
    <div class="col-12">
      <button type="submit" class="btn btn-primary w-100 w-sm-auto fw-semibold">Update Note</button>
    </div>
  </form>
</section>

<!-- =======================
     Attachments Section
======================== -->
@if($note->attachments->count())
<section class="widget-card mb-4 shadow p-3 p-sm-4 bg-white">
  <h2 class="widget-title">Current Attachments</h2>
<ul class="list-group small">
  @foreach($note->attachments as $attachment)
    <li class="list-group-item d-flex align-items-center gap-2">
      <!-- File Name (full for desktop, truncated for mobile) -->
      <a class="flex-grow-1 text-truncate d-none d-sm-inline" href="{{ asset('storage/'.$attachment->file_path) }}" target="_blank">
        {{ $attachment->file_name }}
      </a>
      <a class="flex-grow-1 text-truncate d-inline d-sm-none" href="{{ asset('storage/'.$attachment->file_path) }}" target="_blank">
        {{ \Illuminate\Support\Str::limit($attachment->file_name, 40) }}
      </a>
      
      <!-- File Type Badge -->
      <span class="badge bg-secondary ms-2">{{ strtoupper($attachment->file_type) }}</span>

      <!-- Delete Button -->
      <form action="{{ route('attachments.destroy', $attachment->id) }}" 
            method="POST" 
            onsubmit="return confirm('Delete this file?')"
            class="ms-2 mb-0">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
      </form>
    </li>
  @endforeach
</ul>
</section>
@endif
@endsection
