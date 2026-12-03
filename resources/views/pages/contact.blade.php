@extends('layouts.site')

@section('title', __('site.contact.title'))

@section('content')
@include('partials.page-header', [
        'title' => __('site.contact.title'),
        'lead' => __('site.contact.lead'),
        'crumbs' => [__('site.nav.contact') => null],
        'image' => asset('img/header-contacto.svg'),
    ])

    <section class="container pt-5 pb-5 mb-lg-4">
        <div class="row g-4 align-items-start">

            {{-- ===== Contactos da organização ===== --}}
            <div class="col-lg-5 d-flex flex-column gap-3">
                <div class="contact-card d-flex flex-column gap-4">
                    <h2 class="h4 mb-0">{{ __('site.contact.info_title') }}</h2>

                    <div class="contact-item">
                        <span class="contact-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#17325C" stroke-width="1.8"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                        </span>
                        <div>
                            <div class="contact-label">{{ __('site.contact.address_label') }}</div>
                            <div class="contact-value">{{ __('site.footer.address') }}</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#17325C" stroke-width="1.8" stroke-linecap="round"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                        </span>
                        <div>
                            <div class="contact-label">{{ __('site.contact.phone_label') }}</div>
                            <div class="contact-value">{{ __('site.footer.phone') }}</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#17325C" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        </span>
                        <div>
                            <div class="contact-label">{{ __('site.contact.email_label') }}</div>
                            <div class="contact-value">{{ __('site.footer.email') }}</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <span class="contact-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#17325C" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        </span>
                        <div>
                            <div class="contact-label">{{ __('site.contact.hours_label') }}</div>
                            <div class="contact-value">{{ __('site.contact.hours') }}</div>
                        </div>
                    </div>
                </div>

                <p class="demo-note mb-0">{{ __('site.contact.demo_note') }}</p>
            </div>

            {{-- ===== Formulário ===== --}}
            <div class="col-lg-7">
                <div class="contact-card">
                    @if (session('contact_sent'))
                        <div class="sent-box mb-4" role="status">
                            <div class="fw-bold">{{ __('site.contact.sent_title') }}</div>
                            <div>{{ __('site.contact.sent_text') }}</div>
                        </div>
                    @endif

                    <h2 class="h4 mb-1">{{ __('site.contact.form_title') }}</h2>
                    <p class="note mb-4">{{ __('site.contact.required_note') }}</p>

                    <form method="POST" action="{{ route('contact.store') }}" class="form-rv" novalidate>
                        @csrf

                        {{-- Armadilha para robôs (fica invisível) --}}
                        <div class="hp-field" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">{{ __('site.contact.name') }} *</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name"
                                       class="form-control @error('name') is-invalid @enderror" required maxlength="120">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">{{ __('site.contact.email') }} *</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                                       class="form-control @error('email') is-invalid @enderror" required maxlength="190">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">{{ __('site.contact.phone') }}</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                                       class="form-control @error('phone') is-invalid @enderror" maxlength="40">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="subject" class="form-label">{{ __('site.contact.subject') }} *</label>
                                <select id="subject" name="subject" class="form-select @error('subject') is-invalid @enderror" required>
                                    <option value="">{{ __('site.contact.subject_placeholder') }}</option>
                                    @foreach (__('site.contact.subjects') as $key => $label)
                                        <option value="{{ $key }}" @selected(old('subject') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">{{ __('site.contact.message') }} *</label>
                                <textarea id="message" name="message" rows="6" maxlength="5000"
                                          class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input type="checkbox" id="consent" name="consent" value="1" @checked(old('consent'))
                                           class="form-check-input @error('consent') is-invalid @enderror" required>
                                    <label for="consent" class="form-check-label">{{ __('site.contact.consent') }} *</label>
                                    @error('consent')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-rv btn-rv-orange">{{ __('site.contact.send') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection