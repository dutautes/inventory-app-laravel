@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <h4 class="mb-3">Items</h4>
        <!-- Include Alert Messages -->
        @include('layouts.alert')

        <a href="{{ route('items.create') }}" class="btn btn-sm btn-primary mb-3">Add Item</a>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            <a href="{{ route('items.show', $item->id) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('items.destroy', $item->id) }}" method="POST" style="display:inline;"
                                onsubmit="return confirm('Apakah anda yakin ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <div class="alert alert-info">
                        data masih kosong.
                    </div>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
