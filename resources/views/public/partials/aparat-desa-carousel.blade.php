<!-- Aparat Desa Section -->
<section class="fade-in-section crew-carousel-section">
    <h2 class="text-center section-title">Aparat Desa</h2>
    
    @if ($officials->isNotEmpty())
        <div class="crew-carousel">
            <button class="crew-arrow crew-left">‹</button>
            <div class="crew-track">
                @foreach($officials as $official)
                <div class="crew-card" data-index="{{ $loop->index }}">
                    <img src="{{ $official->image_url ? asset('storage/' . $official->image_url) : 'https://ui-avatars.com/api/?name=' . urlencode($official->name) . '&size=280' }}" alt="{{ $official->name }}">
                </div>
                @endforeach
            </div>
            <button class="crew-arrow crew-right">›</button>
        </div>

        <div class="crew-info">
            <h2 class="crew-name"></h2>
            <p class="crew-role"></p>
        </div>

        <div class="crew-dots">
             @foreach($officials as $official)
                <div class="crew-dot" data-index="{{ $loop->index }}"></div>
            @endforeach
        </div>
    @else
        <p class="text-center text-secondary mt-4">Data aparat desa belum tersedia.</p>
    @endif
</section>
