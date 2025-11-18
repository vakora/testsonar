<div>
    <div class="mt-10 tf-page-title">
        <div class="themesflat-container full">
            <div class="page-title t-al-center">
                <span><a href="{{ route('home') }}" wire:navigate>خانه</a>
                </span>
                <h1 class="main-title" style="font-size:24px;">{{ $title }}</h1>
                <h2 class="main-title2" style="color:#fff;font-size:20px;"> {{ $group->name }}</h2>
            </div>
        </div>
    </div>
    <div class="widget-cppo-listing-list">
        <div class="themesflat-container">
            <div class="row cppo-listing-list">
                <div class="col-md-12 col-lg-3">
                    <div class="search-filter-listing-cppo">
                        <div class="filter-header-list">
                            <h6 class="title-filter">فیلترهای جستجو</h6>
                            <div class="btn-filter">
                                <i class="icon-Grid-view"></i>
                            </div>
                        </div>
                        <form id="filter-list-cppo-side-bar" class="list-filter">
                            <div class="form-group">
                                <div class="input-search-list">
                                    <input type="search" class="form-control"
                                        wire:model.live.debounce.300ms="searchTerm" placeholder="جستجو نام شرکت ...">
                                    <span class="input-group-text" id="search-addon">
                                        <i class="icon-Vector-1"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="group-select">
                                    <select class="form-select" wire:model.live="selectedProductGroup">
                                        <option value="">بر اساس دسته بندی</option>
                                        @foreach ($productGroups as $pg)
                                            <option value="{{ $pg->slug }}">{{ $pg->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="group-select">
                                    <select class="form-select" wire:model.live="selectedCity">
                                        <option value="">بر اساس شهر</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}">{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <input type="text" class="form-control"
                                    wire:model.live.debounce.300ms="productionCapacity" placeholder="محدوده تولید">
                            </div>

                            <div class="form-group">
                                <div class="group-select">
                                    <select class="form-select" wire:model.live="productionType">
                                        <option value="">بر اساس نوع تولید</option>
                                        <option value="direct">مستقیم</option>
                                        <option value="distributor">از طریق توزیع کننده</option>
                                        <option value="branch">شعب</option>
                                        <option value="agency">نمایندگی ها</option>
                                        <option value="other">سایر</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-12 col-lg-9 listing-list-cppo-wrap">
                    <form action="/" class="tf-my-listing-search">
                        <div class="row">
                            <div class="col-md-6">

                            </div>
                            {{-- <div class="col-md-6 toolbar-search-list">
                                <div class="group-select-recently">
                                    <div class="nice-select" tabindex="0">
                                        <span class="current">اخرین شرکتها</span>
                                        <ul class="list">
                                            <li data-value class="option selected">اخرین شرکتها</li>
                                            <li data-value="new" class="option">بیشترین امتیاز </li>
                                            <li data-value="Recently Added" class="option">کمترین امتیاز</li>
                                        </ul>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                        <div class="tab-listing-all">
                            <div class="condition-tab-wrap tf-search-condition-tab">
                                <div class="nav" id="nav-tab" role="tablist">
                                    <a class=" btn-condition-filter active" id="all-tab" data-bs-toggle="tab"
                                        data-bs-target="#all" role="tab" aria-controls="all" aria-selected="true">
                                        همه <span class="number-list">(100)</span>
                                    </a>
                                    <a class=" btn-condition-filter" id="new-tab" data-bs-toggle="tab"
                                        data-bs-target="#new" role="tab" aria-controls="new" aria-selected="false">
                                        دارای رتبه <span class="number-list">(29)</span>
                                    </a>
                                    <a class=" btn-condition-filter" id="used-tab" data-bs-toggle="tab"
                                        data-bs-target="#used" role="tab" aria-controls="used"
                                        aria-selected="false">
                                        بدون رتبه <span class="number-list">(29)</span>
                                    </a>
                                </div>
                            </div>
                            <div class="toolbar-list">
                                <div class="form-group">
                                    <a class="btn-display-listing-grid active">
                                        <i class="icon-th-list"></i>
                                    </a>
                                </div>
                                <div class="form-group">
                                    <a class="btn-display-listing-list">
                                        <i class="icon-line-height"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="tab-content" id="nav-listing-cppo">
                        <div class="tab-pane fade show active" id="all" role="tabpanel"
                            aria-labelledby="all-tab" tabindex="0">
                            <div class="listing-list-cppo-grid ">
                                @forelse($companies as $company)
                                    <div class="listing-grid-item">
                                        <div class="listing-item-image">
                                            <div class="hover-listing-image">
                                                <div class="wrap-hover-listing">
                                                    <div class="listing-item active" title="Lexus LC Hybrid 2024">
                                                        <div class="images">


                                                            @if ($company->logo)
                                                                <img src="{{ asset('storage/' . $company->logo) }}"
                                                                    class="swiper-image tfcl-light-gallery"
                                                                    alt="{{ $company->company_name }}">
                                                            @else
                                                                <img src="{{ asset('assets/images/company-placeholder.jpg') }}"
                                                                    class="swiper-image tfcl-light-gallery"
                                                                    alt="{{ $company->company_name }}">
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="bullet-hover-listing">
                                                        <div class="bl-item active"></div>
                                                        <div class="bl-item"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="#" class="icon-favorite">
                                                <i class="icon-heart-1-1"></i>
                                            </a>
                                            <span class="feature">Featured</span>
                                        </div>
                                        <div class="listing-item-content">
                                            <div class="listing-top-content">


                                                <h3><a wire:navigate
                                                        href="{{ route('company.show', $company->slug) }}">{{ $company->company_name }}</a>
                                                </h3>

                                                <div class="review-wrap">

                                                    <span class="review">( 200 نظرستحی )</span>
                                                </div>
                                            </div>
                                            <div class="bottom-price-wrap">
                                                <div class="price-wrap">

                                                    @if ($company->productGroup)
                                                        <a href="{{ route('companies.by.category', $company->productGroup->slug) }}"
                                                            class="tag">
                                                            {{ $company->productGroup->name }}
                                                        </a>
                                                    @endif
                                                    <p class="price-sale">256</p>
                                                </div>
                                                <div class="btn-read-more">
                                                    <a href="listing-details.html">
                                                        <i class="icon-arrow-right2"></i>
                                                    </a>
                                                    <a href="{{ route('company.show', $company->slug) }}"
                                                        wire:navigate class="more-link" class="btn btn-primary">
                                                        <span>مشاهده شرکت</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            <p class="mb-0">هیچ شرکتی با معیارهای جستجوی شما یافت نشد.</p>
                                        </div>
                                    </div>
                                @endforelse

                            </div>
                            <div class="pagination-container">
                                {{ $companies->links() }}
                            </div>

                        </div>
                        <div class="tab-pane fade" id="new" role="tabpanel" aria-labelledby="new-tab"
                            tabindex="0">
                            <div class="listing-list-cppo-grid ">
                                <div class="listing-grid-item">


                                </div>

                            </div>
                            <div class="tf-pagination">
                                <a class="prev page-numbers" href="#">
                                    <i class="icon-3"></i>
                                </a>
                                <a class="page-numbers" href="#">1</a>
                                <a class="page-numbers active" href="#">2</a>
                                <a class="page-numbers" href="#">3</a>
                                <a class="page-numbers" href="#">...</a>
                                <a class="next page-numbers" href="#">
                                    <i class="icon--1"></i>
                                </a>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="used" role="tabpanel" aria-labelledby="used-tab"
                            tabindex="0">
                            <div class="listing-list-cppo-grid ">
                                <div class="listing-grid-item">

                                </div>
                                <div class="listing-grid-item">
                                    <div class="listing-item-image">
                                        <div class="hover-listing-image">
                                            <div class="wrap-hover-listing">
                                                <div class="listing-item active" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo16.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo11.jpg"
                                                            class="swiper-image lazy tfcl-light-gallery"
                                                            alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item view-gallery" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo12.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                        <div class="overlay-limit">
                                                            <img src="./assets/images/cppo-list/img.png"
                                                                class="icon-img" alt="icon-map">
                                                            <p>2 more photos</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bullet-hover-listing">
                                                    <div class="bl-item active"></div>
                                                    <div class="bl-item"></div>
                                                    <div class="bl-item"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="#" class="icon-favorite">
                                            <i class="icon-heart-1-1"></i>
                                        </a>
                                        <span class="feature">Featured</span>
                                    </div>
                                    <div class="listing-item-content">
                                        <div class="listing-top-content">
                                            <h6 class="title"><a href="#">Mercedez benz - c class</a></h6>
                                            <div class="review-wrap">
                                                <div class="rating">
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                </div>
                                                <span class="review">( 2 Reviews )</span>
                                            </div>
                                            <div class="description">
                                                <ul>
                                                    <li class="listing-information fuel">
                                                        <i class="icon-gasoline-pump-1"></i>
                                                        <div class="inner">
                                                            <span>Fuel type</span>
                                                            <p>Petrol</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information size-engine">
                                                        <i class="icon-Group1"></i>
                                                        <div class="inner">
                                                            <span>Mileage</span>
                                                            <p>90 k.m</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information transmission">
                                                        <i class="icon-gearbox-1"></i>
                                                        <div class="inner">
                                                            <span>Transmission</span>
                                                            <p>Auto</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <ul class="list-controller">
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-heart-1-1"></i>
                                                        <span>Favorite</span>
                                                    </a>

                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-shuffle-2-11"></i>
                                                        <span>Compare</span>
                                                    </a>

                                                </li>
                                            </ul>
                                        </div>
                                        <div class="bottom-price-wrap">
                                            <div class="price-wrap">
                                                <p class="price">$489</p>
                                                <p class="price-sale">$399</p>
                                            </div>
                                            <div class="btn-read-more">
                                                <a class="more-link" href="listing-details.html">
                                                    <span>View details</span>
                                                    <i class="icon-arrow-right2"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="listing-grid-item">
                                    <div class="listing-item-image">
                                        <div class="hover-listing-image">
                                            <div class="wrap-hover-listing">
                                                <div class="listing-item active" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo23.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo11.jpg"
                                                            class="swiper-image lazy tfcl-light-gallery"
                                                            alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item view-gallery" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo12.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                        <div class="overlay-limit">
                                                            <img src="./assets/images/cppo-list/img.png"
                                                                class="icon-img" alt="icon-map">
                                                            <p>2 more photos</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bullet-hover-listing">
                                                    <div class="bl-item active"></div>
                                                    <div class="bl-item"></div>
                                                    <div class="bl-item"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="#" class="icon-favorite">
                                            <i class="icon-heart-1-1"></i>
                                        </a>
                                        <span class="feature">Featured</span>
                                    </div>
                                    <div class="listing-item-content">
                                        <div class="listing-top-content">
                                            <h6 class="title"><a href="#">Mercedez benz - c class</a></h6>
                                            <div class="review-wrap">
                                                <div class="rating">
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                </div>
                                                <span class="review">( 2 Reviews )</span>
                                            </div>
                                            <div class="description">
                                                <ul>
                                                    <li class="listing-information fuel">
                                                        <i class="icon-gasoline-pump-1"></i>
                                                        <div class="inner">
                                                            <span>Fuel type</span>
                                                            <p>Petrol</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information size-engine">
                                                        <i class="icon-Group1"></i>
                                                        <div class="inner">
                                                            <span>Mileage</span>
                                                            <p>90 k.m</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information transmission">
                                                        <i class="icon-gearbox-1"></i>
                                                        <div class="inner">
                                                            <span>Transmission</span>
                                                            <p>Auto</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <ul class="list-controller">
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-heart-1-1"></i>
                                                        <span>Favorite</span>
                                                    </a>

                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-shuffle-2-11"></i>
                                                        <span>Compare</span>
                                                    </a>

                                                </li>
                                            </ul>
                                        </div>
                                        <div class="bottom-price-wrap">
                                            <div class="price-wrap">
                                                <p class="price">$489</p>
                                                <p class="price-sale">$399</p>
                                            </div>
                                            <div class="btn-read-more">
                                                <a class="more-link" href="listing-details.html">
                                                    <span>View details</span>
                                                    <i class="icon-arrow-right2"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="listing-grid-item">
                                    <div class="listing-item-image">
                                        <div class="hover-listing-image">
                                            <div class="wrap-hover-listing">
                                                <div class="listing-item active" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo8.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo11.jpg"
                                                            class="swiper-image lazy tfcl-light-gallery"
                                                            alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item view-gallery" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo12.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                        <div class="overlay-limit">
                                                            <img src="./assets/images/cppo-list/img.png"
                                                                class="icon-img" alt="icon-map">
                                                            <p>2 more photos</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bullet-hover-listing">
                                                    <div class="bl-item active"></div>
                                                    <div class="bl-item"></div>
                                                    <div class="bl-item"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="#" class="icon-favorite">
                                            <i class="icon-heart-1-1"></i>
                                        </a>
                                        <span class="feature">Featured</span>
                                    </div>
                                    <div class="listing-item-content">
                                        <div class="listing-top-content">
                                            <h6 class="title"><a href="#">Mercedez benz - c class</a></h6>
                                            <div class="review-wrap">
                                                <div class="rating">
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                </div>
                                                <span class="review">( 2 Reviews )</span>
                                            </div>
                                            <div class="description">
                                                <ul>
                                                    <li class="listing-information fuel">
                                                        <i class="icon-gasoline-pump-1"></i>
                                                        <div class="inner">
                                                            <span>Fuel type</span>
                                                            <p>Petrol</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information size-engine">
                                                        <i class="icon-Group1"></i>
                                                        <div class="inner">
                                                            <span>Mileage</span>
                                                            <p>90 k.m</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information transmission">
                                                        <i class="icon-gearbox-1"></i>
                                                        <div class="inner">
                                                            <span>Transmission</span>
                                                            <p>Auto</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <ul class="list-controller">
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-heart-1-1"></i>
                                                        <span>Favorite</span>
                                                    </a>

                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-shuffle-2-11"></i>
                                                        <span>Compare</span>
                                                    </a>

                                                </li>
                                            </ul>
                                        </div>
                                        <div class="bottom-price-wrap">
                                            <div class="price-wrap">
                                                <p class="price">$489</p>
                                                <p class="price-sale">$399</p>
                                            </div>
                                            <div class="btn-read-more">
                                                <a class="more-link" href="listing-details.html">
                                                    <span>View details</span>
                                                    <i class="icon-arrow-right2"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="listing-grid-item">
                                    <div class="listing-item-image">
                                        <div class="hover-listing-image">
                                            <div class="wrap-hover-listing">
                                                <div class="listing-item active" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo17.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo11.jpg"
                                                            class="swiper-image lazy tfcl-light-gallery"
                                                            alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item view-gallery" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo12.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                        <div class="overlay-limit">
                                                            <img src="./assets/images/cppo-list/img.png"
                                                                class="icon-img" alt="icon-map">
                                                            <p>2 more photos</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bullet-hover-listing">
                                                    <div class="bl-item active"></div>
                                                    <div class="bl-item"></div>
                                                    <div class="bl-item"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="#" class="icon-favorite">
                                            <i class="icon-heart-1-1"></i>
                                        </a>
                                        <span class="feature">Featured</span>
                                    </div>
                                    <div class="listing-item-content">
                                        <div class="listing-top-content">
                                            <h6 class="title"><a href="#">Mercedez benz - c class</a></h6>
                                            <div class="review-wrap">
                                                <div class="rating">
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                </div>
                                                <span class="review">( 2 Reviews )</span>
                                            </div>
                                            <div class="description">
                                                <ul>
                                                    <li class="listing-information fuel">
                                                        <i class="icon-gasoline-pump-1"></i>
                                                        <div class="inner">
                                                            <span>Fuel type</span>
                                                            <p>Petrol</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information size-engine">
                                                        <i class="icon-Group1"></i>
                                                        <div class="inner">
                                                            <span>Mileage</span>
                                                            <p>90 k.m</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information transmission">
                                                        <i class="icon-gearbox-1"></i>
                                                        <div class="inner">
                                                            <span>Transmission</span>
                                                            <p>Auto</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <ul class="list-controller">
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-heart-1-1"></i>
                                                        <span>Favorite</span>
                                                    </a>

                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-shuffle-2-11"></i>
                                                        <span>Compare</span>
                                                    </a>

                                                </li>
                                            </ul>
                                        </div>
                                        <div class="bottom-price-wrap">
                                            <div class="price-wrap">
                                                <p class="price">$489</p>
                                                <p class="price-sale">$399</p>
                                            </div>
                                            <div class="btn-read-more">
                                                <a class="more-link" href="listing-details.html">
                                                    <span>View details</span>
                                                    <i class="icon-arrow-right2"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="listing-grid-item">
                                    <div class="listing-item-image">
                                        <div class="hover-listing-image">
                                            <div class="wrap-hover-listing">
                                                <div class="listing-item active" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo21.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo11.jpg"
                                                            class="swiper-image lazy tfcl-light-gallery"
                                                            alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item view-gallery" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo12.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                        <div class="overlay-limit">
                                                            <img src="./assets/images/cppo-list/img.png"
                                                                class="icon-img" alt="icon-map">
                                                            <p>2 more photos</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bullet-hover-listing">
                                                    <div class="bl-item active"></div>
                                                    <div class="bl-item"></div>
                                                    <div class="bl-item"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="#" class="icon-favorite">
                                            <i class="icon-heart-1-1"></i>
                                        </a>
                                        <span class="feature">Featured</span>
                                    </div>
                                    <div class="listing-item-content">
                                        <div class="listing-top-content">
                                            <h6 class="title"><a href="#">Mercedez benz - c class</a></h6>
                                            <div class="review-wrap">
                                                <div class="rating">
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                </div>
                                                <span class="review">( 2 Reviews )</span>
                                            </div>
                                            <div class="description">
                                                <ul>
                                                    <li class="listing-information fuel">
                                                        <i class="icon-gasoline-pump-1"></i>
                                                        <div class="inner">
                                                            <span>Fuel type</span>
                                                            <p>Petrol</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information size-engine">
                                                        <i class="icon-Group1"></i>
                                                        <div class="inner">
                                                            <span>Mileage</span>
                                                            <p>90 k.m</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information transmission">
                                                        <i class="icon-gearbox-1"></i>
                                                        <div class="inner">
                                                            <span>Transmission</span>
                                                            <p>Auto</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <ul class="list-controller">
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-heart-1-1"></i>
                                                        <span>Favorite</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-shuffle-2-11"></i>
                                                        <span>Compare</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="bottom-price-wrap">
                                            <div class="price-wrap">
                                                <p class="price">$489</p>
                                                <p class="price-sale">$399</p>
                                            </div>
                                            <div class="btn-read-more">
                                                <a class="more-link" href="listing-details.html">
                                                    <span>View details</span>
                                                    <i class="icon-arrow-right2"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="listing-grid-item">
                                    <div class="listing-item-image">
                                        <div class="hover-listing-image">
                                            <div class="wrap-hover-listing">
                                                <div class="listing-item active" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo9.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo11.jpg"
                                                            class="swiper-image lazy tfcl-light-gallery"
                                                            alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item view-gallery" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo12.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                        <div class="overlay-limit">
                                                            <img src="./assets/images/cppo-list/img.png"
                                                                class="icon-img" alt="icon-map">
                                                            <p>2 more photos</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bullet-hover-listing">
                                                    <div class="bl-item active"></div>
                                                    <div class="bl-item"></div>
                                                    <div class="bl-item"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="#" class="icon-favorite">
                                            <i class="icon-heart-1-1"></i>
                                        </a>
                                        <span class="feature">Featured</span>
                                    </div>
                                    <div class="listing-item-content">
                                        <div class="listing-top-content">
                                            <h6 class="title"><a href="#">Mercedez benz - c class</a></h6>
                                            <div class="review-wrap">
                                                <div class="rating">
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                </div>
                                                <span class="review">( 2 Reviews )</span>
                                            </div>
                                            <div class="description">
                                                <ul>
                                                    <li class="listing-information fuel">
                                                        <i class="icon-gasoline-pump-1"></i>
                                                        <div class="inner">
                                                            <span>Fuel type</span>
                                                            <p>Petrol</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information size-engine">
                                                        <i class="icon-Group1"></i>
                                                        <div class="inner">
                                                            <span>Mileage</span>
                                                            <p>90 k.m</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information transmission">
                                                        <i class="icon-gearbox-1"></i>
                                                        <div class="inner">
                                                            <span>Transmission</span>
                                                            <p>Auto</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <ul class="list-controller">
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-heart-1-1"></i>
                                                        <span>Favorite</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-shuffle-2-11"></i>
                                                        <span>Compare</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="bottom-price-wrap">
                                            <div class="price-wrap">
                                                <p class="price">$489</p>
                                                <p class="price-sale">$399</p>
                                            </div>
                                            <div class="btn-read-more">
                                                <a class="more-link" href="listing-details.html">
                                                    <span>View details</span>
                                                    <i class="icon-arrow-right2"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="listing-grid-item">
                                    <div class="listing-item-image">
                                        <div class="hover-listing-image">
                                            <div class="wrap-hover-listing">
                                                <div class="listing-item active" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo18.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo11.jpg"
                                                            class="swiper-image lazy tfcl-light-gallery"
                                                            alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item view-gallery" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo12.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                        <div class="overlay-limit">
                                                            <img src="./assets/images/cppo-list/img.png"
                                                                class="icon-img" alt="icon-map">
                                                            <p>2 more photos</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bullet-hover-listing">
                                                    <div class="bl-item active"></div>
                                                    <div class="bl-item"></div>
                                                    <div class="bl-item"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="#" class="icon-favorite">
                                            <i class="icon-heart-1-1"></i>
                                        </a>
                                        <span class="feature">Featured</span>
                                    </div>
                                    <div class="listing-item-content">
                                        <div class="listing-top-content">
                                            <h6 class="title"><a href="#">Mercedez benz - c class</a></h6>
                                            <div class="review-wrap">
                                                <div class="rating">
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                </div>
                                                <span class="review">( 2 Reviews )</span>
                                            </div>
                                            <div class="description">
                                                <ul>
                                                    <li class="listing-information fuel">
                                                        <i class="icon-gasoline-pump-1"></i>
                                                        <div class="inner">
                                                            <span>Fuel type</span>
                                                            <p>Petrol</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information size-engine">
                                                        <i class="icon-Group1"></i>
                                                        <div class="inner">
                                                            <span>Mileage</span>
                                                            <p>90 k.m</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information transmission">
                                                        <i class="icon-gearbox-1"></i>
                                                        <div class="inner">
                                                            <span>Transmission</span>
                                                            <p>Auto</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <ul class="list-controller">
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-heart-1-1"></i>
                                                        <span>Favorite</span>
                                                    </a>

                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-shuffle-2-11"></i>
                                                        <span>Compare</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="bottom-price-wrap">
                                            <div class="price-wrap">
                                                <p class="price">$489</p>
                                                <p class="price-sale">$399</p>
                                            </div>
                                            <div class="btn-read-more">
                                                <a class="more-link" href="listing-details.html">
                                                    <span>View details</span>
                                                    <i class="icon-arrow-right2"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="listing-grid-item">
                                    <div class="listing-item-image">
                                        <div class="hover-listing-image">
                                            <div class="wrap-hover-listing">
                                                <div class="listing-item active" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo21.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo11.jpg"
                                                            class="swiper-image lazy tfcl-light-gallery"
                                                            alt="images">
                                                    </div>
                                                </div>
                                                <div class="listing-item view-gallery" title="Lexus LC Hybrid 2024">
                                                    <div class="images">
                                                        <img src="./assets/images/cppo-list/cppo12.jpg"
                                                            class="swiper-image tfcl-light-gallery" alt="images">
                                                        <div class="overlay-limit">
                                                            <img src="./assets/images/cppo-list/img.png"
                                                                class="icon-img" alt="icon-map">
                                                            <p>2 more photos</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bullet-hover-listing">
                                                    <div class="bl-item active"></div>
                                                    <div class="bl-item"></div>
                                                    <div class="bl-item"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="#" class="icon-favorite">
                                            <i class="icon-heart-1-1"></i>
                                        </a>
                                        <span class="feature">Featured</span>
                                    </div>
                                    <div class="listing-item-content">
                                        <div class="listing-top-content">
                                            <h6 class="title"><a href="#">Mercedez benz - c class</a></h6>
                                            <div class="review-wrap">
                                                <div class="rating">
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                    <i class="icon-Vector3"></i>
                                                </div>
                                                <span class="review">( 2 Reviews )</span>
                                            </div>
                                            <div class="description">
                                                <ul>
                                                    <li class="listing-information fuel">
                                                        <i class="icon-gasoline-pump-1"></i>
                                                        <div class="inner">
                                                            <span>Fuel type</span>
                                                            <p>Petrol</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information size-engine">
                                                        <i class="icon-Group1"></i>
                                                        <div class="inner">
                                                            <span>Mileage</span>
                                                            <p>90 k.m</p>
                                                        </div>
                                                    </li>
                                                    <li class="listing-information transmission">
                                                        <i class="icon-gearbox-1"></i>
                                                        <div class="inner">
                                                            <span>Transmission</span>
                                                            <p>Auto</p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <ul class="list-controller">
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-heart-1-1"></i>
                                                        <span>Favorite</span>
                                                    </a>

                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="icon-shuffle-2-11"></i>
                                                        <span>Compare</span>
                                                    </a>

                                                </li>
                                            </ul>
                                        </div>
                                        <div class="bottom-price-wrap">
                                            <div class="price-wrap">
                                                <p class="price">$489</p>
                                                <p class="price-sale">$399</p>
                                            </div>
                                            <div class="btn-read-more">
                                                <a class="more-link" href="listing-details.html">
                                                    <span>View details</span>
                                                    <i class="icon-arrow-right2"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tf-pagination">
                                <a class="prev page-numbers" href="#">
                                    <i class="icon-3"></i>
                                </a>
                                <a class="page-numbers" href="#">1</a>
                                <a class="page-numbers active" href="#">2</a>
                                <a class="page-numbers" href="#">3</a>
                                <a class="page-numbers" href="#">...</a>
                                <a class="next page-numbers" href="#">
                                    <i class="icon--1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
