<div>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="search-form-container mb-30">
                    <form role="search" wire:submit.prevent class="search-form">
                        <label>
                            <input type="search" wire:model.live.debounce.300ms="search" class="s"
                                placeholder="جستجو در مقالات...">
                        </label>
                        <button type="submit" class="search-submit"><i class="icon-search-1"></i></button>
                    </form>
                </div>

                <h2 class="mb-30">{{ $search ? 'نتایج جستجو برای: ' . $search : 'همه مقالات' }}</h2>

                @if ($posts->count() > 0)
                    <div class="loop-list">
                        @foreach ($posts as $post)
                            <article class="post-card mb-30">
                                <div class="row">
                                    @if ($post->feature_image_url)
                                        <div class="col-md-4">
                                            <a href="{{ route('blog.show', $post->slug) }}">
                                                <img src="{{ $post->feature_image_url }}" alt="{{ $post->title }}"
                                                    class="rounded img-fluid">
                                            </a>
                                        </div>
                                    @endif
                                    <div class="{{ $post->feature_image_url ? 'col-md-8' : 'col-md-12' }}">
                                        <div class="post-content">
                                            <h4 class="mb-10 post-title">
                                                <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                            </h4>
                                            <div class="mb-10 entry-meta">
                                                <span class="author">
                                                    <i class="icon-1"></i>
                                                    {{ $post->jalali_created_at }}
                                                </span>
                                                @if ($post->category)
                                                    <span class="cat">
                                                        <i class="icon-folder"></i>
                                                        {{ $post->category->name }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="mb-10 post-excerpt">
                                                {{ Illuminate\Support\Str::limit(strip_tags($post->description), 150) }}
                                            </div>
                                            <a href="{{ route('blog.show', $post->slug) }}" class="read-more">ادامه
                                                مطلب</a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="pagination-area mt-30">
                        {{ $posts->links() }}
                    </div>
                @else
                    <div class="alert alert-info">
                        هیچ مقاله‌ای یافت نشد.
                    </div>
                @endif
            </div>

            <div class="col-lg-4 col-md-12">
                <!-- Sidebar content can go here -->
            </div>
        </div>
    </div>
</div>
