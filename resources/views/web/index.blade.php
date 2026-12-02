@extends('web.app')

@section('title', 'genyra Group - Building Solutions | Transforming Healthcare')
@section('meta_description', 'genyra Group builds MedTech, BioSciences, calibration, and health systems solutions that transform healthcare delivery across East Africa.')

@section('body')


  <!-- Video Hero Section -->
  <section class="video-hero">
      <video class="video-background" autoplay muted playsinline id="heroVideo" preload="metadata" disablePictureInPicture></video>
    
      <div class="animated-bg" id="animatedBg"></div>
      
      <!-- Loading Spinner -->
      <div class="video-loading" id="videoLoading" style="display: none;">
          <div class="spinner"></div>
      </div>
      
      <!-- Overlay -->
      <div class="video-overlay"></div>
      
      <!-- Pause Button -->
      <div class="pause-btn" id="pauseBtn" style="display: none;">
          <svg id="pauseIcon" class="w-6 h-6 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
              <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
          </svg>
          <svg id="playIcon" class="w-6 h-6 text-gray-800 hidden" fill="currentColor" viewBox="0 0 24 24">
              <path d="M8 5v14l11-7z"/>
          </svg>
      </div>
      
      <!-- Hero Content -->
<div class="hero-content absolute inset-0 flex items-center">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full lg:mt-32">
        <div class="max-w-3xl fade-in-up">
            <div class="category-label mb-4">
                ENABLING HEALTHCARE INNOVATION
            </div>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold mb-6 leading-tight">
                <span class="text-[#22235a]">Building Solutions</span> 
                <span class="text-white">Transforming</span>
                <span class="text-cyan-400">Healthcare</span>
            </h1>
            <blockquote class="mb-8 max-w-2xl">
                <p class="text-white/90 text-md md:text-md leading-relaxed mb-2">
                    &ldquo;Where there is no vision, the people perish: but he that keepeth the law, happy is he.&rdquo;
                </p>
                <cite class="text-cyan-300 text-sm not-italic font-medium tracking-wide">Proverbs 29:18</cite>
            </blockquote>
            <a href="#about" class="btn-primary">
                Learn more
            </a>
        </div>
    </div>
</div>
  </section>

  {{-- Holds scroll space while the video hero stays fixed behind --}}
  <div class="hero-scroll-spacer" aria-hidden="true"></div>

  {{-- Content panel slides up over the fixed hero --}}
  <div class="home-scroll-panel">

  <section class="hidden" id="small-hero-content">
    <div class="hero-content w-full py-12 px-4  flex items-center min-h-64 bg-white">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
              <div class="max-w-3xl fade-in-up">
                  <div class="category-label mb-4 text-gray-800">
                      ENABLING HEALTHCARE INNOVATION
                  </div>
                  <h1 class="text-3xl md:text-3xl md:text-4xl font-bold text-gray-700 mb-4 leading-tight">
                        <span class="text-[#22235a] font-extrabold">Building Solutions</span> <br>
                        <span class="text-gray-700 italic text-xl">Transforming Healthcare</span>
                  </h1>
                  <blockquote class="mb-6 max-w-2xl">
                      <p class="text-gray-600 text-base md:text-lg leading-relaxed mb-1">
                          &ldquo;Where there is no vision, the people perish: but he that keepeth the law, happy is he.&rdquo;
                      </p>
                      <cite class="text-[#22235a] text-sm not-italic font-medium">Proverbs 29:18</cite>
                  </blockquote>
                  <a href="#about" class="btn-primary">
                      Learn more
                  </a>
              </div>
          </div>
      </div>
  </section>


  <!-- Strategic Business Units -->
   <!-- <section id="business-lines" class="what-we-do">
      <div class="wwd-banner" style="background-image: url('{{ asset('images/what_we_do.jpg') }}');">
          <div class="wwd-banner__copy">
              <p class="wwd-banner__eyebrow">Our expertise</p>
              <h2 class="wwd-banner__title">What We Do</h2>
              <p class="wwd-banner__lead">Solutions that strengthen healthcare delivery, improve outcomes, and keep systems performing.</p>
              <a href="#contact" class="btn-primary">Get in touch</a>
          </div>
      </div>

      <div class="what-we-do__bleed">
          <div class="what-we-do__grid">
              <a href="{{ route('department.medical-supplies') }}" class="wwd-card">
                  <div class="wwd-card__body">
                      <div class="wwd-card__copy">
                          <span class="wwd-card__tag">Department 1</span>
                          <h3 class="wwd-card__title">Medical Supplies</h3>
                      </div>
                      <span class="wwd-card__cta">Learn more <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                  </div>
                  <img class="wwd-card__image"
                       src="https://images.pexels.com/photos/2280571/pexels-photo-2280571.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=400"
                       alt="Scientist working in a laboratory">
              </a>

              <a href="{{ route('department.medical-technologies') }}" class="wwd-card">
                  <div class="wwd-card__body">
                      <div class="wwd-card__copy">
                          <span class="wwd-card__tag">Department 2</span>
                          <h3 class="wwd-card__title">Medical Technologies</h3>
                      </div>
                      <span class="wwd-card__cta">Learn more <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                  </div>
                  <img class="wwd-card__image"
                       src="https://images.pexels.com/photos/4386467/pexels-photo-4386467.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=400"
                       alt="Medical technology in clinical use">
              </a>

              <a href="{{ route('department.strategic-planning') }}" class="wwd-card">
                  <div class="wwd-card__body">
                      <div class="wwd-card__copy">
                          <span class="wwd-card__tag">Department 3</span>
                          <h3 class="wwd-card__title">Strategic Planning & QMS</h3>
                      </div>
                      <span class="wwd-card__cta">Learn more <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                  </div>
                  <img class="wwd-card__image"
                       src="https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=400"
                       alt="Health systems planning discussion">
              </a>

              <a href="{{ route('department.metrology') }}" class="wwd-card">
                  <div class="wwd-card__body">
                      <div class="wwd-card__copy">
                          <span class="wwd-card__tag">Department 4</span>
                          <h3 class="wwd-card__title">Metrology, Calibration & Preventive Maintenance</h3>
                      </div>
                      <span class="wwd-card__cta">Learn more <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                  </div>
                  <img class="wwd-card__image"
                       src="https://images.pexels.com/photos/3938022/pexels-photo-3938022.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=400"
                       alt="Precision laboratory instruments">
              </a>
          </div>
      </div>
  </section> -->

  {{-- resources/views/partials/what-we-do.blade.php (Tailwind, fonts from layout: font-brand = Montserrat, font-sans = Open Sans) --}}
@php
    // Shared class strings (kept as full literals so Tailwind can detect them)
    $mono = "font-sans";
    $pop  = "font-brand";
    $btn  = "inline-flex min-h-11 items-center rounded-md border border-[#1E1F5F] px-[22px] text-[15px] font-medium font-brand";
    $kick = "font-sans text-xs uppercase tracking-[.16em] text-[#01617E]";
    $fig  = "flex flex-col gap-5 rounded-[10px] border border-[#D5D8E1] p-5 sm:p-7";
    $fl   = "flex justify-between gap-3 font-sans text-xs font-medium uppercase tracking-[.14em] text-[#3D4256]";
    $chip = "rounded border border-[#D5D8E1] bg-white px-2 py-1 font-sans text-xs";
    $fact = "flex gap-5 border-b border-[#E3E5EC] py-[18px] wf-rise";
    $fk   = "w-24 shrink-0 pt-[3px] font-sans text-xs font-semibold uppercase tracking-[.12em] text-[#3D4256]";
    $fv   = "text-[15px] leading-[23px] text-[#1E1F5F]";
    $h2   = "font-brand text-[30px] font-semibold leading-[38px] tracking-[-.02em] text-[#1E1F5F] lg:text-[38px] lg:leading-[46px]";
    // Pill button with arrow in a white circle
    $more     = "group inline-flex w-max items-center gap-3 rounded-full bg-[#1E1F5F] py-1.5 pl-1.5 pr-6 font-brand text-sm font-semibold text-white transition hover:bg-[#027BA1] motion-reduce:transition-none";
    $moreIcon = "flex size-9 items-center justify-center rounded-full bg-white text-[#1E1F5F] transition-transform group-hover:translate-x-0.5 motion-reduce:transition-none motion-reduce:group-hover:translate-x-0";
    $sec  = "px-5 py-14 lg:px-8 lg:py-20";
    $wrap = "mx-auto max-w-[1200px]";
@endphp

<style>
/* ===== Workflow animations (scoped to #business-lines) =====
   Everything is gated by .wf-js (added by the script below), so the page is fully visible without JavaScript.
   .is-in  = block has scrolled into view     .is-hot = current step in a looping sequence */

