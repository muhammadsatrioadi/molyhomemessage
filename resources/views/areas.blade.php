@extends('layouts.app')

@section('content')

<section class="page-hero py-5 py-lg-6 page-hero-areas position-relative">
    <div class="hero-overlay"></div>
    <div class="container position-relative">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb" class="mb-4 d-flex justify-content-center">
                    <ol class="breadcrumb moly-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('messages.nav.home')</a></li>
                        <li class="breadcrumb-item active" aria-current="page">@lang('messages.nav.areas')</li>
                    </ol>
                </nav>
                <span class="section-label gold-text mb-3 d-block">
                    <i class="bi bi-dash-lg me-2"></i>@lang('messages.areas.label')<i class="bi bi-dash-lg ms-2"></i>
                </span>
                <h1 class="page-title font-display mb-4">{!! __('messages.areas.title') !!}</h1>
                <p class="page-subtitle mx-auto">@lang('messages.areas.subtitle')</p>
            </div>
        </div>
    </div>
</section>

<section class="moly-section py-5 py-lg-6">
    <div class="container">
        <div class="mb-5 mb-lg-6 reveal">
            <div class="areas-cards-grid">
                @foreach($areas as $area)
                    <div class="area-card">
                        <span class="area-card-icon"><i class="bi bi-geo-alt"></i></span>
                        <span class="area-card-name">{{ $area->name }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="row g-4 g-lg-5 mt-5">
            <div class="col-lg-8 mx-auto reveal">
                <div class="info-card h-100 p-4 p-lg-5">
                    <div class="info-icon mb-4 gold-text"><i class="bi bi-buildings"></i></div>
                    <h3 class="info-title font-display mb-3">@lang('messages.areas.coverage_title')</h3>
                    <p class="info-desc mb-0">
                        @lang('messages.areas.coverage_desc')
                    </p>
                </div>
            </div>
        </div>

        <div class="areas-note-box text-center mt-5 p-4 p-lg-5 reveal-delay-2">
            <i class="bi bi-info-circle gold-text me-2 fs-5"></i>
            <span class="areas-note-large">@lang('messages.areas.note')</span>
            <div class="mt-4">
                <a href="{{ whatsapp_contact_url() }}" target="_blank" rel="noopener noreferrer"
                   class="btn btn-whatsapp d-inline-flex align-items-center">
                    <i class="bi bi-whatsapp me-2"></i>
                    @lang('messages.contact.cta')
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
