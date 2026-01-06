@extends('layout')

@section('content')
<h3>All Uploaded PDFs</h3>

<!-- Category Filters as Horizontal Radio Buttons -->
<form id="categoryForm" class="mb-3 d-flex gap-3">
    @php
        $categories = ['All', 'Circular', 'Memorandum', 'Tender', 'Other'];
    @endphp

    @foreach($categories as $cat)
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" 
                   name="category" id="{{ $cat }}" value="{{ $cat }}" 
                   {{ (isset($category) && $category === $cat) ? 'checked' : (!isset($category) && $cat === 'All' ? 'checked' : '') }}>
            <label class="form-check-label" for="{{ $cat }}">{{ $cat }}</label>
        </div>
    @endforeach
</form>

<!-- Add New PDF Button -->
<a href="{{ route('upload') }}" class="btn btn-success mb-3">Add News</a>

<!-- PDF List -->
@foreach($files as $file)
<div class="d-flex justify-content-between align-items-center 
            border rounded p-2 mb-2 bg-light">

    <strong>{{ $file->category }}</strong>

    <span class="flex-grow-1 mx-3">{{ $file->title }}</span>

    <a href="/view/{{ $file->id }}" class="btn btn-outline-primary btn-sm" target="_blank">
    <i class="bi bi-eye"></i> 
</a>

    <small class="text-muted ms-3">
        {{ $file->created_at->format('d-m-Y H:i') }}
    </small>

</div>
@endforeach

<!-- JavaScript to auto-submit category selection -->
<script>
    const form = document.getElementById('categoryForm');
    form.addEventListener('change', function() {
        const selected = form.querySelector('input[name="category"]:checked').value;
        let url = '{{ route("dashboard", ":category") }}';
        url = url.replace(':category', selected);
        window.location.href = url;
    });
</script>
@endsection
