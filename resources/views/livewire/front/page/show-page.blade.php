<div>

    <div class="mt-10 tf-page-title">
        <div class="themesflat-container full">
            <div class="page-title t-al-center">
                <span><a href="{{ route('home') }}" wire:navigate>خانه</a>
                </span>
                <h1 class="main-title">{{ $page->title }}</h1>
            </div>
        </div>
    </div>

    <div class="container mx-auto py-8px-4">
        <article class="mx-auto prose lg:prose-xl">
            <div class="content">
                {!! $page->description !!}
            </div>
        </article>
    </div>
</div>
