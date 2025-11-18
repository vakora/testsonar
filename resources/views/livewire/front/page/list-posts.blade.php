<div class="post-detail-container">
    <div class="mt-10 tf-page-title">
        <div class="themesflat-container full">
            <div class="page-title t-al-center">
                <span><a href="{{ route('home') }}" wire:navigate>خانه</a>
                </span>
                <h1 class="main-title" style="font-size:24px;">{{ $pageTitle }}</h1>
                @if ($category)
                    <h2 class="main-title2" style="color:#fff;font-size:20px;"> {{ $category->name }}</h2>
                @endif
            </div>
        </div>
    </div>

    <div class="flat-blog-list main-content">
        <div class="themesflat-container w1320">
            <div class="row">
                <div class="col-lg-8">
                    <div class="flat-blog">
                        @forelse($posts as $post)
                            <article class="entry format-standard">
                                <div class="feature-post">
                                    <div class="category">
                                        <ul class="flex">
                                            <li>
                                                <a href="#">{{ $post->category->name }}</a>
                                            </li>
                                        </ul>
                                    </div>
                                    @if ($post->feature_image)
                                        @php
                                            $media = null;
                                            if (is_numeric($post->feature_image)) {
                                                $media = Awcodes\Curator\Models\Media::find($post->feature_image);
                                            } elseif (
                                                is_string($post->feature_image) &&
                                                Str::isJson($post->feature_image)
                                            ) {
                                                $mediaData = json_decode($post->feature_image, true);
                                                $mediaId = $mediaData['id'] ?? null;
                                                if ($mediaId) {
                                                    $media = Awcodes\Curator\Models\Media::find($mediaId);
                                                }
                                            }
                                        @endphp

                                        <img src="{{ $media->url }}" alt="{{ $post->title }}"
                                            class="imge-blog-details mb-25">
                                    @endif

                                </div><!-- /.feature-post -->

                                <div class="main-post">
                                    <div class="entry-meta">
                                        <span class="author line"><i class="icon-user"></i><a href="#">روابط
                                                عمومی</a></span>

                                        <span class="time line"><i class="icon-uniE971"></i><a href="#"
                                                style="display: inline-block">{{ $post->read_time }}</a></span>
                                    </div>
                                    <h2 class="entry-title">
                                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }} </a>
                                    </h2>

                                    <div class="btn-read-more">
                                        <a class="more-link" href="{{ route('blog.show', $post->slug) }}">
                                            <span>مطالعه</span>
                                            <i class="icon-Path-90148"></i>
                                        </a>
                                    </div>

                                    <!-- /.entry-meta -->
                                </div><!-- /.main-post -->
                            </article>

                        @empty
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <p class="mb-0">هیچ خبری با معیارهای جستجوی شما یافت نشد.</p>
                                </div>
                            </div>
                        @endforelse



                    </div>

                    {{ $posts->links('vendor.pagination.custom') }}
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
    </div>



</div>