@keyframes wf-rise   { from { opacity:0; transform:translateY(16px) } to { opacity:1; transform:none } }
@keyframes wf-grow   { to { transform:scaleX(1) } }
@keyframes wf-fill   { from { background:#fff; color:#1E1F5F } to { background:#1E1F5F; color:#fff } }
@keyframes wf-pop    { 0% { opacity:0; transform:scale(.4) } 70% { transform:scale(1.18) } 100% { opacity:1; transform:scale(1) } }
@keyframes wf-ring   { from { box-shadow:0 0 0 0 rgba(1,97,126,.5) } to { box-shadow:0 0 0 14px rgba(1,97,126,0) } }
@keyframes wf-ring2  { from { box-shadow:0 0 0 0 rgba(3,154,201,.55) } to { box-shadow:0 0 0 12px rgba(3,154,201,0) } }
@keyframes wf-blink  { 0%,100% { opacity:1 } 50% { opacity:.3 } }
@keyframes wf-flow   { 0% { transform:translateX(-4px); opacity:.25 } 50% { transform:translateX(5px); opacity:1 } 100% { transform:translateX(12px); opacity:.25 } }
@keyframes wf-slide  { from { transform:translateX(-100%) } to { transform:translateX(260%) } }
@keyframes wf-spin   { to { transform:rotate(360deg) } }
@keyframes wf-draw   { to { stroke-dashoffset:0 } }
@keyframes wf-late   { to { opacity:1 } }
@keyframes wf-shimmer{ from { background-position:200% 0 } to { background-position:-200% 0 } }

/* Entrance: fade and rise, staggered with style="--i:n" */
#business-lines.wf-js .wf-rise { opacity:0 }
#business-lines.wf-js .is-in .wf-rise { opacity:1; animation:wf-rise .95s cubic-bezier(.2,.7,.2,1) backwards; animation-delay:calc(var(--i,0) * 140ms) }

/* Smooth transitions for steps that light up in sequence */
#business-lines .wf-step { transition:transform .8s cubic-bezier(.2,.7,.2,1), box-shadow .8s, border-color .8s, background-color .8s, color .5s }

/* Hero connector: line draws itself, arrow head and node appear after */
#business-lines.wf-js .wf-p { stroke-dasharray:1; stroke-dashoffset:1 }
#business-lines.wf-js .is-in .wf-p { animation:wf-draw 2.2s .6s ease forwards }
#business-lines.wf-js .wf-late { opacity:0 }
#business-lines.wf-js .is-in .wf-late { animation:wf-late .7s 2.5s forwards }

/* 01 Certification pathway: line grows, steps fill in P1 to P5, final step pulses */
#business-lines.wf-js .wf-path::before { transform-origin:left; transform:scaleX(0) }
#business-lines.wf-js .is-in .wf-path::before { animation:wf-grow 2.6s .5s ease forwards }
#business-lines.wf-js .is-in .wf-dot:not(.wf-final) { animation:wf-fill .8s forwards; animation-delay:calc(var(--i) * .65s + .5s) }
#business-lines.wf-js .is-in .wf-final { animation:wf-pop .8s calc(var(--i) * .65s + .6s) backwards, wf-ring 3.2s calc(var(--i) * .65s + 1.5s) infinite }
#business-lines .is-in .wf-spin { transform-box:fill-box; transform-origin:center; animation:wf-spin 10s linear infinite }

/* 02 Program cycle: active node glows and moves through 01 to 06, arrows blink, loop pill shimmers */
#business-lines .wf-node.is-hot { border-color:#039AC9; box-shadow:0 0 0 4px rgba(3,154,201,.22), 0 12px 26px rgba(30,31,95,.16); transform:translateY(-3px) }
#business-lines .wf-node.is-hot:not(.wf-solid) { background-color:#EAF7FB }
/* Program cycle arrows, drawn in CSS to match the diagram (solid navy, dashed cyan return arrow) */
#business-lines .wf-arr { position:absolute; pointer-events:none }
#business-lines .wf-arr::after { content:''; position:absolute; width:0; height:0; border:solid transparent }
#business-lines .wf-arr-r, #business-lines .wf-arr-l { top:50%; width:var(--gx); height:1.5px; background:#1E1F5F; transform:translateY(-50%) }
#business-lines .wf-arr-r { left:100% }
#business-lines .wf-arr-l { right:100% }
#business-lines .wf-arr-r::after { right:0; top:50%; transform:translateY(-50%); border-width:5px 0 5px 8px; border-left-color:#1E1F5F }
#business-lines .wf-arr-l::after { left:0; top:50%; transform:translateY(-50%); border-width:5px 8px 5px 0; border-right-color:#1E1F5F }
#business-lines .wf-arr-d { top:100%; left:50%; width:1.5px; height:var(--gy); background:#1E1F5F; transform:translateX(-50%) }
#business-lines .wf-arr-d::after { bottom:0; left:50%; transform:translateX(-50%); border-width:8px 5px 0 5px; border-top-color:#1E1F5F }
#business-lines .wf-arr-u { bottom:100%; left:50%; width:1.5px; height:var(--gy); background:repeating-linear-gradient(to bottom, #039AC9 0 6px, transparent 6px 10px); transform:translateX(-50%) }
#business-lines .wf-arr-u::after { top:0; left:50%; transform:translateX(-50%); border-width:0 5px 8px 5px; border-bottom-color:#039AC9 }
#business-lines .is-in .wf-arr { animation:wf-blink 3.2s ease-in-out infinite }
#business-lines .is-in .wf-loop { background-image:linear-gradient(90deg, transparent 30%, rgba(3,154,201,.22) 50%, transparent 70%); background-size:200% 100%; animation:wf-shimmer 5.5s linear infinite }

/* 03 Reference architecture: arrows carry data left to right, platform modules light up in turn */
#business-lines .is-in .wf-arrow { animation:wf-flow 2.8s ease-in-out infinite }
#business-lines .wf-tile.is-hot { background-color:rgba(158,223,242,.16); border-color:#9EDFF2; transform:translateY(-2px) }
#business-lines .wf-life { position:relative; transition:color .5s }
#business-lines .wf-life::after { content:''; position:absolute; left:0; bottom:0; height:2px; width:100%; background:#039AC9; transform:scaleX(0); transform-origin:left; transition:transform .9s ease }
#business-lines .wf-life.is-hot { color:#1E1F5F }
#business-lines .wf-life.is-hot::after { transform:scaleX(1) }

/* 04 Traceability chain: signal travels L0 to L4, flow line shimmers, service cycle steps highlight */
#business-lines .wf-cell.is-hot { position:relative; z-index:2; transform:translateY(-4px); box-shadow:0 10px 22px rgba(3,154,201,.3) }
#business-lines .wf-flowline { position:relative; overflow:hidden }
#business-lines .wf-flowline::after { content:''; position:absolute; inset:0; width:40%; background:linear-gradient(90deg, transparent, #039AC9, transparent) }
#business-lines .is-in .wf-flowline::after { animation:wf-slide 3.6s linear infinite }
#business-lines .wf-svc.is-hot { background-color:#1E1F5F; color:#fff }

/* Engagement protocol: progress line fills and dots pop in order */
#business-lines.wf-js .wf-proto::after { transform-origin:left; transform:scaleX(0) }
#business-lines.wf-js .is-in .wf-proto::after { animation:wf-grow 3s .5s linear forwards }
#business-lines.wf-js .wf-pop { opacity:0 }
#business-lines.wf-js .is-in .wf-pop { opacity:1; animation:wf-pop .8s calc(var(--i) * .75s + .4s) backwards }
#business-lines.wf-js .is-in .wf-pop.wf-last { animation:wf-pop .8s calc(var(--i) * .75s + .4s) backwards, wf-ring2 3.2s calc(var(--i) * .75s + 1.5s) infinite }

/* Respect reduced-motion settings: everything visible, nothing moves */
@media (prefers-reduced-motion: reduce) {
    #business-lines *, #business-lines *::before, #business-lines *::after { animation:none !important; transition:none !important }
    #business-lines.wf-js .wf-rise, #business-lines.wf-js .wf-pop, #business-lines.wf-js .wf-late { opacity:1 }
    #business-lines.wf-js .wf-p { stroke-dashoffset:0 }
    #business-lines.wf-js .wf-path::before, #business-lines.wf-js .wf-proto::after { transform:none }
}
</style>

<section id="business-lines" class="overflow-x-clip font-sans text-[#1E1F5F] bg-white [&_a]:no-underline">

    {{-- Hero (background image kept) --}}
    <div data-wf class="bg-cover bg-center px-5 pb-28 pt-10 lg:px-8 lg:pt-12" style="background-image:url('{{ asset('images/what_we_do.jpg') }}');">
        <div class="{{ $wrap }} flex flex-wrap items-center gap-10 lg:gap-14">
            <div class="flex min-w-0 flex-[999_1_500px] flex-col gap-5">
                <span class="{{ $kick }} wf-rise" style="--i:0">What we do / 04 capabilities</span>
                <h1 class="{{ $pop }} wf-rise text-[30px] font-semibold leading-9 tracking-[-.025em] text-[#1E1F5F] sm:text-[38px] sm:leading-[46px] lg:text-[52px] lg:leading-[62px]" style="--i:1">Engineering health<br class="hidden lg:block"> systems that perform,<br class="hidden lg:block"> comply and scale.</h1>
                <p class="wf-rise max-w-[560px] text-lg leading-[29px] text-[#3D4256]" style="--i:2">Four integrated technical capabilities, delivered by one accountable team for regulators, laboratories, hospitals and development partners across East Africa.</p>
                <div class="wf-rise flex flex-wrap gap-3 pt-1" style="--i:3">
                    <a href="#svc-01" class="{{ $btn }} bg-[#1E1F5F] text-white">Explore capabilities</a>
                    <a href="#contact" class="{{ $btn }} bg-white text-[#1E1F5F]">Talk to a specialist</a>
                </div>
            </div>

            <div class="{{ $fig }} wf-rise min-w-0 flex-[1_1_480px] bg-white" style="--i:2">
                <div class="{{ $fl }}"><span>Integrated delivery model</span><span>v2026</span></div>
                <div class="flex w-full flex-col sm:flex-row sm:items-center">
                    <div class="flex min-w-0 flex-1 flex-col gap-3">
                        @foreach([['01','Strategy and QMS','#svc-01'],['02','Program Design and Implementation','#svc-02'],['03','Medical Technologies','#svc-03'],['04','Metrology and Calibration','#svc-04']] as [$n,$t,$h])
                        <a href="{{ $h }}" class="wf-rise flex h-16 items-center gap-3.5 rounded-md border border-[#D5D8E1] bg-white px-4 text-[#1E1F5F] transition hover:border-[#039AC9]" style="--i:{{ $loop->index + 3 }}">
                            <span class="{{ $mono }} text-xs text-[#01617E]">{{ $n }}</span>
                            <span class="{{ $pop }} text-sm font-medium leading-[19px]">{{ $t }}</span>
                        </a>
                        @endforeach
                    </div>
                    <svg aria-hidden="true" class="hidden h-[292px] shrink-0 fill-none stroke-[#1E1F5F] sm:block sm:w-12" viewBox="0 0 64 292" preserveAspectRatio="none" stroke-width="1.5"><path class="wf-p" pathLength="1" d="M0 32H28M0 108H28M0 184H28M0 260H28M28 32V260M28 146H58"/><path class="wf-late" d="M52 140L60 146L52 152" stroke="#039AC9" stroke-width="2"/><circle class="wf-late" cx="28" cy="146" r="3.5" fill="#039AC9" stroke="none"/></svg>
                    <div class="wf-rise mt-3 flex min-h-0 shrink-0 flex-col justify-between gap-4 rounded-md bg-[#1E1F5F] p-4 text-white sm:mt-0 sm:min-h-[292px] sm:basis-[36%] sm:gap-0 sm:self-stretch sm:p-5" style="--i:8">
                        <span class="{{ $mono }} text-xs tracking-[.14em] text-[#9EDFF2]">OUTPUT</span>
                        <b class="{{ $pop }} text-lg leading-6">Your health system</b>
                        <span class="{{ $mono }} text-xs leading-5 text-[#C9CBE0]">quality compliance<br>reliable data<br>accurate results</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Four capability cards, overlapping the hero background (tweak -mt-16 to taste) --}}
    <div data-wf class="relative z-10 -mt-16 px-5 lg:px-8">
        <div class="{{ $wrap }} grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([['#svc-01','01 / QMS','Strategy and Quality Systems','Direction set. Accreditation achieved.'],['#svc-02','02 / PDI','Program Design and Implementation','Funded, delivered, measured.'],['#svc-03','03 / MTD','Medical Technologies','Workflows digitized. Data trusted.'],['#svc-04','04 / MCP','Metrology and Calibration','Instruments traceable. Results defensible.']] as [$h,$c,$t,$d])
            <a href="{{ $h }}" class="wf-rise relative flex flex-col gap-1.5 rounded-lg border border-[#D5D8E1] bg-white p-4 text-[#1E1F5F] shadow-[0_2px_8px_rgba(30,31,95,.06)] transition-shadow duration-200 hover:shadow-[0_8px_20px_rgba(30,31,95,.14)]" style="--i:{{ $loop->index }}">
                <span class="{{ $mono }} mb-1 inline-flex w-max items-center rounded-sm bg-[#039AC9] px-3 py-1.5 text-xs font-bold uppercase leading-none tracking-[.04em] text-white">{{ $c }}</span>
                <b class="{{ $pop }} text-[17px] font-semibold leading-6">{{ $t }}</b>
                <span class="pr-10 text-sm leading-[22px] text-[#3D4256]">{{ $d }}</span>
                <span class="absolute bottom-3 right-3 flex size-9 items-center justify-center rounded-full bg-[#1E1F5F]" aria-hidden="true"><svg class="size-4 fill-none stroke-white" viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M8 7h9v9"/></svg></span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- 01 Strategic Planning and QMS --}}
    <div data-wf id="svc-01" class="{{ $sec }}"><div class="{{ $wrap }} flex flex-col gap-10">
        <div class="wf-rise flex max-w-[760px] flex-col gap-4">
            <div class="flex items-center gap-3.5"><span class="{{ $kick }}">Capability 01</span></div>
            <h2 class="{{ $h2 }}">Strategic Planning and Quality Management Systems</h2>
            <p class="text-[17px] leading-7 text-[#2A2E45]">Board ready strategy and audit ready quality systems, built to the standard your assessor will apply.</p>
            <a class="{{ $more }}" href="{{ route('department.strategic-planning') }}"><span class="{{ $moreIcon }}"><i class="fas fa-arrow-right text-xs" aria-hidden="true"></i></span>Learn more</a>
        </div>
        <div class="flex flex-wrap gap-8">
            <div class="flex min-w-0 flex-[1_1_360px] flex-col border-t-2 border-[#1E1F5F]">
                <div class="{{ $fact }}" style="--i:1"><span class="{{ $fk }}">Scope</span><span class="{{ $fv }}">Strategic plans and reviews, QMS design, internal audit, CAPA closure</span></div>
                <div class="{{ $fact }}" style="--i:2"><span class="{{ $fk }} pt-1.5">Standards</span><span class="flex flex-wrap gap-1.5">@foreach(['ISO 9001:2015','ISO 15189:2022','ISO/IEC 17025:2017','WHO TRS 1052'] as $s)<span class="{{ $chip }}">{{ $s }}</span>@endforeach</span></div>
                <div class="{{ $fact }}" style="--i:3"><span class="{{ $fk }}">Outputs</span><span class="{{ $fv }}">Strategic plan, quality manual, SOP suite, risk register, KPI framework</span></div>
                <div class="{{ $fact }}" style="--i:4"><span class="{{ $fk }}">Clients</span><span class="{{ $fv }}">Regulators, reference laboratories, hospitals, universities</span></div>
            </div>
            <div class="{{ $fig }} wf-rise min-w-0 flex-[999_1_540px] bg-[#FAFBFC]" style="--i:2">
                <span class="{{ $fl }}">Certification pathway</span>
                <div class="wf-path relative grid w-full grid-cols-2 gap-x-3 gap-y-6 pt-1 sm:flex sm:justify-between before:hidden sm:before:block before:absolute before:inset-x-[10%] before:top-[23px] before:h-0.5 before:bg-[#1E1F5F] before:content-['']">
                    @foreach([['P1','Gap analysis','gap report'],['P2','System design','manual + SOPs'],['P3','Implementation','trained staff'],['P4','Internal audit','audit + CAPA log'],['P5','Certification','certificate issued']] as [$c,$t,$o])
                    <div class="relative flex min-w-0 flex-1 flex-col items-center gap-3 px-1 text-center max-sm:last:col-span-2" style="--i:{{ $loop->index }}">
                        <span class="wf-dot {{ $loop->last ? 'wf-final' : '' }} {{ $mono }} flex h-10 w-10 items-center justify-center rounded-full border-2 text-xs font-medium {{ $loop->last ? 'border-[#01617E] bg-[#01617E] text-white' : 'border-[#1E1F5F] bg-white' }}">{{ $c }}</span>
                        <b class="{{ $pop }} break-words text-[13px] font-semibold leading-[19px] xl:text-sm">{{ $t }}</b>
                        <small class="{{ $mono }} text-xs leading-4 text-[#3D4256]">{{ $o }}</small>
                    </div>
                    @endforeach
                </div>
                <div class="flex items-center gap-2.5 border-t border-dashed border-[#D5D8E1] pt-4 text-[13px] leading-5 text-[#2A2E45]"><svg aria-hidden="true" class="wf-spin size-[18px] shrink-0 fill-none stroke-[#039AC9]" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7M21 4v5h-5"/></svg>Sustained through management review and surveillance audits</div>
            </div>
        </div>
    </div></div>

    {{-- 02 Program Design and Implementation (no department route yet: links to contact) --}}
    <div data-wf id="svc-02" class="{{ $sec }} border-y border-[#E3E5EC] bg-[#F7F8FA]"><div class="{{ $wrap }} flex flex-col gap-10">
        <div class="wf-rise flex max-w-[760px] flex-col gap-4">
            <div class="flex items-center gap-3.5"><span class="{{ $kick }}">Capability 02</span></div>
            <h2 class="{{ $h2 }}">Program Design and Implementation</h2>
            <p class="text-[17px] leading-7 text-[#2A2E45]">From evidence to impact. We design fundable health programs, secure resources and manage delivery against measurable results.</p>
            <a class="{{ $more }}" href="#contact"><span class="{{ $moreIcon }}"><i class="fas fa-arrow-right text-xs" aria-hidden="true"></i></span>Discuss a program</a>
        </div>
        <div class="flex flex-wrap gap-8">
            <div class="flex min-w-0 flex-[1_1_360px] flex-col border-t-2 border-[#1E1F5F]">
                <div class="{{ $fact }}" style="--i:1"><span class="{{ $fk }}">Scope</span><span class="{{ $fv }}">Needs assessment, program design, grant writing, implementation, evaluation</span></div>
                <div class="{{ $fact }}" style="--i:2"><span class="{{ $fk }} pt-1.5">Methods</span><span class="flex flex-wrap gap-1.5">@foreach(['Theory of Change','Logframe','RBM','MEL','OECD DAC'] as $s)<span class="{{ $chip }}">{{ $s }}</span>@endforeach</span></div>
                <div class="{{ $fact }}" style="--i:3"><span class="{{ $fk }}">Focus</span><span class="{{ $fv }}">Laboratory systems, AMR, primary health care, climate and health, immunization</span></div>
                <div class="{{ $fact }}" style="--i:4"><span class="{{ $fk }}">Partners</span><span class="{{ $fv }}">Ministries, county governments, NGOs, research consortia, funders</span></div>
            </div>
            <div class="{{ $fig }} wf-rise min-w-0 flex-[999_1_540px] bg-white" style="--i:2">
                <span class="{{ $fl }}">Program management cycle</span>
                @php
                    $node = "wf-step wf-node relative flex h-[76px] items-center justify-center rounded-md border-[1.5px] border-[#1E1F5F] bg-white p-1 text-center font-brand text-xs font-semibold leading-4 sm:p-2 sm:text-sm sm:leading-[19px]";
                @endphp
                {{-- Row 1: 01 > 02 > 03 (down to 04).  Row 2: 06 < 05 < 04.  The loop pill sits in the centre, between 02 and 05. --}}
                <div data-cycle data-speed="2300" class="relative grid w-full grid-cols-3 gap-x-[var(--gx)] gap-y-[var(--gy)] py-2 [--gx:36px] [--gy:76px] sm:[--gx:48px]">
                    <div data-step="1" class="{{ $node }}"><span><small class="{{ $mono }} block text-xs font-medium text-[#01617E]">01</small>Assess</span><i class="wf-arr wf-arr-r" aria-hidden="true"></i></div>
                    <div data-step="2" class="{{ $node }}"><span><small class="{{ $mono }} block text-xs font-medium text-[#01617E]">02</small>Design</span><i class="wf-arr wf-arr-r" aria-hidden="true"></i></div>
                    <div data-step="3" class="{{ $node }}"><span><small class="{{ $mono }} block text-xs font-medium text-[#01617E]">03</small>Resource</span><i class="wf-arr wf-arr-d" aria-hidden="true"></i></div>
                    <div data-step="6" class="{{ $node }}"><span><small class="{{ $mono }} block text-xs font-medium text-[#01617E]">06</small>Learn and Scale</span><i class="wf-arr wf-arr-u" aria-hidden="true"></i></div>
                    <div data-step="5" class="{{ $node }}"><span><small class="{{ $mono }} block text-xs font-medium text-[#01617E]">05</small>Monitor and Evaluate</span><i class="wf-arr wf-arr-l" aria-hidden="true"></i></div>
                    <div data-step="4" class="{{ $node }} wf-solid !border-[#1E1F5F] !bg-[#1E1F5F] text-white"><span><small class="{{ $mono }} block text-xs font-medium text-[#9EDFF2]">04</small>Implement</span><i class="wf-arr wf-arr-l" aria-hidden="true"></i></div>
                    <div class="wf-loop {{ $mono }} absolute left-1/2 top-1/2 flex -translate-x-1/2 -translate-y-1/2 items-center gap-2 whitespace-nowrap rounded-full border border-dashed border-[#B9BDCB] bg-white px-4 py-2 text-xs tracking-[.08em] text-[#3D4256] sm:px-6 sm:py-2.5"><i class="fas fa-sync-alt text-[#039AC9]" aria-hidden="true"></i>ADAPTIVE LOOP</div>
                </div>
            </div>
        </div>
    </div></div>

    {{-- 03 Medical Technologies --}}
    <div data-wf id="svc-03" class="{{ $sec }}"><div class="{{ $wrap }} flex flex-col gap-10">
        <div class="wf-rise flex max-w-[760px] flex-col gap-4">
            <div class="flex items-center gap-3.5"><span class="{{ $kick }}">Capability 03</span></div>
            <h2 class="{{ $h2 }}">Medical Technologies and Digital Health</h2>
            <p class="text-[17px] leading-7 text-[#2A2E45]">Information systems engineered around real facility workflows, connecting instruments, people and national reporting in one secure layer.</p>
            <a class="{{ $more }}" href="{{ route('department.medical-technologies') }}"><span class="{{ $moreIcon }}"><i class="fas fa-arrow-right text-xs" aria-hidden="true"></i></span>Learn more</a>
        </div>
        <div class="{{ $fig }} wf-rise bg-[#FAFBFC]" style="--i:1">
            <span class="{{ $fl }}">Reference architecture</span>
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex min-w-0 flex-[1_1_220px] flex-col gap-2.5"><span class="{{ $mono }} text-xs font-semibold tracking-[.12em] text-[#3D4256]">INPUTS</span>
                    @foreach([['Laboratory analyzers','LIS2-A2'],['Registers and EMR','HL7 FHIR'],['Field inspections','mobile']] as [$a,$b])
                    <div class="wf-rise flex justify-between gap-3 rounded-md border border-[#D5D8E1] bg-white px-4 py-3.5 text-sm font-medium" style="--i:{{ $loop->index + 2 }}"><span>{{ $a }}</span><small class="{{ $mono }} text-xs text-[#3D4256]">{{ $b }}</small></div>
                    @endforeach
                </div>
                <span class="wf-arrow hidden text-[22px] lg:block" aria-hidden="true">→</span>
                <div class="wf-rise flex min-w-0 flex-[1.3_1_280px] flex-col gap-4 rounded-lg bg-[#1E1F5F] p-6 text-white" style="--i:3">
                    <span class="{{ $mono }} text-xs tracking-[.12em] text-[#9EDFF2]">GENYRA PLATFORM LAYER</span>
                    <div data-cycle data-speed="2100" class="grid grid-cols-2 gap-2">@foreach(['LIMS','HMIS','Inspection engine','Audit trail'] as $s)<span data-step="{{ $loop->iteration }}" class="wf-step wf-tile {{ $pop }} rounded border border-[#3B3D7A] p-3 text-sm font-medium leading-[18px]">{{ $s }}</span>@endforeach</div>
                    <small class="{{ $mono }} text-xs leading-[18px] text-[#C9CBE0]">role based access / encrypted / Kenya DPA 2019 compliant design</small>
                </div>
                <span class="wf-arrow hidden text-[22px] lg:block" aria-hidden="true">→</span>
                <div class="flex min-w-0 flex-[1_1_220px] flex-col gap-2.5"><span class="{{ $mono }} text-xs font-semibold tracking-[.12em] text-[#3D4256]">OUTPUTS</span>
                    @foreach([['Management dashboards','real time'],['National reporting','DHIS2'],['Regulator reports','auto scored']] as [$a,$b])
                    <div class="wf-rise flex justify-between gap-3 rounded-md border border-[#D5D8E1] bg-white px-4 py-3.5 text-sm font-medium" style="--i:{{ $loop->index + 4 }}"><span>{{ $a }}</span><small class="{{ $mono }} text-xs text-[#3D4256]">{{ $b }}</small></div>
                    @endforeach
                </div>
            </div>
            <div data-cycle data-speed="2400" class="{{ $mono }} flex flex-wrap border-t border-dashed border-[#D5D8E1] pt-[18px]">
                @foreach(['Discover','Build in sprints','Validate (UAT)','Deploy and train','Support under SLA'] as $s)
                <span data-step="{{ $loop->iteration }}" class="wf-life flex-[1_1_150px] py-1 text-xs leading-[18px] text-[#3D4256]"><b class="font-normal text-[#01617E]">{{ sprintf('%02d', $loop->iteration) }}</b> {{ $s }}</span>
                @endforeach
            </div>
        </div>
    </div></div>

    {{-- 04 Metrology --}}
    <div data-wf id="svc-04" class="{{ $sec }} border-y border-[#E3E5EC] bg-[#F7F8FA]"><div class="{{ $wrap }} flex flex-col gap-10">
        <div class="wf-rise flex max-w-[760px] flex-col gap-4">
            <div class="flex items-center gap-3.5"><span class="{{ $kick }}">Capability 04</span></div>
            <h2 class="{{ $h2 }}">Metrology, Calibration and Preventive Maintenance</h2>
            <p class="text-[17px] leading-7 text-[#2A2E45]">On site calibration, maintenance and repair with an unbroken traceability chain, so every result your laboratory releases is defensible.</p>
            <a class="{{ $more }}" href="{{ route('department.metrology') }}"><span class="{{ $moreIcon }}"><i class="fas fa-arrow-right text-xs" aria-hidden="true"></i></span>Learn more</a>
        </div>
        <div class="{{ $fig }} wf-rise bg-white" style="--i:1">
            <span class="{{ $fl }}">Metrological traceability chain</span>
            <div class="flex w-full flex-col gap-3">
                <div data-cycle data-speed="2300" class="flex w-full flex-wrap sm:flex-nowrap">
                    @foreach([['L0','SI units','definition'],['L1','National metrology institute','primary standards'],['L2','Accredited reference lab','reference standards'],['L3','Genyra metrology','working standards'],['L4','Your instrument','certificate + label']] as [$c,$t,$o])
                    <div data-step="{{ $loop->iteration }}" class="wf-step wf-cell wf-rise flex min-w-0 basis-1/2 flex-col gap-1.5 break-words border border-[#D5D8E1] px-2.5 py-3.5 sm:flex-1 sm:basis-0 sm:border-l-0 sm:first:border-l sm:first:rounded-l-md sm:last:rounded-r-md sm:last:border-[1.5px] sm:last:border-[#039AC9] {{ $loop->iteration === 4 ? '!border-[#1E1F5F] bg-[#1E1F5F] text-white' : '' }}" style="--i:{{ $loop->index + 2 }}">
                        <span class="{{ $mono }} text-xs {{ $loop->iteration === 4 ? 'text-[#9EDFF2]' : 'text-[#01617E]' }}">{{ $c }}</span>
                        <b class="{{ $pop }} text-sm font-semibold leading-[19px]">{{ $t }}</b>
                        <small class="{{ $mono }} text-xs {{ $loop->iteration === 4 ? 'text-[#C9CBE0]' : 'text-[#3D4256]' }}">{{ $o }}</small>
                    </div>
                    @endforeach
                </div>
                <div class="{{ $mono }} flex flex-col items-start gap-1 text-xs text-[#3D4256] sm:flex-row sm:items-center sm:gap-3"><span>lower uncertainty</span><i class="wf-flowline hidden h-px flex-1 bg-[#B9BDCB] sm:block"></i><span>unbroken comparison chain</span></div>
            </div>
            <div class="flex flex-wrap gap-6 border-t border-dashed border-[#D5D8E1] pt-5">
                <div class="flex min-w-0 flex-[1_1_380px] flex-col gap-3"><span class="{{ $mono }} text-xs font-semibold tracking-[.12em] text-[#3D4256]">MEASURED PARAMETERS</span>
                    <div class="flex flex-wrap gap-1.5">@foreach(['Volume / µL','Mass / mg','Temperature / °C','Speed / rpm','Time / s','Airflow / m·s⁻¹','Pressure / kPa','Absorbance / AU'] as $p)<span class="{{ $chip }} wf-rise !px-2.5 !py-1.5" style="--i:{{ $loop->index }}">{{ $p }}</span>@endforeach</div>
                </div>
                <div class="flex min-w-0 flex-[1_1_340px] flex-col gap-3"><span class="{{ $mono }} text-xs font-semibold tracking-[.12em] text-[#3D4256]">SERVICE CYCLE</span>
                    <div data-cycle data-speed="1900" class="{{ $pop }} flex flex-wrap items-center gap-1.5 text-[13px] font-medium leading-[18px]">@foreach(['Inventory','Schedule','Calibrate','Certify','Recall'] as $s)<span data-step="{{ $loop->iteration }}" class="wf-step wf-svc rounded-full px-2.5 py-0.5">{{ $s }}</span>@unless($loop->last)<i class="wf-arrow not-italic text-[#039AC9]" aria-hidden="true">→</i>@endunless @endforeach</div>
                    <p class="text-[13px] leading-5 text-[#2A2E45]">Calibration, PPM contracts, repairs and IQ/OQ/PQ support. Procedures aligned with ISO/IEC 17025:2017.</p>
                </div>
            </div>
        </div>
    </div></div>

    {{-- Engagement protocol --}}
    <div data-wf class="px-5 py-14 lg:px-8 lg:py-20"><div class="{{ $wrap }}">
        <div class="wf-rise mb-10 flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-3"><span class="{{ $kick }}">Engagement protocol</span><h2 class="{{ $pop }} text-[28px] font-semibold leading-9 tracking-[-.02em] text-[#1E1F5F] lg:text-[32px] lg:leading-10">One process across every capability</h2></div>
            <a href="#institute" class="{{ $pop }} text-sm font-medium text-[#1E1F5F]">Training via Genyra Institute <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="wf-proto relative grid grid-cols-2 gap-6 lg:grid-cols-4 lg:before:absolute lg:before:inset-x-0 lg:before:top-[7px] lg:before:h-px lg:before:bg-[#D5D8E1] lg:before:content-[''] lg:after:absolute lg:after:inset-x-0 lg:after:top-[7px] lg:after:h-px lg:after:bg-[#1E1F5F] lg:after:content-['']">
            @foreach([['T0','Consult','Objectives, constraints, timelines.'],['T1','Scope and quote','Work plan, team, fixed pricing.'],['T2','Deliver','Named lead, milestone reporting.'],['T3','Handover','Knowledge transfer and aftercare.']] as [$c,$t,$d])
            <div class="relative flex flex-col gap-3" style="--i:{{ $loop->index }}"><i class="wf-pop {{ $loop->last ? 'wf-last' : '' }} relative z-10 size-[15px] rounded-full {{ $loop->last ? 'bg-[#039AC9]' : 'bg-[#1E1F5F]' }}"></i><span class="wf-rise {{ $mono }} text-xs text-[#01617E]">{{ $c }}</span><b class="wf-rise {{ $pop }} text-base font-semibold leading-[22px]">{{ $t }}</b><span class="wf-rise text-sm leading-[21px] text-[#3D4256]">{{ $d }}</span></div>
            @endforeach
        </div>
    </div></div>

    {{-- CTA --}}
    <div data-wf class="bg-[#1E1F5F] px-5 py-16 text-white lg:px-8 lg:py-20"><div class="{{ $wrap }} flex flex-wrap items-center justify-between gap-8">
        <div class="wf-rise flex min-w-0 flex-[999_1_480px] flex-col gap-3">
            <span class="{{ $mono }} text-xs tracking-[.16em] text-[#9EDFF2]">THINK • INNOVATE • SOLVE</span>
            <h2 class="{{ $pop }} text-[28px] font-semibold leading-9 tracking-[-.02em] text-white lg:text-4xl lg:leading-[44px]">Scope your project with a specialist.</h2>
            <span class="{{ $mono }} break-words text-[13px] leading-[22px] text-[#C9CBE0]">info@genyragroup.com &nbsp;/&nbsp; calibration@genyragroup.com &nbsp;/&nbsp; +254 735 553 500</span>
        </div>
        <div class="wf-rise flex flex-[1_1_260px] flex-col gap-2.5" style="--i:2">
            <a class="{{ $btn }} justify-center border-white bg-white font-semibold text-[#1E1F5F]" href="mailto:info@genyragroup.com">Request a consultation</a>
            <a class="{{ $btn }} justify-center border-[#4A4C8A] text-white" href="tel:+254735553500">Call +254 735 553 500</a>
        </div>
    </div></div>

</section>

<script>
(function () {
    var root = document.getElementById('business-lines');
    if (!root) return;
    root.classList.add('wf-js');

    var blocks = root.querySelectorAll('[data-wf]');
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Looping "current step" highlight for [data-cycle] groups (children carry data-step="1..n")
    function startCycle(group) {
        if (group._wfTimer) return;
        var steps = Array.prototype.slice.call(group.querySelectorAll('[data-step]'))
            .sort(function (a, b) { return a.dataset.step - b.dataset.step; });
        if (!steps.length) return;
        var i = 0, speed = parseInt(group.dataset.speed, 10) || 2300;
        function tick() {
            steps.forEach(function (s) { s.classList.remove('is-hot'); });
            steps[i].classList.add('is-hot');
            i = (i + 1) % steps.length;
        }
        group._wfSteps = steps;
        group._wfStart = setTimeout(function () { tick(); group._wfTimer = setInterval(tick, speed); }, 1500);
        group._wfTimer = group._wfTimer || 1;
    }
    function stopCycle(group) {
        clearTimeout(group._wfStart);
        clearInterval(group._wfTimer);
        group._wfTimer = null;
        (group._wfSteps || []).forEach(function (s) { s.classList.remove('is-hot'); });
    }

    if (reduce || !('IntersectionObserver' in window)) {
        blocks.forEach(function (b) { b.classList.add('is-in'); });
        return;
    }

    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            var cycles = e.target.querySelectorAll('[data-cycle]');
            if (e.isIntersecting) {
                e.target.classList.add('is-in');
                cycles.forEach(startCycle);
            } else {
                cycles.forEach(stopCycle);
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });

    blocks.forEach(function (b) { io.observe(b); });
})();
</script>


