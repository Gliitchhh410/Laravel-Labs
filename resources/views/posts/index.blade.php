<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Posts') }}</h2>
            <a href="{{ route('posts.create') }}" class="rounded bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Post</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 font-semibold text-gray-700">ID</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700">Title</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700">User Name</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700">Image</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700">Created At</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700">Status</th>
                                    <th class="px-4 py-3 font-semibold text-gray-700 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($posts as $post)
                                    <tr>
                                        <td class="px-4 py-3">{{ $post->id }}</td>
                                        <td class="px-4 py-3 font-medium">{{ $post->title }}</td>
                                        <td class="px-4 py-3">{{ $post->user?->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3">
                                            @if ($post->image)
                                                <img src="{{ asset('storage/' . $post->image) }}" alt="Post image" class="h-12 w-12 rounded object-cover">
                                            @else
                                                <span class="text-xs text-gray-500">No image</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">{{ $post->created_at?->format('M d, Y h:i A') }}</td>
                                        <td class="px-4 py-3">{{ $post->trashed() ? 'Deleted' : 'Active' }}</td>
                                        <td class="px-4 py-3 text-right space-x-2">
                                            @if ($post->trashed())
                                                <form action="{{ route('posts.restore', $post->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="rounded bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">Restore</button>
                                                </form>
                                            @else
                                                <a href="{{ route('posts.show', $post->id) }}" class="rounded bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-800 hover:bg-gray-300">View</a>
                                                <a href="{{ route('posts.edit', $post->id) }}" class="rounded bg-yellow-500 px-3 py-1 text-xs font-semibold text-white hover:bg-yellow-600">Edit</a>
                                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this post?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700">Delete</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">No posts found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
