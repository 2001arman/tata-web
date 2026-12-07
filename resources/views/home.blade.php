@extends('layouts.site')

@section('title', 'Tata Azkia Azzahra — UI/UX Designer')

@php
    $skillBand = ['UI Design', 'UX Research', 'Wireframing', 'Prototyping', 'Vector Illustration', 'Graphic Design', 'Figma'];
    $statement = 'i design simple, intuitive, and human-centered interfaces that make digital experiences feel clear, comfortable, and meaningful for users.';

    $allProjects = collect(config('portfolio.projects'))
        ->map(fn ($project, $slug) => $project + ['slug' => $slug])
        ->values();
    // The first two and the last two are the large cards; the grid shows the rest.
    $featured = $allProjects->take(2)->all();
    $closing = $allProjects->take(-2)->all();
    $projects = $allProjects->slice(2, -2);

    $experience = [
        [
            'date' => 'December 2025 - Present',
            'role' => 'UI/UX Designer',
            'company' => 'PT Arta Teknologi Comunindo (Beacon Engineering)',
            'desc' => 'Designing web and mobile interfaces for IoT telemetry platforms, translating complex sensor data into clear, usable experiences. Created 50+ custom icons and 10+ technical illustrations, while building a design system that reduced design-to-development handoff time by approximately 30%.',
        ],
        [
            'date' => 'December 2025 - Present',
            'role' => 'Co-Founder & UI/UX Designer',
            'company' => 'ArtaCode',
            'desc' => 'Leading end-to-end product design for Notery, a shared note-taking app for couples. Designed core features, user journeys, and a scalable design system, helping shape a product that has reached 2,000+ downloads and hundreds of daily active users.',
        ],
        [
            'date' => 'Nov 2024 - Dec 2025',
            'role' => 'Mobile UI/UX Designer',
            'company' => 'Upwork',
            'desc' => 'Designed mobile app experiences across 10+ client projects, from user flows and wireframes to high-fidelity prototypes. Simplified navigation and reduced interaction steps by up to 25%, maintaining 95%+ client satisfaction through iterative design and collaboration.',
        ],
    ];

    $process = [
        ['no' => '01', 'title' => 'Discover', 'desc' => 'Understand user needs and product requirements.'],
        ['no' => '02', 'title' => 'Define', 'desc' => 'Identify problems, user journeys, and priorities.'],
        ['no' => '03', 'title' => 'Design', 'desc' => 'Create wireframes, interfaces, and prototypes.'],
        ['no' => '04', 'title' => 'Deliver', 'desc' => 'Refine designs and prepare developer handoff.'],
    ];

    // Scattered skill cloud. Positions are the pill centres on the 1080px grid.
    $skillCloud = [
        ['label' => 'UI Design', 'icon' => 'bg-bright-500', 'place' => 'left-[14.44%] top-[30px] rotate-[5deg]'],
        ['label' => 'UX Design', 'icon' => 'bg-bright-600', 'place' => 'left-[86.30%] top-[29px] rotate-[-5deg]'],
        ['label' => 'Mobile Design', 'icon' => 'bg-bright-300', 'place' => 'left-[12.08%] top-[133px] rotate-[2deg]'],
        ['label' => 'Website Design', 'icon' => 'bg-bright-500', 'place' => 'left-[89.03%] top-[133px] rotate-[-2deg]'],
        ['label' => 'User Flow', 'icon' => 'bg-primary-dark', 'place' => 'left-[14.40%] top-[237px] rotate-[-2deg]'],
        ['label' => 'Wireframe', 'icon' => 'bg-bright-200', 'place' => 'left-[86.57%] top-[237px] rotate-[2deg]'],
        ['label' => 'Design Systems', 'icon' => 'bg-bright-600', 'place' => 'left-[11.25%] top-[340px] rotate-[-5deg]'],
        ['label' => 'Prototyping', 'icon' => 'bg-primary-dark', 'place' => 'left-[87.08%] top-[340px] rotate-[5deg]'],
    ];

    $infoCards = [
        ['title' => 'Certification', 'lead' => 'Complete Web & Mobile Designer: UI/UX, Figma, +more', 'lines' => ['Udemy', 'November 2025']],
        ['title' => 'Education', 'lead' => 'Bachelor of Education', 'lines' => ['Yogyakarta State University', 'Sept 2021 - July 2025', 'GPA 3.85 / 4.00']],
        ['title' => 'Softskills', 'lead' => null, 'lines' => ['Communication, empathy, collaboration, creativity, problem-solving, critical thinking, attention to detail, time management, and adaptability.']],
        ['title' => 'Organization', 'lead' => 'Staff & Secretary of the Development and Empowerment Division', 'lines' => ['Geography Education Student Association', 'Feb 2022 - Jan 2023']],
    ];

    $email = config('portfolio.email');
    $resume = config('portfolio.resume');
