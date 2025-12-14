@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <h4 class="mb-3">Edit Item</h4>

        <!-- Include Alert Messages -->
        @include('layouts.alert')

        <form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $item->title) }}" required>
                @error('title')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="status">Status</label>
                <input type="text" name="status" id="status"
                    class="form-control @error('status') is-invalid @enderror" value="{{ old('status', $item->status) }}"
                    required>
                @error('status')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                    rows="4">{{ old('description', $item->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="cover_image">Cover Image</label>
                <input type="file" name="cover_image" id="cover_image"
                    class="form-control @error('cover_image') is-invalid @enderror">
                @error('cover_image')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror

                @if ($item->cover_image)
                    <div class="mt-3">
                        <div class="card" style="width: 10rem;">
                            <img src="{{ asset('storage/' . $item->cover_image) }}" class="card-img-top" alt="Cover Image">
                        </div>
                        <small class="text-muted d-block mt-2">Current cover</small>
                    </div>
                @endif
            </div>

            <div class="form-group mb-3">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror"
                    required>
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ (string) old('category_id', $item->category_id) === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </form>
    </div>
@endsection
