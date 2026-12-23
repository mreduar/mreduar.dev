---
title: Blog
description: The list of blog posts for the site
pagination:
    collection: posts
    perPage: 4
---
@extends('_layouts.main')

@section('body')
    <h1>Blog</h1>

    <hr class="border-b border-gray-700/60 my-6">

    @foreach ($pagination->items as $post)
        @include('_components.post-preview-inline')

        @if ($post != $pagination->items->last())
            <hr class="border-b border-gray-700/60 my-6">
        @endif
    @endforeach

    @if ($pagination->pages->count() > 1)
        <nav class="flex flex-wrap gap-2 text-base my-8" aria-label="Pagination">
            @if ($previous = $pagination->previous)
                <a
                    href="{{ $previous }}"
                    title="Previous Page"
                    class="bg-pre hover:bg-indigo-900/70 border border-gray-700 text-gray-200 hover:text-white rounded px-5 py-3 transition-colors"
                >&LeftArrow;</a>
            @endif

            @foreach ($pagination->pages as $pageNumber => $path)
                <a
                    href="{{ $path }}"
                    title="Go to Page {{ $pageNumber }}"
                    @if ($pagination->currentPage == $pageNumber) aria-current="page" @endif
                    class="rounded px-5 py-3 border transition-colors {{ $pagination->currentPage == $pageNumber ? 'bg-indigo-900 border-indigo-500 text-white hover:text-white' : 'bg-pre hover:bg-indigo-900/70 border-gray-700 text-gray-200 hover:text-white' }}"
                >{{ $pageNumber }}</a>
            @endforeach

            @if ($next = $pagination->next)
                <a
                    href="{{ $next }}"
                    title="Next Page"
                    class="bg-pre hover:bg-indigo-900/70 border border-gray-700 text-gray-200 hover:text-white rounded px-5 py-3 transition-colors"
                >&RightArrow;</a>
            @endif
        </nav>
    @endif
@stop
