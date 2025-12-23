@extends('layouts.app')

@section('content')
<section class="widget-card mb-4 shadow p-3 p-sm-4 ">
  <h2 class="widget-title">Create New Note</h2>
  <form class="row g-3" action="{{ route('notes.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
  <input type="hidden" name="is_active" value="1">
    <div class="col-12">
      <input type="text" placeholder="Title" class="form-control form-control-sm widget-input" name="title" />
    </div>
    <div class="col-12">
      <textarea placeholder="Your note..." class="form-control form-control-sm widget-input" name="content" rows="5"></textarea>
    </div>
    <div class="form-check ms-3">
        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
        <label class="form-check-label" for="is_active">Active</label>
    </div>
    <div class="col-12">
      <label class="form-label fw-semibold text-secondary small mb-1">Add new files:</label>
      <input type="file" class="form-control form-control-sm widget-input" name="attachments[]" id="attachments" multiple>
      <ul id="file-list" class="small mt-1"></ul>
    </div>
    <div class="col-12 align-self-center text-center btnInput py-0">
      <button type="submit" class="btn text-center w-100 w-sm-auto fw-semibold">Save Note</button>
    </div>
  </form>

  <script>
  const input = document.getElementById('attachments');
  const fileList = document.getElementById('file-list');

  input.addEventListener('change', () => {
      fileList.innerHTML = ''; // clear previous
      for (let i = 0; i < input.files.length; i++) {
          const li = document.createElement('li');
          li.textContent = input.files[i].name;
          fileList.appendChild(li);
      }
  });
</script>
</section>
@endsection