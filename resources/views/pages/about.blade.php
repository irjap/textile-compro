@extends('layouts.main')

@section('title', 'TEXFORGE - ' . __('About & Capacity.'))
@section('meta_description', __('Delivering world-class textile engineering and apparel manufacturing through modern automation and master craftsmanship.'))

@section('content')
<!-- Minimalist Header Banner -->
<section class="inner-hero-minimal">
    <div class="container">
        <span class="eyebrow-tag text-white-50">{{ __('Corporate Profile') }}</span>
        <h1 class="inner-title mb-3">{{ __('About & Capacity.') }}</h1>
        <p class="inner-lead mb-0">
            {{ __('Delivering world-class textile engineering and apparel manufacturing through modern automation and master craftsmanship.') }}
        </p>
    </div>
</section>

<!-- Company Overview -->
<section class="py-6 my-4">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative rounded-2 overflow-hidden shadow-sm">
                    <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=85" alt="Texforge Manufacturing Facility" class="w-100 object-fit-cover" style="height: 460px;">
                </div>
            </div>

            <div class="col-lg-6">
                <span class="eyebrow-tag">{{ __('Our Heritage') }}</span>
                <h2 class="display-6 fw-bold mb-4">{{ __('Precision, Reliability, and Sustainable Innovation.') }}</h2>
                <p class="text-secondary mb-3" style="line-height: 1.8;">
                    {{ $settings['about_company'] ?? 'PT Texforge Industri Tekstil adalah pabrik manufaktur garmen terintegrasi yang beroperasi sejak 2008. Kami menggabungkan teknologi mesin potong otomatis CNC, lini jahit high-speed, serta laboratorium pengujian bahan in-house untuk memastikan setiap helai pakaian memiliki daya tahan maksimal dan presisi jahitan standar internasional.' }}
                </p>

                <div class="row g-3 pt-3 border-top">
                    <div class="col-6">
                        <div class="fw-bold text-dark fs-5">12,000 m²</div>
                        <div class="text-secondary small">{{ __('Factory Floor Area') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold text-dark fs-5">250+</div>
                        <div class="text-secondary small">{{ __('Skilled Craftsmen') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold text-dark fs-5">ISO 9001:2015</div>
                        <div class="text-secondary small">{{ __('Certified Quality System') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold text-dark fs-5">OEKO-TEX 100</div>
                        <div class="text-secondary small">{{ __('Safe Eco-Textile Standard') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-6 bg-light border-top border-bottom">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="eyebrow-tag">{{ __('Strategic Direction') }}</span>
                <h3 class="display-6 fw-bold mb-4">{{ __('Vision.') }}</h3>
                <blockquote class="text-secondary fs-5 fst-italic mb-0" style="line-height: 1.7;">
                    "{{ $settings['vision'] ?? 'Menjadi pusat manufaktur tekstil dan garmen terdepan di Asia Tenggara yang memadukan keunggulan teknik industri, inovasi keberlanjutan (eco-textile), dan fleksibilitas produksi untuk mendukung pertumbuhan korporasi dan brand lokal.' }}"
                </blockquote>
            </div>

            <div class="col-lg-7">
                <span class="eyebrow-tag">{{ __('Core Commitments') }}</span>
                <h3 class="display-6 fw-bold mb-4">{{ __('Mission.') }}</h3>
                <div class="d-flex flex-column gap-4">
                    <div class="d-flex align-items-start gap-3">
                        <span class="fw-bold text-dark border-bottom border-2 border-dark pb-1">01</span>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">{{ __('Corporate Uniform Solutions') }}</h6>
                            <p class="text-secondary small mb-0">{{ __('Certified flame-retardant workwear, executive office suiting, and specialized industrial uniforms.') }}</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="fw-bold text-dark border-bottom border-2 border-dark pb-1">02</span>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">{{ __('Brand & Clothing Line Manufacturing') }}</h6>
                            <p class="text-secondary small mb-0">{{ __('Heavyweight streetwear, bespoke fleece, and sustainable fabrics crafted with export-grade precision.') }}</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="fw-bold text-dark border-bottom border-2 border-dark pb-1">03</span>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">{{ __('Automated Sewing Lines') }}</h6>
                            <p class="text-secondary small mb-0">{{ __('Computerized multi-ply cutting with ±0.5mm tolerance and mass line assembly.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5-Step Workflow Process -->
<section class="py-6 my-5" id="workflow">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow-tag">{{ __('Manufacturing Process') }}</span>
            <h2 class="display-6 fw-bold">{{ __('5-Step Precision Workflow.') }}</h2>
        </div>

        <div class="row g-4">
            <div class="col-lg col-md-6">
                <div class="p-4 border rounded-1 h-100 bg-white">
                    <div class="display-6 fw-bold text-dark mb-3">01</div>
                    <h5 class="fw-bold mb-2">{{ __('Fabric Consultation') }}</h5>
                    <p class="text-secondary small mb-0">{{ __('Tech pack review, Lab Dip Pantone color matching, and swatch sampling.') }}</p>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="p-4 border rounded-1 h-100 bg-white">
                    <div class="display-6 fw-bold text-dark mb-3">02</div>
                    <h5 class="fw-bold mb-2">{{ __('Pattern & Mockup') }}</h5>
                    <p class="text-secondary small mb-0">{{ __('Digital CAD grading and physical prototype sample creation for final approval.') }}</p>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="p-4 border rounded-1 h-100 bg-white">
                    <div class="display-6 fw-bold text-dark mb-3">03</div>
                    <h5 class="fw-bold mb-2">{{ __('Automated CNC Cutting') }}</h5>
                    <p class="text-secondary small mb-0">{{ __('Computerized multi-ply cutting with ±0.5mm tolerance and mass line assembly.') }}</p>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="p-4 border rounded-1 h-100 bg-white">
                    <div class="display-6 fw-bold text-dark mb-3">04</div>
                    <h5 class="fw-bold mb-2">{{ __('4-Stage Quality Control') }}</h5>
                    <p class="text-secondary small mb-0">{{ __('Raw fabric inspection, in-line checking, SPI verification, and metal detection.') }}</p>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="p-4 border rounded-1 h-100 bg-white">
                    <div class="display-6 fw-bold text-dark mb-3">05</div>
                    <h5 class="fw-bold mb-2">{{ __('Finishing & Logistics') }}</h5>
                    <p class="text-secondary small mb-0">{{ __('Conveyor vacuum steam pressing, barcode labeling, and nationwide delivery.') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
