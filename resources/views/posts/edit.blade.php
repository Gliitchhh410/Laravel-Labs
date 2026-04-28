@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-1 font-medium">
        <span>&larr;</span> Back to Posts
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 md:p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Post #{{ $post->id }}</h2>

    <form action="{{ route('posts.update', $post->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="flex flex-col gap-2">
            <label for="title" class="font-semibold text-gray-700">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required 
                   class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow">
            @error('title')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-2">
            <label for="description" class="font-semibold text-gray-700">Description</label>
            <textarea name="description" id="description" rows="6" required 
                      class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow">{{ old('description', $post->description) }}</textarea>
            @error('description')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-2">
            <label for="user_id" class="font-semibold text-gray-700">Creator</label>
            <select name="user_id" id="user_id" required class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow">
                <option value="">Select creator</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected((int) old('user_id', $post->user_id) === $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
            @error('user_id')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full md:w-auto bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-md shadow-sm transition-colors">
                Update Post
            </button>
        </div>
    </form>
</div>
@endsection 
