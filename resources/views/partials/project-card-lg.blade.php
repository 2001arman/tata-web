{{-- Large project card (home "UI/UX Design" tab): the first two and the last two projects. --}}
<article data-reveal class="project-card group relative flex flex-col rounded-[36px] px-[22px] pt-[46px] pb-[44px] {{ $project['card'] }}">
    <img src="{{ asset($project['image']) }}" alt="{{ $project['title'] }} preview" width="944" height="756"
         class="aspect-[472/378] w-full rounded-[20px] object-cover">
    @include('partials.project-badges', ['class' => 'mt-3.5'])
    <h3 class="{{ empty($project['badges']) ? 'mt-3.5' : 'mt-1.5' }} font-display text-2xl leading-8 font-bold text-black sm:text-[30px] sm:leading-9"><a href="{{ route('projects.show', $project['slug']) }}" class="after:absolute after:inset-0">{{ $project['title'] }}</a></h3>
    <p class="mt-3 line-clamp-2 pr-11 text-[13px] leading-5 text-black lg:max-w-[300px] lg:pr-0 lg:text-base lg:leading-6">{{ $project['desc'] }}</p>
    <span class="pointer-events-none absolute right-4 bottom-4 grid transition group-hover:scale-110 size-[42px] place-items-center lg:right-6 lg:bottom-6 lg:size-16 rounded-full text-black {{ $project['circle'] }}">
        <svg class="size-3 lg:size-[18px]" aria-hidden="true"><use href="#arrow-out"/></svg>
    </span>
</article>
