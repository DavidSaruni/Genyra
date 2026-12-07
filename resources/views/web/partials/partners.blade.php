{{-- Aligned with the other sections: px-5 lg:px-8 outside, max-w-[1200px] mx-auto inside, py-14 lg:py-20 --}}
<section class="px-5 py-4 lg:px-8 lg:py-8 bg-white" aria-labelledby="partner-logos-title">
    <div class="mx-auto max-w-[1200px]">
        {{-- Heading with a gradient line on each side that fades out toward the ends --}}
        <div class="mb-6 flex items-center gap-4 md:mb-8 md:gap-8">
            <span class="h-1 flex-1 rounded-full" style="background: linear-gradient(to right, rgba(3,154,201,0) 0%, #039AC9 55%, #1E1F5F 100%);" aria-hidden="true"></span>
            <h2 id="partner-logos-title" class="shrink-0 text-center text-3xl md:text-4xl font-bold text-[#22235a]">Our Partners</h2>
            <span class="h-1 flex-1 rounded-full" style="background: linear-gradient(to left, rgba(3,154,201,0) 0%, #039AC9 55%, #1E1F5F 100%);" aria-hidden="true"></span>
        </div>
    </div>
    <div class="partner-logos">
        @foreach ($partnerLogos as $logo)
            @php
                $logoName = preg_replace('/\.(jpe?g|png|svg|webp)$/i', '', pathinfo($logo, PATHINFO_FILENAME));
                $logoName = trim(preg_replace('/\s*logo\s*$/i', '', $logoName));
            @endphp
            <div class="partner-logos__item">
                <img src="{{ asset($logo) }}" alt="{{ $logoName }}">
            </div>
        @endforeach
    </div>
</section>








