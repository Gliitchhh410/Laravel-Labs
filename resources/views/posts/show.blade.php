@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('posts.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Back to Posts</a>
    <a href="{{ route('posts.edit', $post->id) }}" class="inline-block px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">Edit Post</a>
</div>

<article class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm transition hover:shadow-lg sm:p-6">
  <h3 class="mt-0.5 text-lg font-medium text-gray-900">
    {{ $post->title }}
  </h3>

  <p class="mt-3 text-sm text-gray-500">
    Creator: <span class="font-medium text-gray-700">{{ $post->user?->name ?? 'N/A' }}</span>
  </p>

  <p class="mt-1 text-sm text-gray-500">
    Created At: <span class="font-medium text-gray-700">{{ $post->created_at?->format('M d, Y h:i A') }}</span>
  </p>

  <p class="mt-2 text-sm/relaxed text-gray-500 whitespace-pre-wrap">{{ $post->description }}</p>
</article>
@endsection
