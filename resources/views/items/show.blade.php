@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <h4 class="mb-3">{{ $item->title }}</h4>

        <!-- Include Alert Messages -->
        @include('layouts.alert')

        <div class="row">
            <!-- Image card -->
            <div class="col-md-4 mb-3">
                <div class="card">
                    @if ($item->cover_image)
                        <img src="{{ asset('storage/' . $item->cover_image) }}" class="card-img-top img-fluid"
                            alt="Cover Image">
                    @else
                        <img src="https://via.placeholder.com/400x600?text=No+Cover" class="card-img-top img-fluid"
                            alt="No Cover">
                    @endif
                    <div class="card-body">
                        <p class="card-text text-muted mb-0">Cover Image</p>
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->title }}</h5>

                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item"><strong>Status:</strong> {{ $item->status ?? '-' }}</li>
                            <li class="list-group-item"><strong>Category:</strong> {{ $item->category->name ?? '-' }}</li>
                        </ul>

                        <div class="mb-3">
                            <strong>Description</strong>
                            <p class="mt-2">{{ $item->description ?? '-' }}</p>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('items.index') }}" class="btn btn-sm btn-secondary">Back</a>
                            <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('items.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Apakah anda yakin ?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- optional metadata -->
                <div class="text-muted small">
                    <span>Created:
                        {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->diffForHumans() : '-' }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
