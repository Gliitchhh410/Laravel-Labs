<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Post Details') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex items-center justify-between">
                        <a href="{{ route('posts.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Back to Posts</a>
                        <a href="{{ route('posts.edit', $post->id) }}" class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Edit Post</a>
                    </div>

                    <h3 class="text-2xl font-bold text-gray-900">{{ $post->title }}</h3>

                    <p class="mt-3 text-sm text-gray-600">
                        User Name: <span class="font-semibold text-gray-800">{{ $post->user?->name ?? 'N/A' }}</span>
                    </p>

                    <p class="mt-1 text-sm text-gray-600">
                        Created At: <span class="font-semibold text-gray-800">{{ $post->created_at?->format('M d, Y h:i A') }}</span>
                    </p>

                    @if ($post->image)
                        <div class="mt-5">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="Post image" class="max-h-96 w-full rounded-lg object-cover">
                        </div>
                    @endif

                    <p class="mt-5 whitespace-pre-wrap text-gray-700">{{ $post->description }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
