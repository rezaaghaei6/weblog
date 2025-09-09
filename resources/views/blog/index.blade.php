@extends('layouts.blog')

@section('content')
    <div class="space-y-12">
        @forelse ($posts as $post)
            <article class="space-y-4">
                <h2 class="text-3xl font-bold hover:text-blue-600 transition-colors duration-200">
                    <a href="{{ route('blog.show', $post) }}">
                        {{ $post->title }}
                    </a>
                </h2>
                <div class="text-sm text-gray-500">
                    Published on {{ $post->published_at->format('F j, Y') }} by {{ $post->user->name }}
                </div>
                <div class="prose max-w-none text-gray-600">
                    {{ Str::limit(strip_tags($post->content), 300) }}
                </div>
                <div>
                    <a href="{{ route('blog.show', $post) }}" class="text-blue-500 hover:text-blue-700 font-semibold">
                        Read more &rarr;
                    </a>
                </div>
            </article>
            @if (!$loop->last)
                <hr class="my-12">
            @endif
        @empty
            <div class="text-center py-16">
                <h2 class="text-2xl font-semibold text-gray-700">No posts yet.</h2>
                <p class="text-gray-500">Please check back later!</p>
            </div>
        @endforelse

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>
@endsection
