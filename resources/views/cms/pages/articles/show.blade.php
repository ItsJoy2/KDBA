@extends('cms.main')

@section('title', $article->title . ' | Khagrachari District Bar Association')
@section('view', 'article')

@section('content')

{{-- BREADCRUMB --}}
<div class="crumb-bar">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('articles') }}">Articles</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    {{ \Illuminate\Support\Str::limit($article->title, 60) }}
                </li>
            </ol>
        </nav>
    </div>
</div>

{{-- ARTICLE CONTENT --}}
<section class="sec-top-sm article-single-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-xl-8 mx-auto">

                <article class="article-single">

                    {{-- ARTICLE HEADER --}}
                    <header class="article-single-header">

                        <h1 class="article-single-title">
                            {{ $article->title }}
                        </h1>

                    </header>

                    {{-- FEATURED IMAGE --}}
                    @if($article->featured_image)
                        <figure class="article-featured-image mb-4">
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($article->featured_image) }}"
                                alt="{{ $article->title }}"
                                fetchpriority="high"
                            >
                        </figure>
                    @endif


                    <div class="article-meta mb-3">
                        <span>
                            <i class="bi bi-calendar3 me-1"></i>
                                {{ $article->published_at?->format('d F, Y') }}
                        </span>

                        @if($article->author)
                            <span class="mx-2">·</span>
                            <span>
                                <i class="bi bi-person me-1"></i>
                                {{ $article->author->full_name }}
                            </span>
                        @endif

                        <span class="mx-2">·</span>

                        <span>
                            <i class="bi bi-eye me-1"></i>
                            {{ number_format($article->view_count) }} Views
                        </span>
                    </div>

                    {{-- @if($article->excerpt)
                        <p class="article-single-excerpt">
                            {{ $article->excerpt }}
                        </p>
                    @endif --}}

                    {{-- ARTICLE BODY --}}
                    <div class="article-content">
                        {!! $article->content !!}
                    </div>

                    {{-- ARTICLE FOOTER --}}
                    <footer class="article-single-footer mt-5 pt-4 border-top">
                        <a href="{{ route('articles') }}" class="article-back-link">
                            <i class="bi bi-arrow-left me-2"></i>
                            Back to All Articles
                        </a>
                    </footer>

                </article>

            </div>
        </div>
    </div>
</section>

{{-- RELATED ARTICLES --}}
@if($relatedArticles->isNotEmpty())
    <section class="alt py-5">
        <div class="container">

            <h2 class="sec-title">Related Articles</h2>
            <div class="rule"></div>

            <div class="row g-4 mt-2">

                @foreach($relatedArticles as $related)
                    <div class="col-md-6 col-lg-4">
                        <article class="article-card h-100">

                            <a
                                href="{{ route('articles.show', $related->slug) }}"
                                class="article-card-image d-block"
                                aria-label="Read {{ $related->title }}"
                            >
                                @if($related->featured_image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($related->featured_image) }}"
                                        alt="{{ $related->title }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="article-image-placeholder">
                                        <i class="bi bi-journal-richtext"></i>
                                    </div>
                                @endif
                            </a>

                            <div class="article-card-body d-flex flex-column">

                                <div class="article-meta mb-3">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $related->published_at?->format('d M, Y') }}
                                </div>

                                <h3 class="article-card-title">
                                    <a href="{{ route('articles.show', $related->slug) }}">
                                        {{ $related->title }}
                                    </a>
                                </h3>

                                <p class="article-card-excerpt">
                                    {{ $related->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($related->content), 120) }}
                                </p>

                                <div class="mt-auto pt-3">
                                    <a
                                        href="{{ route('articles.show', $related->slug) }}"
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
        </div>
    </section>
@endif

@endsection