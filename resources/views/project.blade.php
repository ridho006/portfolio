@php
    use App\Support\PortfolioPresenter;

    $tags = PortfolioPresenter::parseTags($project->subtitle);
@endphp

@extends('layout')
@section('title', $project->title.' | '.$profile->name)
@section('body')
<main class="project-detail-page">
    <div class="project-detail-inner">
        <div class="project-detail-breadcrumbs">
            <a href="{{ route('home') }}#Portofolio" class="project-detail-back">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                <span>Back</span>
            </a>
            <span class="project-detail-crumb-muted">Projects</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="project-detail-crumb-chevron"><path d="m9 18 6-6-6-6"/></svg>
            <span class="project-detail-crumb-current">{{ $project->title }}</span>
        </div>

        <div class="project-detail-layout">
            <div class="project-detail-copy">
                <h1 class="project-detail-title">{{ $project->title }}</h1>
                <p class="project-detail-description">{{ $project->description ?: 'Belum ada deskripsi mendetail untuk proyek ini.' }}</p>

                @if (count($tags) > 0)
                    <div class="project-detail-tech">
                        <h2>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#9aa8ba" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                            <span>Technologies Used</span>
                        </h2>
                        <div class="project-detail-tech-list">
                            @foreach ($tags as $tag)
                                @php $icon = PortfolioPresenter::techIcon($tag); @endphp
                                <span class="project-detail-tech-chip">
                                    @if ($icon['src'])
                                        <img src="{{ $icon['src'] }}" alt="" class="{{ $icon['isLight'] ? 'is-light' : '' }}">
                                    @else
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9aa8ba" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                                    @endif
                                    <span>{{ $tag }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($project->link)
                    <div style="margin-top: 36px;">
                        <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer" class="hero-btn-primary">
                            <span>Buka Proyek / Demo</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                        </a>
                    </div>
                @endif
            </div>

            <div class="border-glow-card project-detail-preview-glow">
                <span class="edge-light" aria-hidden="true"></span>
                <div class="border-glow-inner">
                    <div class="project-detail-preview">
                        @if ($project->file)
                            <img src="{{ PortfolioPresenter::uploadUrl($project->file) }}" alt="Tampilan {{ $project->title }}">
                        @else
                            <div class="project-detail-preview-placeholder">
                                <div class="project-detail-preview-window">
                                    <span></span><span></span><span></span>
                                </div>
                                <svg width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                                <span style="letter-spacing:.14em;text-transform:uppercase;font-size:.8rem;font-weight:700;">{{ $project->title }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