<!-- About Section -->
{{-- 
    About Section
    Logo colours used (swap if you want to fine-tune):
      Navy  #1b2a6b
      Cyan  #19a7e0
--}}
<section id="about" class="bg-white">

    {{-- ============ 1. Vision / Mission / Our Story cards ============ --}}
    <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid gap-6 md:grid-cols-3">

            {{-- Vision --}}
            <a href="{{ route('vission-mission') }}"  
               class="group relative flex items-start gap-4 px-4 pt-4 pb-7 focus:outline-none">

                {{-- Hover line --}}
                <span class="pointer-events-none absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-[#19a7e0]
                             transition-transform duration-300 ease-out
                             group-hover:scale-x-100 group-focus-visible:scale-x-100"></span>

                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full
                             bg-[#19a7e0]/10 text-[#1b2a6b] transition-colors group-hover:bg-[#19a7e0] group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </span>
                <span>
                    <span class="block text-base font-semibold text-[#1b2a6b]">Our Vision</span>
                    <span class="mt-1 block text-sm leading-relaxed text-slate-600">
                        To be the most trusted and preferred partner for healthcare solutions in Africa.
                    </span>
                </span>
            </a>

            {{-- Mission --}}
            <a href="{{ route('vission-mission') }}" 
               class="group relative flex items-start gap-4 px-4 pt-4 pb-7 focus:outline-none">

                {{-- Hover line --}}
                <span class="pointer-events-none absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-[#19a7e0]
                             transition-transform duration-300 ease-out
                             group-hover:scale-x-100 group-focus-visible:scale-x-100"></span>

                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full
                             bg-[#19a7e0]/10 text-[#1b2a6b] transition-colors group-hover:bg-[#19a7e0] group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </span>
                <span>
                    <span class="block text-base font-semibold text-[#1b2a6b]">Our Mission</span>
                    <span class="mt-1 block text-sm leading-relaxed text-slate-600">
                        Delivering innovative, reliable and world-class healthcare solutions that improve patient outcomes.
                    </span>
                </span>
            </a>

            {{-- Our Story --}}
            <a href="{{ route('our-story') }}"  
               class="group relative flex items-start gap-4 px-4 pt-4 pb-7 focus:outline-none">

                {{-- Hover line --}}
                <span class="pointer-events-none absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-[#19a7e0]
                             transition-transform duration-300 ease-out
                             group-hover:scale-x-100 group-focus-visible:scale-x-100"></span>

                <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full
                             bg-[#19a7e0]/10 text-[#1b2a6b] transition-colors group-hover:bg-[#19a7e0] group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </span>
                <span>
                    <span class="block text-base font-semibold text-[#1b2a6b]">Our Story</span>
                    <span class="mt-1 block text-sm leading-relaxed text-slate-600">
                        How genyra Group grew into a trusted healthcare partner across East Africa.
                    </span>
                </span>
            </a>

        </div>
    </div>

    {{-- ============ 2. Dark image band + overlapping About card ============ --}}
    <div class="relative">

        {{-- Dark band (your small black section image) --}}
        <div class="relative h-56 sm:h-64 lg:h-72 w-full bg-[#0f1733] bg-cover bg-center"
             style="background-image: url('{{ asset('images/striped.png') }}');">
            {{-- Navy tint so the band always reads dark, even if the image is light --}}
            <div class="absolute inset-0 bg-[#1b2a6b]/50"></div>
        </div>

        {{-- Card that sits on top of the band --}}
        <div class="relative z-10 mx-auto -mt-28 max-w-7xl px-4 pb-16 sm:-mt-32 sm:px-6 lg:-mt-36 lg:px-8">
            <div class="grid overflow-hidden bg-white shadow-2xl shadow-[#1b2a6b]/20 md:grid-cols-2">

                {{-- Image --}}
                <div class="relative min-h-[280px] md:min-h-[520px]">
                    <img src="{{ asset('images/about.jpeg') }}"
                         alt="Genyra Group laboratory"
                         class="absolute inset-0 h-full w-full object-cover"
                         onerror="this.src='https://images.pexels.com/photos/3786126/pexels-photo-3786126.jpeg?auto=compress&cs=tinysrgb&w=1200'">
                    {{-- Cyan accent edge, picks up the logo --}}
                    <div class="absolute inset-y-0 left-0 w-1.5 bg-[#19a7e0]"></div>
                </div>

                {{-- Text --}}
                <div class="flex flex-col justify-center p-8 sm:p-10 lg:p-14">
                    <h2 class="text-3xl font-bold uppercase tracking-tight text-[#1b2a6b] md:text-4xl">
                        About Genyra Group
                    </h2>
                    <div class="mt-4 h-1 w-14 bg-[#19a7e0]"></div>

                    <h3 class="mt-6 text-lg font-semibold text-slate-800">
                        Leading Healthcare Solutions Provider in East Africa
                    </h3>

                    <p class="mt-4 text-sm leading-7 text-slate-600 sm:text-base">
                        genyra Group is East Africa's leading provider of healthcare solutions, specializing in
                        laboratory equipment &amp; consumables, general medical supplies, healthcare strategic
                        planning &amp; systems development, and calibration services. We serve hospitals, research
                        institutions, diagnostic laboratories, pharmaceutical companies and healthcare facilities
                        across the region.
                    </p>
                    <p class="mt-4 text-sm leading-7 text-slate-600 sm:text-base">
                        With a proven track record of successful implementations and a commitment to quality,
                        genyra Group is a trusted partner for organizations seeking to enhance patient care,
                        improve operational efficiency and achieve regulatory compliance.
                    </p>

                    <div class="mt-8">
                        <a href="#contact"
                           class="inline-flex items-center justify-center bg-[#1b2a6b] px-8 py-3 text-sm font-semibold text-white
                                  transition-colors hover:bg-[#19a7e0] focus:outline-none focus-visible:ring-2
                                  focus-visible:ring-[#19a7e0] focus-visible:ring-offset-2">
                            Get in Touch
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>

@php
$instituteCourses = [
    [
        'title' => 'Biosafety & Biosecurity: Laboratory and Field Practice',
        'text' => 'Biological risk levels, containment, protective equipment and emergency protocols for BSL 1–3 work.',
        'image' => 'https://images.pexels.com/photos/4033148/pexels-photo-4033148.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'alt' => 'Scientist in protective gear working safely in a laboratory',
        'url' => 'https://academy.genyragroup.com/course/view.php?id=2',
    ],
    [
        'title' => 'Applied Molecular Diagnostics',
        'text' => 'DNA and RNA extraction, PCR and qPCR, sequencing and assay validation for clinical settings.',
        'image' => 'https://images.pexels.com/photos/2280571/pexels-photo-2280571.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'alt' => 'Scientist working with molecular laboratory equipment',
        'url' => 'https://academy.genyragroup.com/course/view.php?id=4',
    ],
    [
        'title' => 'Antimicrobial Resistance Surveillance & Stewardship',
        'text' => 'Design AMR surveillance programmes and apply stewardship principles in clinical practice.',
        'image' => 'https://images.pexels.com/photos/3938022/pexels-photo-3938022.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'alt' => 'Laboratory instruments used in microbiology work',
        'url' => 'https://academy.genyragroup.com/course/view.php?id=10',
    ],
    [
        'title' => 'Vaccine Development, Handling & Cold Chain Management',
        'text' => 'From vaccine development to storage, cold chain monitoring and last-mile delivery.',
        'image' => 'https://images.pexels.com/photos/3985163/pexels-photo-3985163.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'alt' => 'Healthcare worker preparing a vaccine dose',
        'url' => 'https://academy.genyragroup.com/course/view.php?id=11',
    ],
];
@endphp

<section id="institute-courses" class="bg-[#f4f4f4] py-14 font-sans lg:py-20" aria-labelledby="institute-courses-title">
    {{-- Same container as the What We Do sections: px-5 lg:px-8 outside, max-w-[1200px] mx-auto inside --}}
    <div class="px-5 lg:px-8">
        <div class="mx-auto max-w-[1200px]">
            <p class="text-sm font-semibold text-[#0098c8]">Genyra Institute</p>
            <h2 id="institute-courses-title" class="mt-1 text-2xl font-semibold text-[#181858] md:text-3xl">
                Practical courses ready for your teams.
            </h2>
        </div>
    </div>

    <div class="mt-8" data-institute-carousel>
        {{-- Viewport: full width so the next card peeks in from the right edge --}}
        <div class="overflow-hidden" data-viewport>
            {{-- Left padding = the same edge as the 1200px container above (never less than the page gutter) --}}
            <div
                data-track
                class="relative flex gap-8 pl-[max(1.25rem,calc((100%_-_1200px)/2))] transition-transform duration-500 ease-out will-change-transform lg:pl-[max(2rem,calc((100%_-_1200px)/2))]"
            >
                @foreach ($instituteCourses as $course)
                    <article
                        data-card
                        class="relative h-[400px] w-[calc(100%-3rem)] shrink-0 overflow-hidden rounded bg-[#101040] md:w-[58%]"
                    >
                        <img
                            src="{{ $course['image'] }}"
                            alt="{{ $course['alt'] }}"
                            loading="lazy"
                            class="absolute inset-0 h-full w-full object-cover"
                        >

                        {{-- Fade to black at the bottom --}}
                        <div
                            class="absolute inset-x-0 bottom-0 h-[65%] bg-gradient-to-t from-[#101040] via-[#101040]/85 to-transparent"
                            aria-hidden="true"
                        ></div>

                        <div class="absolute inset-x-0 bottom-0 p-6 text-white md:px-8 md:pb-8">
                            <h3 class="text-2xl font-semibold leading-tight">{{ $course['title'] }}</h3>
                            <p class="mt-2 max-w-[560px] text-base leading-snug md:text-lg">{{ $course['text'] }}</p>

                            <a
                                href="{{ $course['url'] }}"
                                target="_blank" rel="noopener"
                                class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#0098c8] px-4 py-2.5 text-xs font-bold text-white transition-colors hover:bg-[#007fa8] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#101040]"
                            >
                                Enrol now
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Dots --}}
        <div class="mt-12 flex items-center justify-center gap-2.5" role="tablist" aria-label="Course slides" data-dots>
            @foreach ($instituteCourses as $i => $course)
                <button
                    type="button"
                    role="tab"
                    aria-label="Show course {{ $i + 1 }}"
                    data-dot
                    class="h-2 w-2 rounded-full bg-[#a8a8b8] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0098c8] focus-visible:ring-offset-2"
                ></button>
            @endforeach
        </div>
    </div>
</section>


<script>
(() => {
    const root = document.querySelector('[data-institute-carousel]');
    if (!root) return;

    const viewport = root.querySelector('[data-viewport]');
    const track = root.querySelector('[data-track]');
    const cards = Array.from(root.querySelectorAll('[data-card]'));
    const dots = Array.from(root.querySelectorAll('[data-dot]'));
    if (!viewport || !track || !cards.length) return;

    const AUTOPLAY_MS = 5000;
    // Set to true if you want autoplay disabled for users with "reduce motion" turned on
    const RESPECT_REDUCED_MOTION = false;
    const reducedMotion = RESPECT_REDUCED_MOTION &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let page = 0;
    let timer = null;
    let hovering = false;

    const render = () => {
        let offset = 0;
        if (page > 0) {
            const card = cards[page];
            offset = card.offsetLeft - (viewport.clientWidth - card.offsetWidth) / 2;
        }
        track.style.transform = `translateX(${-offset}px)`;

        dots.forEach((dot, i) => {
            const active = i === page;
            dot.classList.toggle('bg-[#0098c8]', active);
            dot.classList.toggle('bg-[#a8a8b8]', !active);
            dot.setAttribute('aria-selected', active ? 'true' : 'false');
        });
    };

    const go = (i) => {
        page = Math.max(0, Math.min(i, cards.length - 1));
        render();
    };

    const next = () => go(page >= cards.length - 1 ? 0 : page + 1);

    const stop = () => {
        clearInterval(timer);
        timer = null;
    };

    const start = () => {
        stop();
        if (reducedMotion || cards.length < 2 || hovering || document.hidden) return;
        timer = setInterval(next, AUTOPLAY_MS);
    };

    dots.forEach((dot, i) => dot.addEventListener('click', () => { go(i); start(); }));

    // Pause only while a mouse is over the cards (not the dots area below)
    viewport.addEventListener('mouseenter', () => { hovering = true; stop(); });
    viewport.addEventListener('mouseleave', () => { hovering = false; start(); });

    // Pause for keyboard focus only (clicking a dot shouldn't freeze autoplay)
    root.addEventListener('focusin', (e) => {
        if (e.target.matches(':focus-visible')) stop();
    });
    root.addEventListener('focusout', start);

    document.addEventListener('visibilitychange', start);

    // Touch swipe
    let startX = null;
    viewport.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
        stop();
    }, { passive: true });
    viewport.addEventListener('touchend', (e) => {
        if (startX !== null) {
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 50) go(page + (dx < 0 ? 1 : -1));
            startX = null;
        }
        start();
    });

    window.addEventListener('resize', render);
    render();
    start();
})();
</script>

