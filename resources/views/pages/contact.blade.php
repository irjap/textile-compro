@extends('layouts.main')

@section('title', 'TEXFORGE - ' . __('Get in Touch.'))
@section('meta_description', __('Request a formal quotation (RFQ), order fabric swatch books, or schedule a technical meeting at our Cikarang manufacturing plant.'))

@section('content')
<!-- Minimalist Header Banner -->
<section class="inner-hero-minimal">
    <div class="container">
        <span class="eyebrow-tag text-white-50">{{ __('Commercial Department') }}</span>
        <h1 class="inner-title mb-3">{{ __('Get in Touch.') }}</h1>
        <p class="inner-lead mb-0">
            {{ __('Request a formal quotation (RFQ), order fabric swatch books, or schedule a technical meeting at our Cikarang manufacturing plant.') }}
        </p>
    </div>
</section>

<!-- Contact Info & Form -->
<section class="py-6 my-4">
    <div class="container">
        <!-- Flash Alert -->
        @if(session('success'))
            <div class="alert alert-dark alert-dismissible fade show rounded-1 border p-4 mb-5" role="alert">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-check2-circle fs-3"></i>
                    <div>
                        <h5 class="fw-bold mb-1">{{ __('Inquiry Submitted Successfully') }}</h5>
                        <p class="mb-0 small text-secondary">{{ session('success') }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-5">
            <!-- Left: Contact Details -->
            <div class="col-lg-5">
                <span class="eyebrow-tag">{{ __('Corporate Headquarters') }}</span>
                <h3 class="display-6 fw-bold mb-4">{{ __('Plant & Commercial Office') }}</h3>

                <div class="d-flex flex-column gap-4 mb-4">
                    <div>
                        <div class="text-secondary small text-uppercase tracking-wider fw-bold">{{ __('Plant Location') }}</div>
                        <div class="fw-semibold text-dark mt-1">
                            {{ $settings['address'] ?? 'Kawasan Industri Jababeka V, Blok C-12 No. 88, Cikarang, Jawa Barat 17530, Indonesia' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-secondary small text-uppercase tracking-wider fw-bold">{{ __('Direct Phone') }}</div>
                        <div class="fw-semibold text-dark mt-1">
                            {{ $settings['phone'] ?? '+62 21 8989 7700' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-secondary small text-uppercase tracking-wider fw-bold">{{ __('Commercial Email') }}</div>
                        <div class="fw-semibold text-dark mt-1">
                            <a href="mailto:{{ $settings['email'] ?? 'commercial@texforge.co.id' }}" class="text-dark text-decoration-none">
                                {{ $settings['email'] ?? 'commercial@texforge.co.id' }}
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="text-secondary small text-uppercase tracking-wider fw-bold">{{ __('Operational Hours') }}</div>
                        <div class="text-secondary small mt-1">
                            {{ $settings['operational_hours'] ?? 'Monday - Friday: 08:00 - 17:00 WIB' }}
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-top">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281288997700') }}?text=Hello%20Texforge,%20I%20would%20like%20to%20inquire%20about%20manufacturing" target="_blank" class="btn btn-minimal-outline w-100 text-center">
                        <i class="bi bi-whatsapp me-2 text-success"></i> {{ __('WhatsApp Direct Channel') }}
                    </a>
                </div>
            </div>

            <!-- Right: RFQ Form -->
            <div class="col-lg-7">
                <div class="p-4 p-md-5 border rounded-1 bg-white">
                    <span class="eyebrow-tag">{{ __('RFQ Specification') }}</span>
                    <h3 class="h4 fw-bold mb-4">{{ __('Request for Quotation') }}</h3>

                    <form action="{{ route('public.contact.submit') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small text-uppercase fw-bold">{{ __('Full Name *') }}</label>
                                <input type="text" class="form-control rounded-1 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Your name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="company_name" class="form-label small text-uppercase fw-bold">{{ __('Company / Brand') }}</label>
                                <input type="text" class="form-control rounded-1 @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name', old('company')) }}" placeholder="Organization name">
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label small text-uppercase fw-bold">{{ __('Official Email *') }}</label>
                                <input type="email" class="form-control rounded-1 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label small text-uppercase fw-bold">{{ __('Phone / WhatsApp *') }}</label>
                                <input type="tel" class="form-control rounded-1 @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+62..." required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="order_category" class="form-label small text-uppercase fw-bold">{{ __('Service Category *') }}</label>
                                <select class="form-select rounded-1 @error('order_category') is-invalid @enderror" id="order_category" name="order_category" required>
                                    <option value="" disabled {{ !old('order_category') && !old('service_type') && !request('service') ? 'selected' : '' }}>{{ __('Select category...') }}</option>
                                    <option value="Corporate & Office Uniforms" {{ old('order_category') == 'Corporate & Office Uniforms' || old('service_type') == 'Corporate & Office Uniforms' || request('service') == 'corporate' ? 'selected' : '' }}>{{ __('Corporate Uniforms & Suiting') }}</option>
                                    <option value="Mining & Safety Wearpacks" {{ old('order_category') == 'Mining & Safety Wearpacks' || old('service_type') == 'Mining & Safety Wearpacks' ? 'selected' : '' }}>{{ __('Flame-Retardant Safety Wearpacks') }}</option>
                                    <option value="Brand Maklon (Oversized Tees & Hoodies)" {{ old('order_category') == 'Brand Maklon (Oversized Tees & Hoodies)' || old('service_type') == 'Brand Maklon (Oversized Tees & Hoodies)' || request('service') == 'brand' ? 'selected' : '' }}>{{ __('Brand OEM / ODM Apparel') }}</option>
                                    <option value="Medical & Hospital Scrubs" {{ old('order_category') == 'Medical & Hospital Scrubs' || old('service_type') == 'Medical & Hospital Scrubs' ? 'selected' : '' }}>{{ __('Medical & Hospital Attire') }}</option>
                                    <option value="Hospitality & F&B Attire" {{ old('order_category') == 'Hospitality & F&B Attire' || old('service_type') == 'Hospitality & F&B Attire' ? 'selected' : '' }}>{{ __('Hospitality & F&B Apparel') }}</option>
                                    <option value="Custom Fabric & Other" {{ old('order_category') == 'Custom Fabric & Other' || old('service_type') == 'Custom Fabric & Other' ? 'selected' : '' }}>{{ __('Other Custom Textiles') }}</option>
                                </select>
                                @error('order_category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="quantity" class="form-label small text-uppercase fw-bold">{{ __('Estimated Quantity') }}</label>
                                <select class="form-select rounded-1" id="quantity" name="quantity">
                                    <option value="" disabled selected>{{ __('Select volume range...') }}</option>
                                    <option value="50 - 100 Pcs">50 - 100 Pcs</option>
                                    <option value="100 - 500 Pcs">100 - 500 Pcs</option>
                                    <option value="500 - 2,000 Pcs">500 - 2,000 Pcs</option>
                                    <option value="2,000 - 10,000 Pcs">2,000 - 10,000 Pcs</option>
                                    <option value="> 10,000 Pcs">> 10,000 Pcs</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label small text-uppercase fw-bold">{{ __('Project Requirements *') }}</label>
                                <textarea class="form-control rounded-1 @error('message') is-invalid @enderror" id="message" name="message" rows="4" placeholder="Detail your fabric specifications, tech pack, sizing, and target timeline..." required>{{ old('message', request('inquiry_item') ? 'Inquiry for production specification: ' . request('inquiry_item') : '') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-minimal-dark w-100 py-3">
                                    {{ __('Submit Request for Quotation') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Minimalist Map Section -->
<section class="py-5 bg-light border-top">
    <div class="container">
        <div class="mb-4">
            <span class="eyebrow-tag">{{ __('Manufacturing Logistics') }}</span>
            <h4 class="fw-bold mb-1">{{ __('Cikarang Plant 01 Location') }}</h4>
            <p class="text-secondary small">{{ __('Direct access via Jakarta-Cikampek Toll Road KM 34.7 (East Cikarang Exit).') }}</p>
        </div>

        <div class="rounded-1 overflow-hidden border shadow-sm" style="height: 380px;">
            <iframe 
                title="Peta Lokasi Pabrik Texforge"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.807898858368!2d107.16524941476945!3d-6.289063995448206!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6984e4fae852a3%3A0xbce5c735df6f1c4e!2sKawasan%20Industri%20Jababeka!5e0!3m2!1sid!2sid!4v1680000000000!5m2!1sid!2sid" 
                width="100%" 
                height="100%" 
                style="border:0; filter: grayscale(100%) contrast(1.15);" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>
@endsection
