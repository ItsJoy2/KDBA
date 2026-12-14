@extends('cms.main')

@section('title', 'Legal Articles &amp; Insights | Khagrachari District Bar Association')
@section('view', 'articles')

@section('content')

{{-- PAGE HEADER --}}
<header class="page-head">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Articles
                </li>
            </ol>
        </nav>

        <h1>Legal Articles &amp; Insights</h1>
        <p>
            Scholarly articles, legal analyses, and commentary written by
            our esteemed members.
        </p>
    </div>
</header>

{{-- ARTICLES --}}
<section class="py-5">
    <div class="container">

        @if($articles->isNotEmpty())

            <div class="row g-4">

                @foreach($articles as $article)
                    <div class="col-md-6 col-lg-4">
                        <article class="article-card h-100">

                            {{-- FEATURED IMAGE --}}
                            <a
                                href="{{ route('articles.show', $article->slug) }}"
                                class="article-card-image d-block"
                                aria-label="Read {{ $article->title }}"
                            >
                                @if($article->featured_image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($article->featured_image) }}"
                                        alt="{{ $article->title }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="article-image-placeholder">
                                        <i class="bi bi-journal-richtext"></i>
                                    </div>
                                @endif
                            </a>

                            {{-- ARTICLE DETAILS --}}
                            <div class="article-card-body d-flex flex-column">

                                <div class="article-meta mb-3">
                                    <span>
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $article->published_at?->format('d M, Y') }}
                                    </span>

                                    @if($article->author)
                                        <span class="mx-2">·</span>
                                        <span>
                                            <i class="bi bi-person me-1"></i>
                                            {{ $article->author->full_name }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="article-card-title">
                                    <a href="{{ route('articles.show', $article->slug) }}">
                                        {{ $article->title }}
                                    </a>
                                </h2>

                                <p class="article-card-excerpt">
                                    {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 150) }}
                                </p>

                                <div class="mt-auto pt-3">
                                    <a
                                        href="{{ route('articles.show', $article->slug) }}"
                                        class="article-read-more"
                                    >
                                        Read Article
                                        <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>

                            </div>
                        </article>
                    </div>
                @endforeach

            </div>

            {{-- PAGINATION --}}
            @if($articles->hasPages())
                <div class="mt-5 d-flex justify-content-center">
                    {{ $articles->links('cms.components.pagination') }}
                </div>
            @endif

        @else

            {{-- EMPTY STATE --}}
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-journal-x display-3 text-secondary"></i>
                </div>

                <h3 class="h4">No Articles Available</h3>

                <p class="text-muted mb-0">
                    There are currently no published articles.
                    Please check back later.
                </p>
            </div>

        @endif

    </div>
</section>

@endsection