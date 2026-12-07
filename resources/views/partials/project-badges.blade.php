{{-- Project badges on a home card: each label's colours come from config('portfolio.badges'). --}}
@if (! empty($project['badges']))
    <ul class="{{ $class }} flex flex-wrap gap-1.5">
        @foreach ($project['badges'] as $badge)
            <li class="rounded-full px-2 py-[2.5px] text-[10px] leading-none font-medium {{ config('portfolio.badges')[$badge] }}">{{ $badge }}</li>
        @endforeach
    </ul>
@endif
