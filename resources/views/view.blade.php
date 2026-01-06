@extends('layout')

@section('content')
<h3>View PDF</h3>

<div class="mb-3">
    <strong>Category:</strong> {{ $file->category }} <br>
    <strong>Title:</strong> {{ $file->title }} <br>
    <strong>Uploaded At:</strong> {{ $file->created_at->format('d-m-Y H:i') }}
</div>

<!-- Embed PDF -->
<iframe src="{{ asset('storage/' . $file->file_path) }}" 
        style="width:100%; height:600px;" frameborder="0"></iframe>

<!-- Back Button -->
<a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">Back to Dashboard</a>
@endsection
