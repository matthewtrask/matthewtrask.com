@extends('_layouts.main')

@section('twitter_card', 'summary_large_image')

@section('meta')
    @if ($page->published === false)
        <meta name="robots" content="noindex, nofollow">
    @endif

    {{-- Article-specific Open Graph --}}
    <meta property="og:type" content="article">
    <meta property="article:published_time" content="{{ date('c', $page->date) }}">
    <meta property="article:author" content="{{ $page->siteAuthor }}">
    @if ($page->categories)
        @foreach ($page->categories as $cat)
            <meta property="article:tag" content="{{ $cat }}">
        @endforeach
    @endif
    <meta property="og:image"        content="{{ $page->baseUrl }}/assets/og/{{ $page->getFilename() }}.png">
    <meta property="og:image:width"  content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:image" content="{{ $page->baseUrl }}/assets/og/{{ $page->getFilename() }}.png">

    {{-- Per-category RSS autodiscovery --}}
    @if ($page->categories)
        @foreach ($page->categories as $cat)
            <link rel="alternate" type="application/rss+xml"
                  title="{{ $page->siteName }} – {{ $cat }}"
                  href="{{ $page->baseUrl }}/feeds/{{ $cat }}.xml">
        @endforeach
    @endif

    {{-- standard.site AT Protocol verification --}}
    @if ($page->atUri)
        <link rel="alternate" type="application/json+atproto" href="{{ $page->atUri }}">
    @endif

    {{-- BlogPosting structured data --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BlogPosting",
        "headline": "{{ $page->title }}",
        "description": "{{ $page->description }}",
        "url": "{{ $page->getUrl() }}",
        "datePublished": "{{ date('c', $page->date) }}",
        "dateModified": "{{ date('c', $page->date) }}",
        "author": {
            "@type": "Person",
            "name": "{{ $page->siteAuthor }}",
            "url": "{{ $page->baseUrl }}"
        },
        "publisher": {
            "@type": "Person",
            "name": "{{ $page->siteAuthor }}",
            "url": "{{ $page->baseUrl }}"
        },
        "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "{{ $page->getUrl() }}"
        }@if ($page->cover_image),
        "image": "{{ $page->baseUrl }}{{ $page->cover_image }}"@endif
    }
    </script>
@endsection

@section('body')
    <article class="h-entry max-w-2xl mx-auto px-6 py-20">

        {{-- Microformats for Bridgy and other IndieWeb readers --}}
        <a class="u-url hidden" href="https://matthewtrask.com{{ $page->getPath() }}"></a>
        <span class="p-author h-card hidden"><a class="p-name u-url" href="https://matthewtrask.com">{{ $page->siteAuthor }}</a></span>
        @if ($page->description)<p class="p-summary hidden">{{ $page->description }}</p>@endif

        {{-- Back link --}}
        <a href="/blog" class="font-mono text-[12px] text-gray-500 dark:text-gray-400 hover:text-cyan-600 dark:hover:text-cyan-400 transition-colors mb-12 inline-block">
            ← writing
        </a>

        @if ($page->published === false)
            <div class="mb-10 px-4 py-3 rounded border border-amber-200 dark:border-amber-900 bg-amber-50 dark:bg-amber-950/30 font-mono text-[12px] text-amber-800 dark:text-amber-300">
                Draft preview. This post isn't published yet, so please don't share the link.
            </div>
        @endif

        {{-- Post header --}}
        <header class="mb-14">
            <div class="flex items-center gap-3 mb-4">
                <time class="dt-published font-mono text-[12px] text-gray-500 dark:text-gray-400 tracking-wide" datetime="{{ date('c', $page->date) }}">
                    {{ date('F j, Y', $page->date) }}
                </time>
                <span class="font-mono text-[12px] text-gray-300 dark:text-gray-700">·</span>
                <span class="font-mono text-[12px] text-gray-500 dark:text-gray-400">
                    {{ $page->getReadTime() }} min read
                </span>
            </div>

            <h1 class="p-name font-sans font-bold text-3xl sm:text-[32px] text-gray-950 dark:text-gray-50 leading-tight tracking-tight mb-6">
                {{ $page->title }}
            </h1>

            @if ($page->categories)
                <div class="flex flex-wrap gap-2">
                    @foreach ($page->categories as $cat)
                        @include('_components.category-badge', ['category' => $cat])
                    @endforeach
                </div>
            @endif

            @include('_components.post-follows')
        </header>

        {{-- Post content --}}
        <div class="e-content prose prose-gray dark:prose-invert max-w-none post-content">
            @yield('content')
        </div>

        @unless ($page->published === false)
            @include('_components.webmentions')
        @endunless

        @include('_components.related-posts')

    </article>
@endsection
