@extends('layout')

@section('content')
<h3>Upload a PDF</h3>

<form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Category Selection as Horizontal Radio Buttons -->
    <label class="mb-2">Category</label>
    <div class="mb-3 d-flex gap-3">
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="category" id="circular" value="Circular" required>
            <label class="form-check-label" for="circular">Circular</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="category" id="memorandum" value="Memorandum" required>
            <label class="form-check-label" for="memorandum">Memorandum</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="category" id="tender" value="Tender" required>
            <label class="form-check-label" for="tender">Tender</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="category" id="other" value="Other" required>
            <label class="form-check-label" for="other">Other</label>
        </div>
    </div>

    <!-- PDF Title -->
    <label>Title</label>
    <input type="text" name="title" class="form-control mb-3" required>

    <!-- PDF Upload -->
    <label>Upload PDF (Max 20 MB)</label>
    <input type="file" name="pdf" class="form-control mb-3" required>

    <!-- Submit Button -->
    <button class="btn btn-primary">Upload</button>
</form>

<!-- Back button -->
<a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">Back to Dashboard</a>
@endsection
