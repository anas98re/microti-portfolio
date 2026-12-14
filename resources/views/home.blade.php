<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#090b0a">
    <meta name="description" content="Microti Technology is a software engineering and digital solutions studio.">
    <title>Microti Technology — Engineering Digital Solutions</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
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
                        <span class="mt-1 block text-[9px] font-medium uppercase tracking-[0.34em] text-white/45">Technology</span>
                    </span>
                </a>

                <div class="hidden items-center gap-8 lg:flex xl:gap-10">
                    <a href="#top" class="nav-link relative text-[13px] font-medium text-white/90 transition-colors hover:text-white">Home</a>
                    <a href="#about" class="nav-link relative text-[13px] font-medium text-white/55 transition-colors hover:text-white">About Us</a>
                    <a href="#services" class="nav-link relative text-[13px] font-medium text-white/55 transition-colors hover:text-white">Services</a>
                    <a href="#work" class="nav-link relative text-[13px] font-medium text-white/55 transition-colors hover:text-white">Our Work</a>
                    <a href="#process" class="nav-link relative text-[13px] font-medium text-white/55 transition-colors hover:text-white">Our Process</a>
                </div>

                <a href="#contact" class="hidden items-center gap-2 rounded-md border border-white/12 px-4 py-2.5 text-[12px] font-semibold text-white transition-all duration-300 hover:border-[#16A085]/60 hover:bg-[#16A085]/10 lg:inline-flex">
                    Contact
                    <svg viewBox="0 0 16 16" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                        <path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>

                <button type="button" data-menu-button aria-controls="mobile-menu" aria-expanded="false" class="grid h-10 w-10 place-items-center rounded-md border border-white/10 text-white lg:hidden" aria-label="Open navigation menu">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </nav>

            <div id="mobile-menu" data-mobile-menu class="hidden border-t border-white/[0.07] bg-[#090b0a] px-5 py-5 lg:hidden">
                <div class="mx-auto flex max-w-[1440px] flex-col">
                    @foreach ([['Home', '#top'], ['About Us', '#about'], ['Services', '#services'], ['Our Work', '#work'], ['Our Process', '#process'], ['Contact', '#contact']] as [$label, $href])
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
                        <span class="text-[10px] font-semibold uppercase tracking-[0.28em] text-[#A4B5AF] sm:text-[11px]">Software Engineering &amp; Digital Solutions</span>
                    </div>

                    <h1 id="hero-heading" class="hero-reveal text-[clamp(3.1rem,7vw,6.5rem)] font-medium leading-[0.92] tracking-[-0.055em] text-[#F3F5F4] lg:text-[clamp(4.25rem,6.2vw,6.7rem)]">
                        Engineering Digital Solutions
                        <span class="block text-white/48">for a smarter future.</span>
                    </h1>

                    <p class="hero-reveal-delay mt-7 max-w-[560px] text-[16px] leading-7 text-[#A5ADA9] sm:text-[17px] sm:leading-8 lg:mt-8 lg:max-w-[520px]">
                        We design and build reliable digital products and software solutions that help businesses move forward.
                    </p>

                    <div class="hero-reveal-delay mt-9 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <a href="#contact" class="group inline-flex h-12 items-center justify-center gap-3 rounded-md bg-[#16A085] px-6 text-[13px] font-semibold text-white shadow-[0_14px_38px_rgba(22,160,133,0.12)] transition-all duration-300 hover:bg-[#1AB095] sm:min-w-[170px]">
                            Start a project
                            <svg viewBox="0 0 16 16" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" aria-hidden="true">
                                <path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="#services" class="inline-flex h-12 items-center justify-center rounded-md border border-white/12 px-6 text-[13px] font-semibold text-[#E8ECEA] transition-all duration-300 hover:border-white/25 hover:bg-white/[0.04] sm:min-w-[170px]">
                            Explore services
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
                        <span class="text-[9px] font-semibold uppercase tracking-[0.22em] text-white/55">Digital Systems</span>
                    </div>
                </div>
            </section>
        </main>

        <div class="pointer-events-none absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent" aria-hidden="true"></div>
    </div>

    <section id="about" class="sr-only"><h2>About Microti Technology</h2></section>
    <section id="services" class="sr-only"><h2>Our Services</h2></section>
    <section id="work" class="sr-only"><h2>Our Work</h2></section>
    <section id="process" class="sr-only"><h2>Our Process</h2></section>
    <section id="contact" class="sr-only"><h2>Contact Microti Technology</h2></section>
</body>
</html>


