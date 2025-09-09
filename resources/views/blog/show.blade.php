@extends('layouts.blog')

@section('content')
    <article class="space-y-8">
        <header class="space-y-4">
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900">{{ $post->title }}</h1>
            <div class="text-md text-gray-500">
                Published on {{ $post->published_at->format('F j, Y') }} by <span class="font-semibold">{{ $post->user->name }}</span>
            </div>
        </header>

        <div class="prose prose-lg max-w-none">
            {!! $post->content !!}
        </div>

        <div class="mt-12">
            <a href="{{ route('blog.index') }}" class="text-blue-500 hover:text-blue-700 font-semibold">
                &larr; Back to all posts
            </a>
        </div>
    </article>
@endsection
