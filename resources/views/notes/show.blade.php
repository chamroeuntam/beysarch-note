@extends('layouts.app')

@section('content')
<section class="widget-card mb-4 shadow p-3 p-sm-4 bg-white">

    <!-- Note Title + Edit Button -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="h5 fw-bold mb-0">{{ $note->title }}</h2>
        <a href="{{ route('notes.edit', $note->id) }}" class="btn btnInput">Edit</a>
    </div>

    <!-- Note Content (Preserve Newlines) -->
    <p class="text-secondary mb-3" style="white-space: pre-line;">{{ $note->content }}</p>

    <!-- Attachments -->
    @if($note->attachments->count())
        <h6 class="fw-semibold mb-2">Attachments</h6>
        <div class="d-flex flex-column gap-3">
            @foreach($note->attachments as $attachment)
                <div class="border rounded p-2 d-flex flex-column flex-sm-row align-items-start gap-3">

                    <!-- File Preview (clickable) -->
                    <div class="me-2">
                        <a href="javascript:void(0)" onclick="openAttachmentModal(
                            '{{ asset('storage/'.$attachment->file_path) }}',
                            '{{ $attachment->file_type }}',
                            '{{ $attachment->file_name }}'
                        )">
                            @switch($attachment->file_type)
                                @case('png') @case('jpg') @case('jpeg')
                                    <img src="{{ asset('storage/'.$attachment->file_path) }}" alt="{{ $attachment->file_name }}" class="rounded" style="width:100px; height:100px; object-fit:cover;">
                                    @break
                                @case('pdf')
                                    <img src="https://cdn-icons-png.flaticon.com/512/337/337946.png" alt="PDF" class="rounded" style="width:100px; height:100px;">
                                    @break
                                @case('mp4')
                                    <img src="https://cdn-icons-png.flaticon.com/512/727/727245.png" alt="Video" class="rounded" style="width:100px; height:100px;">
                                    @break
                                @case('mp3')
                                    <img src="https://cdn-icons-png.flaticon.com/512/727/727240.png" alt="Audio" class="rounded" style="width:100px; height:100px;">
                                    @break
                                @default
                                    <img src="https://cdn-icons-png.flaticon.com/512/833/833524.png" class="rounded" style="width:100px; height:100px;" alt="file">
                            @endswitch
                        </a>
                    </div>

                    <!-- File Name + Download -->
                    <div class="d-flex flex-column flex-grow-1">
                       <span class="fw-semibold text-truncate d-none d-sm-inline" style="max-width: 80%;">
                            {{ $attachment->file_name }}
                        </span>
                        <span class="fw-semibold text-truncate d-inline d-sm-none" style="max-width: 80%;">
                            {{ \Illuminate\Support\Str::limit($attachment->file_name, 40) }}
                        </span>
                        <a href="{{ route('attachments.download', $attachment->id) }}" class="btn me-3 align-self-center btnInput text-center mt-1">
                            Download
                        </a>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <p class="text-danger">No attachments found for this note.</p>
    @endif

    <!-- Note Status -->
    <div class="mt-3">
        <span class="badge {{ $note->is_active ? 'bg-success' : 'bg-secondary' }}">
            {{ $note->is_active ? 'Active' : 'Inactive' }}
        </span>
        <small class="text-light ms-2">Created: {{ $note->created_at->format('Y-m-d') }}</small>
    </div>

</section>

<!-- Modern Attachment Preview Modal -->
<div class="modal fade" id="attachmentModal" tabindex="-1" aria-labelledby="attachmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" id="draggableModal">
    <div class="modal-content border-0 shadow-lg resizable">
      <div class="modal-header bg-light border-bottom-0 cursor-move">
        <h5 class="modal-title" id="attachmentModalLabel">Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center" id="attachmentContent" style="max-height:70vh; overflow-y:auto; overflow-x:hidden; padding:0;">
      </div>
      <div class="modal-footer justify-content-center bg-light border-top-0">
        <a href="#" id="downloadAttachment" class="btn btn-primary" download>Download</a>
      </div>
    </div>
  </div>
