@extends('layouts.app')


@section('content')
<div class='flex justify-between items-center mb-6'>
    <h1 class='text-3xl font-bold text-gray-800'>Posts</h1>
    <a href="{{route('posts.create')}}" class='bg-transparent border-2 border-blue-400 hover:bg-blue-400 shadow-md px-4 py-2 transition-colors text-grey-800'>
        Create Post
    </a>
</div>

@if (session('success'))
    <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-2 text-green-700">
        {{ session('success') }}
    </div>
@endif


<div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="py-3 px-4 font-semibold text-gray-700">ID</th>
                <th class="py-3 px-4 font-semibold text-gray-700">Title</th>
                <th class="py-3 px-4 font-semibold text-gray-700">Creator</th>
                <th class="py-3 px-4 font-semibold text-gray-700">Created At</th>
                <th class="py-3 px-4 font-semibold text-gray-700">Status</th>
                <th class="py-3 px-4 font-semibold text-gray-700 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
            <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors">
                <td class="py-3 px-4 text-gray-600">{{ $post->id }}</td>
                <td class="py-3 px-4 text-gray-800 font-medium">{{ $post->title }}</td>
                <td class="py-3 px-4 text-gray-600">{{ $post->user?->name ?? 'N/A' }}</td>
                <td class="py-3 px-4 text-gray-600">{{ $post->created_at?->format('M d, Y h:i A') }}</td>
                <td class="py-3 px-4 text-gray-600">{{ $post->trashed() ? 'Deleted' : 'Active' }}</td>
                <td class="py-3 px-4 text-right space-x-2">
                    @if($post->trashed())
                        <form action="{{ route('posts.restore', $post->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm bg-green-600 hover:bg-green-700 text-white py-1 px-3 rounded transition-colors">Restore</button>
                        </form>
                    @else
                        <a href="{{ route('posts.show', $post->id) }}" class="text-sm bg-gray-200 hover:bg-gray-300 text-gray-800 py-1 px-3 rounded transition-colors">View</a>
                        <a href="{{ route('posts.edit', $post->id) }}" class="text-sm bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded transition-colors">Edit</a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this post? Yes to confirm, No to cancel.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm bg-red-600 hover:bg-red-700 text-white py-1 px-3 rounded transition-colors">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="py-6 px-4 text-center text-gray-500">No posts found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $posts->links() }}
</div>
@endsection