@endphp

@section('content')
    {{-- First screen: the hero and skills band fill the viewport below the 70px header, so the band always
         ends at the bottom of the screen. The photo takes whatever height the text leaves. --}}
    <div class="flex min-h-[calc(100svh-70px)] flex-col">
    {{-- ───────────────────────── Hero ───────────────────────── --}}
    {{-- The photo extends past its box; clip at the viewport edge so narrow widths don't scroll sideways. --}}
    <div class="flex flex-1 flex-col overflow-x-clip"><section class="mx-auto flex w-full max-w-[1080px] flex-1 flex-col px-6 pt-4 pb-5 short:pt-2 short:pb-3 lg:py-6">
        <div class="flex flex-1 flex-col-reverse items-center gap-5 short:gap-2.5 sm:gap-8 lg:flex-row lg:justify-between lg:gap-0 wide-short:flex-row wide-short:gap-6">
            <div data-reveal class="flex max-w-[480px] flex-col gap-5 text-center short:gap-3 sm:gap-8 lg:gap-10 lg:text-left wide-short:shrink-0 wide-short:text-left lg-short:gap-5">
                <div class="flex flex-col gap-2.5 short:gap-1">
                    <p class="font-display text-xl leading-7 font-bold text-primary short:text-base short:leading-5 lg:text-2xl">Hi there!👋🏻</p>
                    <h1 class="font-display text-4xl leading-[1.1] font-bold text-ink short:text-[28px] sm:text-5xl lg:text-[56px] lg:leading-[1.05] lg-short:text-5xl">I’m Tata Azkia Azzahra,</h1>
                    <p class="font-display text-[26px] leading-[1.2] font-bold text-primary short:text-xl sm:text-[32px] lg:text-[40px] lg:leading-[1.2] lg-short:text-[32px]">a UI/UX Designer</p>
                    <p class="mt-1 leading-6 font-medium text-ink short:text-sm short:leading-5 sm:leading-7">
                        A passionate UI/UX Designer who transforms ideas into intuitive,
                        human-centered, and visually engaging experiences.
                    </p>
                </div>

                <div class="flex flex-col gap-5 short:gap-2.5">
                    <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm leading-6 font-medium text-ink short:gap-x-2 short:gap-y-0 short:text-[11px] short:leading-5 lg:justify-start lg:text-base wide-short:justify-start">
                        <span>💡 Curious Mind</span>
                        <span>🎨 Design Thinker</span>
                        <span>🌏 Problem Solver</span>
                    </div>

                    <div class="flex flex-wrap justify-center gap-3 short:gap-2 sm:gap-4 lg:justify-start wide-short:justify-start">
                        <a href="{{ $email }}"
                           class="inline-flex items-center justify-center rounded-full bg-primary px-5 py-3 text-sm leading-6 font-bold text-white transition hover:bg-primary-dark short:px-3 min-[360px]:short:px-3.5 short:py-2 short:text-[13px] sm:px-8 sm:py-4 sm:text-base lg-short:py-3">
                            Contact Me!
                        </a>
                        <a href="{{ $resume }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center rounded-full border border-frost-300 bg-white px-5 py-3 text-sm leading-6 font-bold text-primary transition hover:bg-frost-50 short:px-3 min-[360px]:short:px-3.5 short:py-2 short:text-[13px] sm:px-8 sm:py-4 sm:text-base lg-short:py-3">
                            Download Resume
                        </a>
                    </div>
                </div>
            </div>

            <div data-reveal class="relative min-h-[140px] w-full flex-1 short:min-h-[96px] wide-short:self-stretch lg:aspect-[482/648] lg:h-[min(538px,calc(100svh-166px))] lg:w-auto lg:flex-none lg:shrink-0">
                <div class="absolute inset-y-0 left-1/2 my-auto aspect-[482/648] h-full max-h-[376px] -translate-x-1/2 sm:max-h-[457px] lg:max-h-none">
                    <img src="{{ asset('assets/hero-photo.webp') }}" alt="Tata Azkia Azzahra"
                         width="553" height="601"
                         class="absolute top-[3.7%] left-[-5.187%] w-[114.73%] max-w-none">
                    <svg class="absolute top-[27.78%] left-[86.1%] w-[15.35%] fill-primary" viewBox="0 0 18 18" aria-hidden="true">
                        <use href="#star"/>
                    </svg>
                    <svg class="absolute top-[79.17%] left-[6.02%] w-[15.14%] fill-ink" viewBox="0 0 18 18" aria-hidden="true">
                        <use href="#star"/>
                    </svg>
                </div>
            </div>
        </div>
    </section></div>

    {{-- ───────────────────────── Skills band ───────────────────────── --}}
    {{-- Twenty identical copies: the keyframe shifts the track by exactly one copy (-5%), so the loop is
         seamless, and the others keep the band full on very wide screens even with a short skill list.
         With reduced motion it falls back to a single row that can be swiped. --}}
    <section class="shrink-0 overflow-hidden bg-primary motion-reduce:no-scrollbar motion-reduce:overflow-x-auto" aria-label="Areas of practice">
        <div class="flex h-12 w-max animate-marquee items-center text-white hover:[animation-play-state:paused] motion-reduce:mx-auto motion-reduce:animate-none motion-reduce:px-6">
            @foreach (range(1, 20) as $copy)
                <div @class(['flex shrink-0 items-center gap-[18px] pr-[18px] motion-reduce:pr-0', 'motion-reduce:hidden' => ! $loop->first]) @unless ($loop->first) aria-hidden="true" @endunless>
                    @foreach ($skillBand as $skill)
                        <span class="font-display text-lg leading-[1.2] font-bold whitespace-nowrap">{{ $skill }}</span>
                        <svg @class(['size-[18px] shrink-0 fill-white', 'motion-reduce:hidden' => $loop->last]) viewBox="0 0 18 18" aria-hidden="true">
                            <use href="#star"/>
                        </svg>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
    </div>

    {{-- ───────────────────────── Selected work ───────────────────────── --}}
    {{-- Two tabs: UI/UX case studies, and the store screenshots of shipped apps. Without scripts only the first shows. --}}
    <section id="projects" class="mx-auto max-w-[1080px] px-6 pt-20 pb-10">
        <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-5">
            <div>
                <div data-reveal class="inline-flex w-fit items-center gap-2 rounded-full bg-azure px-5 py-2.5">
                    <svg class="size-[18px] shrink-0 fill-white" viewBox="0 0 18 18" aria-hidden="true"><use href="#star"/></svg>
                    <span class="text-sm leading-5 font-medium text-white">Projects</span>
                </div>
                <h2 data-reveal class="mt-5 font-display text-4xl leading-[1.1] font-bold text-black sm:text-5xl lg:text-[56px] lg:leading-[1.05]">Selected Work</h2>
            </div>

            <div data-reveal role="tablist" aria-label="Project type" class="flex rounded-full bg-white p-1.5">
                @foreach (['uiux' => 'UI/UX Design', 'showcase' => 'App Showcase'] as $tab => $label)
                    <button type="button" role="tab" id="tab-{{ $tab }}" aria-controls="panel-{{ $tab }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless ($loop->first) tabindex="-1" @endunless
                            class="rounded-full px-4 py-2.5 text-[15px] leading-6 font-medium text-black transition hover:bg-frost-50 aria-selected:bg-azure aria-selected:font-bold aria-selected:text-white sm:px-5 sm:text-base">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div id="panel-uiux" role="tabpanel" aria-labelledby="tab-uiux" class="mt-6">
            <div class="grid gap-6 sm:grid-cols-2">
                @foreach ($featured as $project)
                    @include('partials.project-card-lg')
                @endforeach
            </div>

            {{-- Nine project cards --}}
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <article data-reveal class="project-card group relative flex flex-col rounded-[24px] px-3.5 pt-7 pb-3.5 {{ $project['card'] }}">
                        <img src="{{ asset($project['image']) }}" alt="{{ $project['title'] }} preview"
                             class="aspect-[304/209] w-full rounded-[20px] object-cover">
                        @include('partials.project-badges', ['class' => 'mt-2.5'])
                        <h3 class="{{ empty($project['badges']) ? 'mt-2.5' : 'mt-1' }} max-w-[200px] font-display text-xl leading-6 font-bold {{ $project['text'] }}"><a href="{{ route('projects.show', $project['slug']) }}" class="after:absolute after:inset-0">{{ $project['title'] }}</a></h3>
                        <p class="mt-1 line-clamp-2 max-w-[230px] text-xs leading-[18px] {{ $project['text'] }}">{{ $project['desc'] }}</p>
                        <span class="pointer-events-none absolute right-4 bottom-3.5 grid transition group-hover:scale-110 size-[42px] place-items-center rounded-full {{ $project['circle'] }} {{ $project['text'] }}">
                            <svg class="size-3" aria-hidden="true"><use href="#arrow-out"/></svg>
                        </span>
                    </article>
                @endforeach
            </div>

            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                @foreach ($closing as $project)
                    @include('partials.project-card-lg')
                @endforeach
            </div>
        </div>

        {{-- Each card's screenshots scroll sideways; the arrows show only when they overflow (script below). --}}
        <div id="panel-showcase" role="tabpanel" aria-labelledby="tab-showcase" class="mt-6" hidden>
            <div class="grid gap-6">
                @foreach (config('portfolio.showcase') as $key => $app)
                    <article data-reveal data-showcase @if ($loop->index >= 4) hidden data-showcase-extra tabindex="-1" @endif
                             class="rounded-[28px] px-5 pt-6 pb-5 sm:rounded-[45px] sm:px-[30px] sm:pt-[30px] sm:pb-[29px] {{ $app['card'] }}">
                        <h3 class="font-display text-2xl leading-none font-bold text-black sm:text-[38px]">
                            @isset($app['url'])
                                <a href="{{ $app['url'] }}" target="_blank" rel="noopener noreferrer">{{ $app['title'] }}<span class="sr-only"> (opens in a new tab)</span></a>
                            @else
                                {{ $app['title'] }}
                            @endisset
                        </h3>
                        <div class="mt-1.5 flex flex-wrap gap-2 text-[10px] leading-3 font-medium text-azure">
                            @php($chip = $app['card'] === 'bg-white' ? 'bg-frost-50' : 'bg-white')
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-1 {{ $chip }}">
                                <svg class="size-2.5" aria-hidden="true"><use href="{{ str_starts_with($app['store'], 'App Store') ? '#apple' : '#google-play' }}"/></svg>{{ $app['store'] }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-1 {{ $chip }}">
                                <svg class="size-2.5" aria-hidden="true"><use href="#layers"/></svg>{{ $app['slides'] }} slides
                            </span>
                        </div>
                        <div data-showcase-track class="no-scrollbar -mx-5 mt-3 flex snap-x snap-mandatory scroll-px-5 justify-center-safe gap-4 overflow-x-auto px-5 sm:-mx-[30px] sm:scroll-px-[30px] sm:gap-5 sm:px-[30px]">
                            @for ($i = 1; $i <= $app['slides']; $i++)
                                <img src="{{ asset(sprintf('assets/showcase/%s/slide-%02d.webp', $key, $i)) }}" alt="{{ $app['title'] }} store screenshot {{ $i }} of {{ $app['slides'] }}"
                                     width="{{ $app['width'] }}" height="600" loading="lazy" class="h-60 w-auto shrink-0 snap-start rounded-lg sm:h-[300px]">
                            @endfor
                        </div>
                        <div data-showcase-nav class="mt-[18px] flex justify-center gap-3">
                            @foreach (['prev' => 'Previous', 'next' => 'Next'] as $dir => $label)
                                <button type="button" data-showcase-{{ $dir }} aria-label="{{ $label }} {{ $app['title'] }} screenshots"
                                        class="grid size-10 place-items-center rounded-full bg-frost-300 text-primary transition hover:bg-azure-soft hover:text-white disabled:bg-surface disabled:text-white">
                                    <svg class="h-3.5 w-2.5 {{ $dir === 'next' ? 'rotate-180' : '' }}" viewBox="0 0 10 16" aria-hidden="true"><use href="#chevron"/></svg>
                                </button>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>

            @if (count(config('portfolio.showcase')) > 4)
                <button type="button" data-showcase-more class="mx-auto mt-10 flex items-center gap-2 text-base leading-6 font-semibold text-primary sm:text-xl sm:leading-7 transition hover:text-azure">
                    Load More
                    <svg class="h-3.5 w-2.5 -rotate-90" viewBox="0 0 10 16" aria-hidden="true"><use href="#chevron"/></svg>
                </button>
            @endif
        </div>
    </section>

    {{-- ───────────────────────── Work experience ───────────────────────── --}}
    <section id="work" class="mx-auto max-w-[1080px] px-6 py-10">
        <div data-reveal class="inline-flex items-center gap-2 rounded-full bg-azure-soft px-5 py-2.5">
            <svg class="size-[18px] shrink-0 fill-white" viewBox="0 0 18 18" aria-hidden="true"><use href="#star"/></svg>
            <span class="text-sm leading-5 font-medium text-white">Work Experience</span>
        </div>
        <h2 data-reveal class="mt-5 max-w-[600px] font-display text-4xl leading-[1.1] font-bold text-black sm:text-5xl lg:text-[56px] lg:leading-[1.05]">Designing across different challenges</h2>

        <div class="mt-10 flex flex-col gap-10 lg:gap-12">
            @foreach ($experience as $job)
                <div data-reveal class="grid gap-2 lg:grid-cols-[220px_1fr] lg:gap-x-6 lg:gap-y-0">
                    <p class="leading-6 font-bold text-black lg:text-right">{{ $job['date'] }}</p>
                    <div class="max-w-[640px]">
                        <h3 class="text-xl leading-[30px] font-bold text-black">{{ $job['role'] }}</h3>
                        <p class="leading-6 font-semibold text-primary">{{ $job['company'] }}</p>
                        <p class="mt-6 leading-6 text-black lg:text-justify">{{ $job['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ───────────────────────── Design process ───────────────────────── --}}
    <section class="mx-auto max-w-[1080px] px-6 py-10">
        <div data-reveal class="rounded-[36px] bg-azure px-6 py-8 lg:px-[30px] lg:py-[30px]">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-frost-200 px-4 py-2">
                        <svg class="size-[18px] shrink-0 fill-azure" viewBox="0 0 18 18" aria-hidden="true"><use href="#star"/></svg>
                        <span class="text-sm leading-5 font-medium text-azure">Design Process</span>
                    </div>
                    <h2 class="mt-4 max-w-[460px] font-display text-[26px] leading-[1.2] font-bold text-white sm:text-[30px] lg:text-4xl lg:leading-[1.2]">
                        From Problem Discovery<br class="hidden sm:inline"> to Effective Solutions
                    </h2>
                </div>
                <p class="max-w-[265px] text-xs leading-[18px] text-frost-300 lg:text-right">
                    A structured, user-centered design process driven by collaboration and iteration.
                </p>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:mt-[46px] lg:grid-cols-4">
                @foreach ($process as $step)
                    <div data-reveal class="flex flex-col rounded-[22px] bg-frost-100 p-[17px]">
                        <span class="grid size-9 place-items-center rounded-full bg-white text-sm leading-5 font-medium text-azure">{{ $step['no'] }}</span>
                        <h3 class="mt-4 font-display text-[22px] leading-[26px] font-bold text-primary">{{ $step['title'] }}</h3>
                        <p class="mt-1.5 text-sm leading-[21px] text-black">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ───────────────────────── Skills cloud ───────────────────────── --}}
    {{-- Pills alternate left and right in $skillCloud, so odd ones slide in from the left. Clipped so they can't cause sideways scrolling. --}}
    <div class="overflow-x-clip"><section id="about" class="mx-auto max-w-[1080px] px-6 py-10">
        {{-- Stacked below lg, scattered at lg --}}
        <div class="flex flex-col items-center gap-8 lg:hidden">
            <p data-reveal="words" class="text-center text-xl leading-[1.4] font-medium text-ink-muted sm:text-[26px]">
                @foreach (explode(' ', $statement) as $word)
                    <span class="reveal-word" style="--word: {{ $loop->index }}">{{ $word }}</span>
                @endforeach
            </p>
            <div class="flex flex-wrap justify-center gap-3">
                @foreach ($skillCloud as $pill)
                    <span data-reveal="{{ $loop->odd ? 'left' : 'right' }}" class="inline-flex items-center gap-2 rounded-full bg-surface p-2 shadow-[3px_3px_3px_rgba(0,0,0,0.25)]">
                        <span class="grid size-8 shrink-0 place-items-center rounded-full {{ $pill['icon'] }}">
                            <svg class="size-[22px] fill-white" viewBox="0 0 18 18" aria-hidden="true"><use href="#star"/></svg>
                        </span>
                        <span class="pr-1.5 text-sm leading-5 text-ink-muted">{{ $pill['label'] }}</span>
                    </span>
                @endforeach
            </div>
        </div>

        <div class="relative hidden h-[372px] lg:block">
            <p data-reveal="words" class="absolute top-[197px] left-1/2 w-[402px] -translate-x-1/2 -translate-y-1/2 text-center text-[26px] leading-9 font-medium text-ink-muted">
                @foreach (explode(' ', $statement) as $word)
                    <span class="reveal-word" style="--word: {{ $loop->index }}">{{ $word }}</span>
                @endforeach
            </p>
            @foreach ($skillCloud as $pill)
                <span data-reveal="{{ $loop->odd ? 'left' : 'right' }}" class="absolute inline-flex -translate-x-1/2 -translate-y-1/2 items-center gap-2 rounded-full bg-surface p-2 shadow-[3px_3px_3px_rgba(0,0,0,0.25)] {{ $pill['place'] }}">
                    <span class="grid size-8 shrink-0 place-items-center rounded-full {{ $pill['icon'] }}">
                        <svg class="size-[22px] fill-white" viewBox="0 0 18 18" aria-hidden="true"><use href="#star"/></svg>
                    </span>
                    <span class="pr-1.5 text-sm leading-5 whitespace-nowrap text-ink-muted">{{ $pill['label'] }}</span>
                </span>
            @endforeach
        </div>
    </section></div>

    {{-- ───────────────────────── Credentials ───────────────────────── --}}
    <section class="mx-auto max-w-[1080px] px-6 py-10">
        <div class="grid gap-4 lg:grid-cols-[1fr_280px] lg:gap-x-[66px]">
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($infoCards as $card)
                    <div data-reveal class="flex flex-col gap-[18px] rounded-[9px] bg-frost-200 p-[17px]">
                        <h3 class="font-serif text-[22px] leading-7 font-bold text-primary">{{ $card['title'] }}</h3>
                        <div class="text-sm leading-[21px] text-black">
                            @if ($card['lead'])
                                <p class="font-bold">{{ $card['lead'] }}</p>
                            @endif
                            @foreach ($card['lines'] as $line)
                                <p>{{ $line }}</p>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <img data-reveal src="{{ asset('assets/work/profile-secondary.webp') }}" alt="Tata Azkia Azzahra"
                 width="329" height="490"
                 class="mx-auto h-auto w-[280px] max-w-full lg:mx-0">
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Selected Work tabs, with arrow-key moves between them as the tab pattern expects.
        const tabs = [...document.querySelectorAll('#projects [role="tab"]')];
        const selectTab = (tab) => {
            tabs.forEach((other) => {
                const selected = other === tab;
                other.setAttribute('aria-selected', selected);
                other.tabIndex = selected ? 0 : -1;
                document.getElementById(other.getAttribute('aria-controls')).hidden = ! selected;
            });
            updateShowcaseNavs();
        };
        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => selectTab(tab));
            tab.addEventListener('keydown', (event) => {
                const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
                if (! step) return;
                const next = tabs[(index + step + tabs.length) % tabs.length];
                next.focus();
                selectTab(next);
            });
        });

        // App Showcase: each card's arrows scroll its screenshots by most of a view, and hide when nothing overflows.
        const showcases = [...document.querySelectorAll('[data-showcase]')].map((card) => {
            const track = card.querySelector('[data-showcase-track]');
            const prev = card.querySelector('[data-showcase-prev]');
            const next = card.querySelector('[data-showcase-next]');
            const update = () => {
                const max = track.scrollWidth - track.clientWidth;
                card.querySelector('[data-showcase-nav]').classList.toggle('invisible', max <= 1);
                prev.disabled = track.scrollLeft <= 1;
                next.disabled = track.scrollLeft >= max - 1;
            };
            prev.addEventListener('click', () => track.scrollBy({ left: -track.clientWidth * 0.8, behavior: 'smooth' }));
            next.addEventListener('click', () => track.scrollBy({ left: track.clientWidth * 0.8, behavior: 'smooth' }));
            track.addEventListener('scroll', update, { passive: true });
            return update;
        });
        function updateShowcaseNavs() { showcases.forEach((update) => update()); }
        window.addEventListener('resize', updateShowcaseNavs);
        updateShowcaseNavs();

        document.querySelector('[data-showcase-more]')?.addEventListener('click', (event) => {
            const extras = document.querySelectorAll('[data-showcase-extra]');
            extras.forEach((card) => card.hidden = false);
            event.currentTarget.remove();
            updateShowcaseNavs();
            extras[0].focus(); // the button is gone, so keyboard focus moves to the first new card
        });
    </script>
@endpush