<!-- News & Updates and Notice Board -->
<section id="news-notices" class="relative overflow-hidden px-5 py-4 lg:px-8 lg:py-20"
         style="background: linear-gradient(165deg, #f0f7fc 0%, #eef1f8 45%, #f7f9fc 100%);">
    <div class="pointer-events-none absolute inset-0 opacity-[0.035]"
         style="background-image: radial-gradient(#22235a 1px, transparent 1px); background-size: 22px 22px;"></div>

    <div class="relative mx-auto max-w-[1200px]">
        <div class="mb-6 md:mb-8">
            <div class="category-label mb-2" style="color: #1BA0D8;">Stay informed</div>
            <h2 class="text-3xl md:text-4xl font-bold text-[#22235a]">News &amp; Updates</h2>
        </div>

        {{-- Top module: featured + notice (magazine lead) --}}
        <div class="grid lg:grid-cols-3 gap-6 lg:gap-8 items-stretch">
            <div class="lg:col-span-2">
                @if($latestNews)
                    @php
                        $featuredCategory = $latestNews->categories->first()?->name ?? 'News';
                        $featuredDate = optional($latestNews->published_at)->format('M j, Y')
                            ?? optional($latestNews->created_at)->format('M j, Y');
                        $featuredExcerpt = $latestNews->excerpt
                            ?: \Illuminate\Support\Str::limit(strip_tags($latestNews->content), 140);
                    @endphp

                    <article class="featured-news-card group h-full">
                        <a href="{{ route('news.readmore', $latestNews->slug) }}" class="featured-news-card__media">
                            @if($latestNews->main_image)
                                <img src="{{ asset('storage/' . $latestNews->main_image) }}"
                                     alt="{{ $latestNews->title }}"
                                     class="featured-news-card__image">
                            @else
                                <div class="featured-news-card__fallback">
                                    <span>genyra</span>
                                </div>
                            @endif
                        </a>

                        <div class="featured-news-card__body">
                            <div class="featured-news-card__meta">
                                <span class="featured-news-card__chip">{{ $featuredCategory }}</span>
                                <time datetime="{{ optional($latestNews->published_at ?? $latestNews->created_at)->toDateString() }}">{{ $featuredDate }}</time>
                            </div>
                            <h3 class="featured-news-card__title">
                                <a href="{{ route('news.readmore', $latestNews->slug) }}">{{ $latestNews->title }}</a>
                            </h3>
                            <p class="featured-news-card__excerpt">{{ $featuredExcerpt }}</p>
                            <a href="{{ route('news.readmore', $latestNews->slug) }}" class="featured-news-card__cta">
                                Read story
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </article>
                @else
                    <div class="featured-news-card featured-news-card--empty">
                        <img src="{{ asset('images/logo.jpeg') }}" alt="" class="featured-news-card__empty-logo" aria-hidden="true">
                        <p class="featured-news-card__empty-title">No news published yet</p>
                        <p class="featured-news-card__empty-text">Check back soon for updates from genyra Group.</p>
                    </div>
                @endif
            </div>

            {{-- Notice Board --}}
            <aside class="lg:sticky lg:top-8 h-full">
                <div class="notice-board-card h-full">
                    <div class="notice-board-card__header">
                        <span class="notice-board-card__pin" aria-hidden="true"></span>
                        <div>
                            <p class="notice-board-card__eyebrow">Notice board</p>
                            <h2 class="notice-board-card__heading">Announcements</h2>
                        </div>
                    </div>

                    @if($poster)
                        <button type="button"
                                class="notice-board-card__media"
                                data-notice-lightbox
                                data-notice-src="{{ $poster->image_url }}"
                                data-notice-title="{{ $poster->title }}"
                                aria-label="View notice full size">
                            <img src="{{ $poster->image_url }}"
                                 alt="{{ $poster->title ?: 'Notice board poster' }}"
                                 class="notice-board-card__image">
                        </button>

                        <div class="notice-board-card__body">
                            @if($poster->title)
                                <h3 class="notice-board-card__title">{{ $poster->title }}</h3>
                            @endif
                            @if($poster->description)
                                <p class="notice-board-card__desc">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($poster->description), 110) }}
                                </p>
                            @endif
                            <button type="button"
                                    class="notice-board-card__cta"
                                    data-notice-lightbox
                                    data-notice-src="{{ $poster->image_url }}"
                                    data-notice-title="{{ $poster->title }}">
                                View full size
                            </button>
                        </div>
                    @else
                        <div class="notice-board-card__empty">
                            <img src="{{ asset('images/logo.jpeg') }}"
                                 alt=""
                                 class="notice-board-card__empty-logo"
                                 aria-hidden="true">
                            <p class="notice-board-card__empty-title">No notices posted</p>
                            <p class="notice-board-card__empty-text">Check back for important announcements from genyra Group.</p>
                        </div>
                    @endif
                </div>
            </aside>
        </div>

        {{-- Theme cards strip: exactly 4 from backend --}}
        @if($latestFour->isNotEmpty())
            @php
                $newsCardColors = ['#22235a', '#1BA0D8', '#6a1b9a', '#e65100'];
            @endphp
            <div class="mt-14 md:mt-16 pt-10 border-t border-[#22235a]/10">
                <ul class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-5">
                    @foreach($latestFour as $index => $news)
                        @php
                            $newsCategory = $news->categories->first()?->name ?? 'News';
                            $newsExcerpt = $news->excerpt
                                ?: \Illuminate\Support\Str::limit(strip_tags($news->content), 100);
                            $cardColor = $newsCardColors[$index % count($newsCardColors)];
                            $categorySlug = $news->categories->first()?->slug;
                        @endphp
                        <li class="h-full">
                            <article class="news-theme-card" style="--card-color: {{ $cardColor }};">
                                <a href="{{ route('news.readmore', $news->slug) }}" class="news-theme-card__media block" aria-label="{{ $news->title }}">
                                    @if($news->main_image)
                                        <img src="{{ asset('storage/' . $news->main_image) }}"
                                             alt="{{ $news->title }}">
                                    @else
                                        <div class="absolute inset-0 flex items-center justify-center"
                                             style="background: linear-gradient(145deg, {{ $cardColor }}, #22235a);">
                                            <span class="relative z-10 text-white/85 text-xs uppercase tracking-widest">genyra</span>
                                        </div>
                                    @endif
                                    <span class="news-theme-card__tint" aria-hidden="true"></span>
                                </a>

                                <div class="news-theme-card__body">
                                    <h4 class="news-theme-card__title">
                                        <a href="{{ route('news.readmore', $news->slug) }}">{{ $news->title }}</a>
                                    </h4>
                                    <p class="news-theme-card__excerpt">{{ $newsExcerpt }}</p>
                                    <span class="news-theme-card__category">{{ $newsCategory }}</span>
                                    <div class="news-theme-card__actions">
                                        <a href="{{ route('news.readmore', $news->slug) }}"
                                           class="news-theme-card__btn news-theme-card__btn--primary">
                                            Read article
                                        </a>
                                        <a href="{{ $categorySlug ? route('news', ['category' => $categorySlug]) : route('news') }}"
                                           class="news-theme-card__btn news-theme-card__btn--secondary">
                                            More in {{ $newsCategory }}
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-12 flex justify-center sm:justify-start">
            <a href="{{ route('news') }}"
               class="inline-flex items-center gap-3 border border-[#22235a] px-8 py-4 text-sm font-semibold uppercase tracking-widest text-[#22235a] hover:bg-[#22235a] hover:text-white transition-colors duration-300">
                View all news
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="px-5 py-4 lg:px-8 lg:py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="mx-auto max-w-[1200px]">
          <!-- Section Header -->
        <div class="max-w-3xl mb-[15px]">
            <div class="text-xs font-semibold uppercase tracking-widest text-blue-600 mb-4"> Get In Touch</div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-700 mb-6 leading-tight">
                Contact Us
            </h2>
            <p class="text-md md:text-xl text-gray-600 leading-relaxed">
                We are ready to assist you with your healthcare solutions needs
            </p>
        </div>


        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div class="space-y-8">
                <!-- Head Office -->
                <div class="bg-white p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-2 text-gray-700">Head Office</h3>
                            <p class="text-gray-600 leading-relaxed">
                                P.O. Box 43844, 00100<br/>
                                Nairobi, Kenya
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Phone -->
                <div class="bg-white p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-2 text-gray-700">Telephone</h3>
                            <p class="text-gray-600">
                                <span class="font-semibold">Main:</span> <a href="tel:+254735553500" class="hover:text-blue-600 transition-colors">+254 735 553 500</a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Email -->
                <div class="bg-white p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="w-full">
                            <h3 class="font-bold text-lg mb-3 text-gray-700">Email Addresses</h3>
                            <div class="space-y-2 text-gray-600">
                                <p><span class="font-semibold">General:</span> <a href="mailto:info@genyragroup.com" class="hover:text-blue-600 transition-colors">info@genyragroup.com</a></p>
                                <p><span class="font-semibold">Sales:</span> <a href="mailto:sales@genyragroup.com" class="hover:text-blue-600 transition-colors">sales@genyragroup.com</a></p>
                                <p><span class="font-semibold">Support:</span> <a href="mailto:support@genyragroup.com" class="hover:text-blue-600 transition-colors">support@genyragroup.com</a></p>
                                <p><span class="font-semibold">Calibration:</span> <a href="mailto:calibration@genyragroup.com" class="hover:text-blue-600 transition-colors">calibration@genyragroup.com</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="bg-white p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-3 text-gray-700">Business Hours</h3>
                            <div class="text-gray-600 space-y-1">
                                <p><span class="font-semibold">Monday - Friday:</span> 8:00 AM - 5:00 PM</p>
                                <p><span class="font-semibold">Saturday:</span> 9:00 AM - 1:00 PM</p>
                                <p><span class="font-semibold">Sunday & Public Holidays:</span> Closed</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="bg-white p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path>
                            </svg>
                        </div>
                        <div class="w-full">
                            <h3 class="font-bold text-lg mb-3 text-gray-700">Social Media</h3>
                            <div class="flex space-x-4">
                                <a href="https://linkedin.com/company/genyra-group" target="_blank" class="w-10 h-10 bg-gray-100 hover:bg-blue-600 rounded-lg flex items-center justify-center transition-colors group">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                    </svg>
                                </a>
                                <a href="https://twitter.com/genyragroup" target="_blank" class="w-10 h-10 bg-gray-100 hover:bg-blue-400 rounded-lg flex items-center justify-center transition-colors group">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
                                    </svg>
                                </a>
                                <a href="https://facebook.com/genyraGroupBank" target="_blank" class="w-10 h-10 bg-gray-100 hover:bg-blue-700 rounded-lg flex items-center justify-center transition-colors group">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <div class="bg-white p-8 lg:p-10 rounded-xl shadow-md">
                    <h3 class="text-3xl font-bold mb-2 text-gray-700">Send us a Message</h3>
                    <p class="text-gray-600 mb-8">Fill out the form below and we'll get back to you as soon as possible</p>
                    
                    <form class="space-y-6" method="post" action="{{ route('contact.submit') }}">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Your Name *</label>
                            <input type="text" name="name"  
                            value="{{ old('name') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                   placeholder="John Doe">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address *</label>
                            <input type="email" name="email"  
                            value="{{ old('email') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                   placeholder="john@example.com">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" name="phone"
                            value="{{ old('phone') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                   placeholder="+254 700 000 000">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Subject</label>
                            <select name="subject" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="">Select Subject</option>
                                <option value="General Inquiry" {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                <option value="Request Quotation" {{ old('subject') == 'Request Quotation' ? 'selected' : '' }}>Request Quotation</option>
                                <option value="Technical Support" {{ old('subject') == 'Technical Support' ? 'selected' : '' }}>Technical Support</option>
                                <option value="Calibration Services" {{ old('subject') == 'Calibration Services' ? 'selected' : '' }}>Calibration Services</option>
                                <option value="Partnership Opportunity" {{ old('subject') == 'Partnership Opportunity' ? 'selected' : '' }}>Partnership Opportunity</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Your Message *</label>
                            <textarea rows="5" name="message" 
                            value="{{ old('message') }}"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                                      placeholder="Tell us how we can help you..."></textarea>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white font-semibold py-4 px-6 rounded-lg hover:bg-blue-700 transform hover:scale-[1.02] transition-all shadow-lg hover:shadow-xl flex items-center justify-center">
                            <span>Send Message</span>
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </form>
                    
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <p class="text-center text-sm text-gray-600">
                            <strong>Need immediate assistance?</strong><br/>
                            Call us at <a href="tel:+254735553500" class="text-blue-600 hover:underline font-semibold">+254 705 435 438</a> or email 
                            <a href="mailto:sales@genyragroup.com" class="text-blue-600 hover:underline font-semibold">sales@genyragroup.com</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('web.partials.partners')

  </div>{{-- /.home-scroll-panel --}}

@endsection
