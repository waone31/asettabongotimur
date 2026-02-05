<!-- Hero Section -->
<header class="hero-section vh-100 d-flex align-items-center" 
        style="background-image: url('{{ !empty($heroData['backgroundUrl']) ? asset('storage/' . $heroData['backgroundUrl']) : 'https://images.unsplash.com/photo-1599227281402-4662a548a35f?q=80&w=2070' }}');">
    <div class="container position-relative">
        <div class="row align-items-center">
            <!-- Left Column: Text Content -->
            <div class="col-lg-6 text-lg-start text-center text-white">
                <div class="hero-content" style="animation: fadeInUp 1s ease-out;">
                    <h1 class="display-3">{{ $heroData['title'] ?? 'Sistem Informasi Aset Desa' }}</h1>
                    <p class="h3 fw-light mt-3 mb-4">{{ $heroData['welcomeText'] ?? 'Menyajikan informasi data aset Desa Tabongo Timur secara terbuka, akurat, dan terbarui.' }}</p>
                    @if(!empty($heroData['cta_text']) && !empty($heroData['cta_link']))
                        <a href="{{ $heroData['cta_link'] }}" class="btn btn-primary btn-cta mt-3">{{ $heroData['cta_text'] }}</a>
                    @endif
                </div>
            </div>

            <!-- Right Column: Statistics Slideshow -->
            <div class="col-lg-6 mt-5 mt-lg-0 text-white text-center text-lg-start" style="animation: fadeInUp 1s ease-out 0.3s; animation-fill-mode: backwards;">
                <h4 class="mb-4 fw-bold">Statistik Aset Desa</h4>
                <div class="row g-3">
                    @php
                        $icons = ['bi-box-seam-fill', 'bi-cash-stack', 'bi-calendar-check-fill'];
                    @endphp
                    @foreach($processedStats as $index => $stat)
                        <div class="col-12">
                            <div class="stat-card d-flex align-items-center p-3">
                                <div class="stat-icon me-3">
                                    <i class="bi {{ $icons[$index % count($icons)] }}"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="stat-label text-muted small">{{ $stat['label'] }}</div>
                                    <div class="stat-value fw-bold">{{ $stat['value'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</header>
