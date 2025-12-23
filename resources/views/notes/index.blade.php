@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
    <h4 class="widget-title">Notes</h4>
    <a href="{{ route('notes.create') }}" class="btn btnInput d-none d-md-inline-block">
        <i class="fas fa-plus"></i> Create Note
    </a>
</div>

@if($notes->isEmpty())
    <p>No notes found.</p>
@else
    <div class="row g-1">
        @foreach($notes as $note)
            <div class="col-12 col-sm-6 col-md-4 ">
                <div class="widget-card card-note shadow-sm h-10">
                    <div class="d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="widget-title mb-0">{{ $note->title }}</h5>
                            <span class="badge {{ $note->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $note->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <p class="card-text text-truncate" style="max-height: 4em; min-height: 1.4em;">{{ $note->content }}</p>
                        <small class=" card-footer mb-2">Created: {{ $note->created_at->format('Y-m-d') }}</small>

                        <div class="mt-auto d-flex flex-wrap gap-1">
                            <a href="{{ route('notes.show', $note->id) }}" class="btn btn-sm btn-info flex-grow-1">View</a>
                            <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-sm btn-warning flex-grow-1">Edit</a>
                            <form action="{{ route('notes.destroy', $note->id) }}" method="POST" class="d-inline flex-grow-1" onsubmit="return confirm('Are you sure you want to delete this note?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $notes->withQueryString()->links() }}
    </div>
@endif
@endsection