</div>

<style>
/* Make modal appear above header and sidebar */
#attachmentModal {
    z-index: 9999 !important;
}
.modal-backdrop.show {
    z-index: 9998 !important;
}

/* Fix video/audio scroll conflict */
#attachmentContent video,
#attachmentContent audio {
    display: block;
    max-width: 100%;
    margin: 0 auto;
    pointer-events: auto;
}
#attachmentContent {
    overscroll-behavior: contain;
}

/* Draggable modal */
#draggableModal {
    position: absolute;
    top: 100px;
    left: 100px;
}

/* Cursor for moving */
.cursor-move {
    cursor: move;
}

/* Resizable modal */
.resizable {
    resize: both;
    overflow: auto;
    max-width: 95vw;
    max-height: 90vh;
    min-width: 300px;
    min-height: 200px;
}
</style>

<script>
function openAttachmentModal(fileUrl, fileType, fileName) {
    const content = document.getElementById('attachmentContent');
    const modalTitle = document.getElementById('attachmentModalLabel');
    const downloadBtn = document.getElementById('downloadAttachment');

    // Truncate title if longer than 30 characters
    const maxLength = 30;
    let displayName = fileName;
    if(fileName.length > maxLength){
        displayName = fileName.substring(0, maxLength) + '...';
    }
    modalTitle.textContent = displayName;

    let html = '';
    switch(fileType){
        case 'png':
        case 'jpg':
        case 'jpeg':
            html = `<img src="${fileUrl}" alt="${fileName}" class="img-fluid" style="max-height:500px; object-fit:contain;">`;
            break;
        case 'pdf':
            html = `<iframe src="${fileUrl}" style="width:100%; height:600px;" frameborder="0"></iframe>`;
            break;
        case 'mp4':
            html = `<video controls style="width:100%; max-height:500px;">
                        <source src="${fileUrl}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>`;
            break;
        case 'mp3':
        case 'm4a':
            html = `<audio controls style="width:100%;">
                        <source src="${fileUrl}" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>`;
            break;
        default:
            html = `<p class="text-muted">Cannot preview this file type.</p>`;
    }

    content.innerHTML = html;

    downloadBtn.href = fileUrl;
    downloadBtn.setAttribute('download', fileName);

    const modal = new bootstrap.Modal(document.getElementById('attachmentModal'));
    modal.show();

    document.getElementById('attachmentModal').addEventListener('hidden.bs.modal', function () {
        const videos = document.querySelectorAll('#attachmentModal video');
        videos.forEach(video => {
            video.pause();
            video.currentTime = 0;
        });

        const audios = document.querySelectorAll('#attachmentModal audio');
        audios.forEach(audio => {
            audio.pause();
            audio.currentTime = 0;
        });

        document.getElementById('attachmentContent').innerHTML = '';
    });
}

// Drag modal
(function() {
    const modal = document.getElementById('draggableModal');
    const header = modal.querySelector('.modal-header');
    let isDragging = false, offsetX = 0, offsetY = 0;

    header.addEventListener('mousedown', function(e) {
        isDragging = true;
        offsetX = e.clientX - modal.offsetLeft;
        offsetY = e.clientY - modal.offsetTop;
        document.body.style.userSelect = 'none';
    });

    document.addEventListener('mousemove', function(e) {
        if (isDragging) {
            modal.style.left = (e.clientX - offsetX) + 'px';
            modal.style.top = (e.clientY - offsetY) + 'px';
        }
    });

    document.addEventListener('mouseup', function() {
        isDragging = false;
        document.body.style.userSelect = '';
    });
})();

// Prevent modal scroll while dragging media controls
document.addEventListener('mousedown', function(e) {
    if (e.target.closest('video') || e.target.closest('audio')) {
        document.getElementById('attachmentContent').style.overflowY = 'hidden';
    }
});
document.addEventListener('mouseup', function() {
    document.getElementById('attachmentContent').style.overflowY = 'auto';
});
</script>
@endsection
