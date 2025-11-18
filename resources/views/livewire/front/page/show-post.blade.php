<div class="post-detail-container">

    <!-- Content Blog -->
    <section class="flat-blog-list main-content">
        <div class="themesflat-container w1320">
            <div class="row">
                <div class="col-lg-8">
                    <div class="post-wrap">
                        <article class="entry format-standard-details">
                            @if ($post->feature_image)
                                @php
                                    // Handle Curator media field
                                    $media = null;
                                    if (is_numeric($post->feature_image)) {
                                        // If it's just the ID
    $media = Awcodes\Curator\Models\Media::find($post->feature_image);
} elseif (is_string($post->feature_image) && Str::isJson($post->feature_image)) {
    // If it's JSON data
                                        $mediaData = json_decode($post->feature_image, true);
                                        $mediaId = $mediaData['id'] ?? null;
                                        if ($mediaId) {
                                            $media = Awcodes\Curator\Models\Media::find($mediaId);
                                        }
                                    }
                                @endphp

                                <img src="{{ $media->url }}" alt="{{ $post->title }}" class="imge-blog-details mb-25">
                            @endif

                            <div class="entry-meta horizontal">
                                <span class="author line">
                                    <i class="icon-1"></i> <span style="margin:0;font-weight: bold;">تاریخ انتشار</span>
                                    <a href="#">{{ $post->jalali_created_at }}</a>
                                </span>
                            </div>
                            <h2 class="mb-20 entry-title">
                                {{ $post->title }}
                            </h2>
                            {!! $post->description !!}
                        </article>

                        <div class="tag-wrap">
                            <div class="tags-box">
                                <div class="flex align-center ">
                                    <p>Tag:</p>
                                    <div class="flex fs-13 fw-6 tags_cloud_inner">
                                        <a href="#" class="text-up active">Business</a>
                                        <a href="#" class="text-up">Design</a>
                                        <a href="#" class="text-up">apps</a>
                                        <a href="#" class="text-up">data</a>
                                    </div>
                                </div>
                            </div>
                            <div class="flex share-box align-center">
                                <p>Share:</p>
                                <ul class="social-icon icon-share">
                                    <li>
                                        <a href="#"><i class="icon-6"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="icon-4"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="icon-5"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="icon-7"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4">
                    <aside class="side-blog">
                        <div class="inner-side-bar pl-30">
                            <div class="widget widget-search ">
                                <h3 class="widget-title">
                                    جستجو وبلاگ
                                </h3>
                                <form role="search" method="get" class="search-form"
                                    action="{{ route('blog.search') }}">
                                    <label>
                                        <input type="search" name="search" class="s"
                                            placeholder="جستجو در مقالات..." value="{{ request('search') }}">
                                    </label>
                                    <button type="submit" class="search-submit"><i class="icon-search-1"></i></button>
                                </form>
                            </div>
                            <div class="widget widget-recent">
                                <h3 class="widget-title ">
                                    آخرین مطالب
                                </h3>
                                <div class="recent-post-list">
                                    @php
                                        // Get the latest 3 posts with their categories and authors
                                        $latestPosts = \App\Models\Post::with(['category', 'user'])
                                            ->latest()
                                            ->take(3)
                                            ->get();
                                    @endphp
                                    @forelse($latestPosts as $post)
                                        <div class="list-recent">
                                            <div class="recent-image">
                                                <a href="{{ route('blog.show', $post->slug) }}" wire:navigate>
                                                    @if ($post->feature_image)
                                                        @php
                                                            // Get media from curator
                                                            $media = \Awcodes\Curator\Models\Media::find(
                                                                $post->feature_image,
                                                            );
                                                        @endphp
                                                        @if ($media)
                                                            <img src="{{ $media->url }}" alt="{{ $post->title }}">
                                                        @else
                                                            <img src="assets/images/logo-placeholder" alt="image">
                                                        @endif
                                                    @else
                                                        <img src="assets/images/logo-placeholder" alt="image">
                                                    @endif
                                                </a>
                                            </div>
                                            <div class="recent-info">
                                                <div class="meta" style="font-size:12px;">
                                                    <i class="icon-1"></i> تاریخ
                                                    <span>{{ $post->jalali_created_at }}</span>
                                                </div>
                                                <h4 class="title">
                                                    <a href="{{ route('blog.show', $post->slug) }}"
                                                        wire:navigate>{{ $post->title }}</a>
                                                </h4>
                                            </div>
                                        </div>


                                    @empty
                                        <div class="text-center col-12">
                                            <p>هیچ خبری برای نمایش وجود ندارد.</p>
                                        </div>
                                    @endforelse

                                </div>
                            </div>
                            <div class="widget widget-categories">
                                <h3 class="widget-title ">
                                    دسته بندی اخبار و مقالات
                                </h3>
                                <ul>
                                    @foreach ($categories as $category)
                                        <li>
                                            <a href="{{ route('blog.category', $category->slug) }}"
                                                class="category {{ request()->is('blog/category/' . $category->slug) ? 'active' : '' }}">
                                                <span>{{ $category->name }}</span>
                                                <div class="number-category">{{ $category->posts_count }}</div>
                                            </a>
                                        </li>
                                    @endforeach


                                </ul>
                            </div>

                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!-- Content Blog -->




    @push('meta_tags')
        {{-- SEO Meta Tags - Using meta tags from Ralph J. Smit SEO package --}}
        @if (isset($seo))
            <title>{{ $seo['title'] }}</title>
            <meta name="description" content="{{ $seo['description'] }}">

            @if (isset($seo['canonical']))
                <link rel="canonical" href="{{ $seo['canonical'] }}">
            @else
                <link rel="canonical" href="{{ route('blog.show', $post->slug) }}">
            @endif

            {{-- Open Graph Tags --}}
            <meta property="og:title" content="{{ $seo['title'] }}">
            <meta property="og:description" content="{{ $seo['description'] }}">
            <meta property="og:type" content="article">
            <meta property="og:url" content="{{ route('blog.show', $post->slug) }}">

            @if (isset($seo['ogImage']))
                <meta property="og:image" content="{{ $seo['ogImage'] }}">
            @endif

            {{-- Twitter Card Tags --}}
            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:title" content="{{ $seo['title'] }}">
            <meta name="twitter:description" content="{{ $seo['description'] }}">

            @if (isset($seo['ogImage']))
                <meta name="twitter:image" content="{{ $seo['ogImage'] }}">
            @endif
        @endif
    @endpush

</div>
