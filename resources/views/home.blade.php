@php
    $locale = app()->getLocale();
    $isArabic = $locale === 'ar';
    $requestPath = '/' . ltrim(request()->path(), '/');
    if ($requestPath === '/') {
        $currentSection = '';
    } elseif ($isArabic) {
        $requestPath = preg_replace('#^/ar#', '', $requestPath) ?: '/';
        $currentSection = '';
    } else {
        $currentSection = '';
    }

    $englishUrl = $requestPath === '/' ? url('/') : url($requestPath);
    $arabicUrl = $requestPath === '/' ? url('/ar') : url('/ar' . $requestPath);
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#090b0a">
    <meta name="description" content="{{ __('messages.seo.description') }}">
    <title>{{ __('messages.seo.title') }}</title>

    <link rel="canonical" href="{{ $isArabic ? $arabicUrl : $englishUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $englishUrl }}">
    <link rel="alternate" hreflang="ar" href="{{ $arabicUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ url('/') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|noto-sans-arabic:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased" data-initial-section="{{ $initialSection ?? '' }}">
    <div id="top" class="relative min-h-screen overflow-hidden bg-[#090b0a]">
        <div class="hero-grid pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -top-40 right-[-10%] h-[620px] w-[620px] rounded-full bg-[radial-gradient(circle,rgba(22,160,133,0.07),transparent_68%)]" aria-hidden="true"></div>

        <header class="relative z-50 border-b border-white/[0.07] bg-[#090b0a]/80 backdrop-blur-xl">
            <nav class="mx-auto flex h-[76px] max-w-[1440px] items-center justify-between px-5 sm:px-8 lg:px-12" aria-label="Primary navigation">
                <a href="#top" class="group flex items-center gap-3" aria-label="Microti Technology home">
                    <span class="relative grid h-9 w-9 place-items-center rounded-lg border border-white/10 bg-white/[0.035] transition-colors duration-300 group-hover:border-[#16A085]/50">
                        <svg viewBox="0 0 32 32" class="h-5 w-5" fill="none" aria-hidden="true">
                            <path d="M6 22.5V9.5L16 4l10 5.5v13L16 28l-10-5.5Z" stroke="#E7ECE9" stroke-width="1.25"/>
                            <path d="M11 20.5V12l5-2.7 5 2.7v8.5l-5 2.7-5-2.7Z" stroke="#16A085" stroke-width="1.25"/>
                            <path d="M16 9.3V23" stroke="#E7ECE9" stroke-width="1" opacity=".55"/>
                        </svg>
                    </span>
                    <span class="leading-none">
                        <span class="block text-[15px] font-semibold tracking-[0.02em] text-white">MICROTI</span>
                        <span class="mt-1 block text-[9px] font-medium uppercase tracking-[0.34em] text-white/45">{{ __('messages.brand_technology') }}</span>
                    </span>
                </a>

                <div class="hidden items-center gap-8 lg:flex xl:gap-10">
                    <a href="{{ $isArabic ? '/ar#top' : '/#top' }}" class="nav-link relative text-[13px] font-medium text-white/90 transition-colors hover:text-white">{{ __('messages.nav.home') }}</a>
                    <a href="{{ $isArabic ? '/ar#about' : '/#about' }}" class="nav-link relative text-[13px] font-medium text-white/55 transition-colors hover:text-white">{{ __('messages.nav.about') }}</a>
                    <a href="{{ $isArabic ? '/ar#services' : '/#services' }}" class="nav-link relative text-[13px] font-medium text-white/55 transition-colors hover:text-white">{{ __('messages.nav.services') }}</a>
                    <a href="{{ $isArabic ? '/ar#work' : '/#work' }}" class="nav-link relative text-[13px] font-medium text-white/55 transition-colors hover:text-white">{{ __('messages.nav.work') }}</a>
                    <a href="{{ $isArabic ? '/ar#process' : '/#process' }}" class="nav-link relative text-[13px] font-medium text-white/55 transition-colors hover:text-white">{{ __('messages.nav.process') }}</a>
                </div>

                <div class="hidden items-center gap-1 lg:flex" aria-label="Language switcher">
                    <a href="{{ $englishUrl }}" class="rounded px-2 py-1 text-[11px] font-semibold {{ !$isArabic ? 'text-white' : 'text-white/45 hover:text-white' }}" aria-current="{{ !$isArabic ? 'true' : 'false' }}">EN</a>
                    <span class="text-white/20">/</span>
                    <a href="{{ $arabicUrl }}" class="rounded px-2 py-1 text-[11px] font-semibold {{ $isArabic ? 'text-white' : 'text-white/45 hover:text-white' }}" aria-current="{{ $isArabic ? 'true' : 'false' }}">AR</a>
                </div>

                <a href="{{ $isArabic ? '/ar#contact' : '/#contact' }}" class="hidden items-center gap-2 rounded-md border border-white/12 px-4 py-2.5 text-[12px] font-semibold text-white transition-all duration-300 hover:border-[#16A085]/60 hover:bg-[#16A085]/10 lg:inline-flex">
                    {{ __('messages.nav.contact') }}
                    <svg viewBox="0 0 16 16" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                        <path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>

                <button type="button" data-menu-button aria-controls="mobile-menu" aria-expanded="false" class="grid h-10 w-10 place-items-center rounded-md border border-white/10 text-white lg:hidden" aria-label="{{ __('messages.nav.open_menu') }}">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </nav>

            <div id="mobile-menu" data-mobile-menu class="hidden border-t border-white/[0.07] bg-[#090b0a] px-5 py-5 lg:hidden">
                <div class="mx-auto flex max-w-[1440px] flex-col">
                    <div class="mb-2 flex items-center gap-2 border-b border-white/[0.06] pb-3">
                        <a href="{{ $englishUrl }}" class="text-xs font-semibold {{ !$isArabic ? 'text-white' : 'text-white/45' }}">EN</a>
                        <span class="text-white/20">/</span>
                        <a href="{{ $arabicUrl }}" class="text-xs font-semibold {{ $isArabic ? 'text-white' : 'text-white/45' }}">AR</a>
                    </div>
                    @foreach ([
                        [__('messages.nav.home'), $isArabic ? '/ar#top' : '/#top'],
                        [__('messages.nav.about'), $isArabic ? '/ar#about' : '/#about'],
                        [__('messages.nav.services'), $isArabic ? '/ar#services' : '/#services'],
                        [__('messages.nav.work'), $isArabic ? '/ar#work' : '/#work'],
                        [__('messages.nav.process'), $isArabic ? '/ar#process' : '/#process'],
                        [__('messages.nav.contact'), $isArabic ? '/ar#contact' : '/#contact'],
                    ] as [$label, $href])
                        <a href="{{ $href }}" data-mobile-link class="border-b border-white/[0.06] py-3.5 text-sm font-medium text-white/75 last:border-0 hover:text-[#16A085]">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
        </header>

        <main class="relative z-10">
            <section class="mx-auto grid min-h-[calc(100vh-76px)] max-w-[1440px] items-center px-5 py-16 sm:px-8 md:py-20 lg:grid-cols-[52%_48%] lg:px-12 lg:py-14 xl:px-16" aria-labelledby="hero-heading">
                <div class="relative z-20 max-w-[690px]">
                    <div class="hero-reveal mb-7 flex items-center gap-3">
                        <span class="emerald-line h-px w-9 bg-[#16A085]" aria-hidden="true"></span>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.28em] text-[#A4B5AF] sm:text-[11px]">{{ __('messages.hero.eyebrow') }}</span>
                    </div>

                    <h1 id="hero-heading" class="hero-reveal text-[clamp(3.1rem,7vw,6.5rem)] font-medium leading-[0.92] tracking-[-0.055em] text-[#F3F5F4] lg:text-[clamp(4.25rem,6.2vw,6.7rem)]">
                        {{ __('messages.hero.title_first') }}
                        <span class="block text-white/48">{{ __('messages.hero.title_second') }}</span>
                    </h1>

                    <p class="hero-reveal-delay mt-7 max-w-[560px] text-[16px] leading-7 text-[#A5ADA9] sm:text-[17px] sm:leading-8 lg:mt-8 lg:max-w-[520px]">
                        {{ __('messages.hero.description') }}
                    </p>

                    <div class="hero-reveal-delay mt-9 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <a href="#contact" class="group inline-flex h-12 items-center justify-center gap-3 rounded-md bg-[#16A085] px-6 text-[13px] font-semibold text-white shadow-[0_14px_38px_rgba(22,160,133,0.12)] transition-all duration-300 hover:bg-[#1AB095] sm:min-w-[170px]">
                            {{ __('messages.hero.primary_cta') }}
                            <svg viewBox="0 0 16 16" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" aria-hidden="true">
                                <path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="#services" class="inline-flex h-12 items-center justify-center rounded-md border border-white/12 px-6 text-[13px] font-semibold text-[#E8ECEA] transition-all duration-300 hover:border-white/25 hover:bg-white/[0.04] sm:min-w-[170px]">
                            {{ __('messages.hero.secondary_cta') }}
                        </a>
                    </div>
                </div>
                <div class="visual-reveal relative mt-14 flex h-[390px] items-center justify-center lg:mt-0 lg:h-[620px] xl:h-[680px]" aria-label="Abstract metallic technology composition">
                    <div class="pointer-events-none absolute h-[82%] w-[82%] rounded-full border border-white/[0.055]" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute h-[62%] w-[62%] rounded-full border border-[#16A085]/10" aria-hidden="true"></div>

                    <div class="metal-orbit relative h-[330px] w-[330px] sm:h-[420px] sm:w-[420px] lg:h-[460px] lg:w-[460px] xl:h-[540px] xl:w-[540px]">
                        <div class="absolute left-[12%] top-[19%] h-[62%] w-[62%] rotate-[28deg] rounded-[30%] border border-white/10 bg-[#151917] shadow-[0_40px_90px_rgba(0,0,0,0.55)]" aria-hidden="true">
                            <div class="absolute inset-[9%] rounded-[28%] border border-white/[0.06] bg-[linear-gradient(145deg,#343936,#101312_55%,#252a27)]"></div>
                        </div>
                        <div class="metal-edge absolute left-[26%] top-[9%] h-[48%] w-[48%] -rotate-[18deg] rounded-[35%_65%_48%_52%] border border-white/[0.12]" aria-hidden="true">
                            <div class="absolute inset-[13%] rounded-[35%_65%_48%_52%] border border-white/[0.07] bg-[linear-gradient(145deg,rgba(255,255,255,0.09),transparent_35%,rgba(0,0,0,0.38))]"></div>
                        </div>
                        <div class="metal-surface absolute bottom-[8%] right-[8%] h-[58%] w-[58%] rotate-[38deg] rounded-[42%_58%_38%_62%] border border-white/[0.14]" aria-hidden="true">
                            <div class="absolute left-[20%] top-[15%] h-[70%] w-[70%] rotate-[8deg] rounded-[42%_58%_38%_62%] border border-white/[0.06]"></div>
                        </div>
                        <div class="absolute left-[44%] top-[42%] h-[16%] w-[16%] -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#16A085]/50 bg-[radial-gradient(circle_at_38%_32%,#8EB9AE,#16A085_18%,#0C4D40_48%,#090B0A_72%)] shadow-[0_0_32px_rgba(22,160,133,0.16)]" aria-hidden="true">
                            <div class="absolute inset-[32%] rounded-full bg-white/35 blur-[1px]"></div>
                        </div>
                        <div class="absolute bottom-[4%] left-[12%] h-px w-[76%] rotate-[8deg] bg-gradient-to-r from-transparent via-[#16A085]/45 to-transparent" aria-hidden="true"></div>
                        <div class="absolute right-[4%] top-[18%] h-[64%] w-px -rotate-[18deg] bg-gradient-to-b from-transparent via-white/15 to-transparent" aria-hidden="true"></div>
                    </div>

                    <div class="pointer-events-none absolute bottom-[7%] left-[5%] hidden items-center gap-2 rounded-full border border-white/[0.08] bg-[#0D100F]/80 px-3 py-2 backdrop-blur-md sm:flex lg:left-[2%]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#16A085] shadow-[0_0_10px_rgba(22,160,133,0.8)]"></span>
                        <span class="text-[9px] font-semibold uppercase tracking-[0.22em] text-white/55">{{ __('messages.hero.digital_systems') }}</span>
                    </div>
                </div>
            </section>
        </main>

        <div class="pointer-events-none absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent" aria-hidden="true"></div>
    </div>

    <section id="about" class="sr-only"><h2>{{ __('messages.sections.about') }}</h2></section>
    <section id="services" class="relative border-t border-white/[0.07] bg-[#0B0E0C] px-5 py-20 sm:px-8 sm:py-24 lg:px-12 lg:py-28 xl:px-16" aria-labelledby="services-heading">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#16A085]/20 to-transparent" aria-hidden="true"></div>
        <div class="mx-auto max-w-[1440px]">
            <div class="grid gap-8 lg:grid-cols-[0.7fr_1.3fr] lg:items-end">
                <div>
                    <div class="mb-5 flex items-center gap-3">
                        <span class="h-px w-8 bg-[#16A085]" aria-hidden="true"></span>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.28em] text-[#A4B5AF] sm:text-[11px]">{{ __('messages.services.eyebrow') }}</p>
                    </div>
                    <h2 id="services-heading" class="max-w-[580px] text-[clamp(2.25rem,4vw,4.25rem)] font-medium leading-[1] tracking-[-0.045em] text-[#F3F5F4]">
                        {{ __('messages.services.heading') }}
                    </h2>
                </div>
                <p class="max-w-[560px] text-[15px] leading-7 text-[#99A39E] lg:justify-self-end lg:text-[16px] lg:leading-8">
                    {{ __('messages.services.description') }}
                </p>
            </div>

            @php
                $services = [
                    ['number' => '01', 'title' => __('messages.services.items.0.title'), 'description' => __('messages.services.items.0.description'), 'icon' => '<path d="M8 3.5 3.5 8 8 12.5M16 3.5 20.5 8 16 12.5M14.5 2l-5 14"/>'],
                    ['number' => '02', 'title' => __('messages.services.items.1.title'), 'description' => __('messages.services.items.1.description'), 'icon' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01"/>'],
                    ['number' => '03', 'title' => __('messages.services.items.2.title'), 'description' => __('messages.services.items.2.description'), 'icon' => '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.66 3.58 3 8 3s8-1.34 8-3V5M4 11v6c0 1.66 3.58 3 8 3s8-1.34 8-3v-6"/>'],
                    ['number' => '04', 'title' => __('messages.services.items.3.title'), 'description' => __('messages.services.items.3.description'), 'icon' => '<path d="M8.5 3.5a4 4 0 0 1 7 2.6l-1 3.1M15.5 20.5a4 4 0 0 1-7-2.6l1-3.1M3 12h6M15 12h6M6 9l-3 3 3 3M18 9l3 3-3 3"/>'],
                    ['number' => '05', 'title' => __('messages.services.items.4.title'), 'description' => __('messages.services.items.4.description'), 'icon' => '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M9 9h.01M15 9h.01M9 15h6M12 2v2M12 20v2M2 12h2M20 12h2"/>'],
                ];
            @endphp

            <div class="mt-14 grid gap-px overflow-hidden rounded-lg border border-white/[0.07] bg-white/[0.07] sm:grid-cols-2 lg:mt-18 lg:grid-cols-6">
                @foreach ($services as $index => $service)
                    <article class="group relative bg-[#0D100F] p-6 transition-colors duration-300 hover:bg-[#101512] sm:p-7 lg:col-span-2 {{ $index === 3 ? 'lg:col-start-2' : '' }} {{ $index === 4 ? 'lg:col-start-4' : '' }}">
                        <div class="absolute inset-x-0 top-0 h-px origin-left scale-x-0 bg-[#16A085]/70 transition-transform duration-500 group-hover:scale-x-100" aria-hidden="true"></div>

                        <div class="flex items-start justify-between">
                            <span class="grid h-11 w-11 place-items-center rounded-md border border-white/[0.09] bg-white/[0.025] text-[#B6C1BC] transition-all duration-300 group-hover:border-[#16A085]/35 group-hover:text-[#16A085]">
                                <svg viewBox="0 0 24 24" class="h-[19px] w-[19px]" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $service['icon'] !!}
                                </svg>
                            </span>
                            <span class="text-[10px] font-semibold tracking-[0.18em] text-white/25 transition-colors duration-300 group-hover:text-[#16A085]/70">{{ $service['number'] }}</span>
                        </div>

                        <h3 class="mt-10 max-w-[290px] text-[20px] font-medium leading-[1.28] tracking-[-0.02em] text-[#EEF1EF] sm:text-[21px]">
                            {{ $service['title'] }}
                        </h3>
                        <p class="mt-4 max-w-[330px] text-[14px] leading-6 text-[#929B97]">{{ $service['description'] }}</p>

                        <div class="mt-8 flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-[#AEB8B3] opacity-70 transition-all duration-300 group-hover:translate-x-1 group-hover:text-[#16A085] group-hover:opacity-100">
                            {{ __('messages.services.learn_more') }}
                            <svg viewBox="0 0 16 16" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                                <path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="work" class="sr-only"><h2>{{ __('messages.sections.work') }}</h2></section>
    <section id="process" class="sr-only"><h2>{{ __('messages.sections.process') }}</h2></section>
    <section id="contact" class="sr-only"><h2>{{ __('messages.sections.contact') }}</h2></section>
</body>
</html>


