@extends('_layouts.main')

@php
    $page->set('type', 'article');
    $postJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $page->title,
        'description' => $page->description ?? strip_tags($page->getExcerpt(160)),
        'image' => $page->cover_image
            ? $page->baseUrl . $page->cover_image
            : $page->baseUrl . '/assets/images/me.jpg',
        'datePublished' => date('c', $page->date),
        'url' => $page->getUrl(),
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $page->getUrl(),
        ],
        'author' => [
            '@type' => 'Person',
            'name' => $page->author ?? $page->siteAuthor,
            'url' => $page->baseUrl,
        ],
        'publisher' => [
            '@type' => 'Person',
            'name' => $page->siteAuthor,
            'url' => $page->baseUrl,
        ],
    ];
@endphp

@push('head')
    <meta property="article:published_time" content="{{ date('c', $page->date) }}">
    <script type="application/ld+json">{!! json_encode($postJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('body')
    @if ($page->cover_image)
        <img src="{{ $page->cover_image }}" alt="{{ $page->title }} cover image" class="mb-4 rounded-lg">
    @endif

    <h1 class="leading-none mb-2">{{ $page->title }}</h1>

    <p class="text-gray-400 text-lg md:mt-0">{{ $page->author }}  •  {{ date('F j, Y', $page->date) }}</p>

    @if ($page->categories)
        @foreach ($page->categories as $i => $category)
            <a
                href="{{ '/blog/categories/' . $category }}"
                title="View posts in {{ $category }}"
                class="inline-block bg-pre hover:bg-indigo-900 border border-gray-700 leading-loose tracking-wide text-indigo-300 hover:text-white uppercase text-xs font-semibold rounded mr-3 px-3 py-0.5 transition-colors"
            >{{ $category }}</a>
        @endforeach
    @endif

    <div class="border-b border-gray-700/60 mb-10 pb-4" v-pre>
        @yield('content')
    </div>

    @if($page->services->disqus && $page->comments !== false)
        <div class="mb-4 pb-4">
            @include('_components.comments')
        </div>
    @endif

    <nav class="flex justify-between text-sm md:text-base">
        <div>
            @if ($next = $page->getNext())
                <a href="{{ $next->getUrl() }}" title="Older Post: {{ $next->title }}">
                    &LeftArrow; {{ $next->title }}
                </a>
            @endif
        </div>

        <div>
            @if ($previous = $page->getPrevious())
                <a href="{{ $previous->getUrl() }}" title="Newer Post: {{ $previous->title }}">
                    {{ $previous->title }} &RightArrow;
                </a>
            @endif
        </div>
    </nav>
@endsection
