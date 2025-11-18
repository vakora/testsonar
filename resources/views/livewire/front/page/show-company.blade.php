<div>
    <div class="mt-10 tf-page-title">
        <div class="themesflat-container full">
            <div class="page-title t-al-center">
                <span><a href="{{ route('home') }}" wire:navigate>خانه</a>
                </span>
                <h1 class="main-title" style="font-size:24px;">{{ $company->company_name }}</h1>
                <h2 class="main-title2" style="color:#fff;font-size:20px;"> {{ $company->productGroup->name }}</h2>
            </div>
        </div>
    </div>

    <div class="widget-breakcrumb">
        <div class="themesflat-container">
            <div class="breakcrumb">
                <div class="title-breakcrumb">
                    <a class="home" href="#">خانه</a>
                    <span>مشخصات شرکت</span>
                </div>
            </div>
        </div>
    </div>

    <div class="widget-property-detail">
        <div class="themesflat-container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="flex wrap-property-cppo">
                        <div class="box-1">
                            <div class="flex icon-box-info">

                                <div class="flex info">
                                    <span>رسته:</span>
                                    <div class="info">{{ $company->productGroup->name }}</div>
                                </div>
                            </div>
                            <div class="title-heading">
                                <div class="info">{{ $company->company_name }}</div>
                            </div>

                            <div class="text-address">
                                <i class="icon-map-1-1"></i>
                                <div class="info">{{ $company->state->name }}</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">

                    @if ($company->sliders->count() > 0)
                        <div class="gallary-property-details">
                            <div
                                class="swiper property-gallary2 swiper-container-initialized swiper-container-horizontal swiper-container-pointer-events swiper-container-rtl">
                                <div class="swiper-wrapper" id="swiper-wrapper-e9d30ee2ac3382b2" aria-live="polite"
                                    style="transform: translate3d(0px, 0px, 0px);">
                                    @foreach ($company->sliders as $slider)
                                        <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 10"
                                            style="width: 1273px; margin-left: 10px;">

                                            <img src="{{ asset('storage/' . $slider->image) }}"
                                                alt="{{ $slider->title }}">
                                        </div>
                                    @endforeach


                                </div>
                                <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"
                                    aria-controls="swiper-wrapper-e9d30ee2ac3382b2" aria-disabled="false"></div>
                                <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button"
                                    aria-label="Previous slide" aria-controls="swiper-wrapper-e9d30ee2ac3382b2"
                                    aria-disabled="true"></div>
                                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                            </div>
                            <div
                                class="swiper property-gallary swiper-container-initialized swiper-container-horizontal swiper-container-pointer-events swiper-container-free-mode swiper-container-rtl swiper-container-thumbs">
                                <div class="swiper-wrapper" id="swiper-wrapper-79d6b0a536276566" aria-live="polite"
                                    style="transform: translate3d(0px, 0px, 0px);">
                                    @foreach ($company->sliders as $slider)
                                        <div class="swiper-slide {{ $key === 0 ? 'swiper-slide-active swiper-slide-thumb-active' : '' }}"
                                            role="group"
                                            aria-label="{{ $key + 1 }} / {{ $company->sliders->count() }}">
                                            <img src="{{ asset('storage/' . $slider->image) }}"
                                                alt="{{ $slider->title }}">

                                        </div>
                                    @endforeach
                                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                </div>
                            </div>



                            <div class="gallary-property-details">
                                <div
                                    class="swiper property-gallary2 swiper-container-initialized swiper-container-horizontal swiper-container-pointer-events swiper-container-rtl">
                                    <div class="swiper-wrapper" id="swiper-wrapper-62137e97dc19707b" aria-live="polite"
                                        style="transform: translate3d(0px, 0px, 0px);">
                                        <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 10"
                                            style="width: 1157px; margin-left: 10px;">
                                            <img src="{{ asset('assets/images/slider-placeholder.jpg') }}"
                                                alt="{{ $company->company_name }}">
                                        </div>
                                    </div>
                                    <div class="swiper-button-next" tabindex="0" role="button"
                                        aria-label="Next slide" aria-controls="swiper-wrapper-62137e97dc19707b"
                                        aria-disabled="false"></div>
                                    <div class="swiper-button-prev swiper-button-disabled" tabindex="-1" role="button"
                                        aria-label="Previous slide" aria-controls="swiper-wrapper-62137e97dc19707b"
                                        aria-disabled="true"></div>
                                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                                </div>
                                <div
                                    class="swiper property-gallary swiper-container-initialized swiper-container-horizontal swiper-container-pointer-events swiper-container-free-mode swiper-container-rtl swiper-container-thumbs">
                                    <div class="swiper-wrapper" id="swiper-wrapper-61b3f1445e899b83" aria-live="polite"
                                        style="transform: translate3d(0px, 0px, 0px);">

                                        @foreach ($company->sliders as $slider)
                                            <div class="swiper-slide {{ $key === 0 ? 'swiper-slide-active swiper-slide-thumb-active' : '' }}"
                                                role="group"
                                                aria-label="{{ $key + 1 }} / {{ $company->sliders->count() }}">
                                                <img src="{{ asset('storage/' . $slider->image) }}"
                                                    alt="{{ $slider->title }}">

                                            </div>

                                            {{-- <div class="swiper-slide {{ $key === 0 ? 'swiper-slide-active swiper-slide-thumb-active' : '' }}"
                                                role="group"
                                                aria-label="{{ $key + 1 }} / {{ $company->sliders->count() }}">
                                                style="width: 215.4px; margin-left: 20px;">
                                                <img src="{{ asset('assets/images/slider-thumb-placeholder.jpg') }}"
                                                    alt="{{ $company->company_name }}">
                                            </div> --}}
                                        @endforeach

                                    </div>
                                    <span class="swiper-notification" aria-live="assertive"
                                        aria-atomic="true"></span>
                                </div>
                            </div>

                    @endif

                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 col-md-12">

                    <ul class="nav nav-pills form-v4 justify-flex-start " id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-home" type="button" role="tab"
                                aria-controls="pills-home" aria-selected="true">معرفی شرکت</button>
                        </li>

                        @if ($company->conference->is_public)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-poll-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-poll" type="button" role="tab"
                                    aria-controls="pills-poll" aria-selected="false">شرکت در نظر سنجی</button>
                            </li>
                        @endif
                    </ul>
                    <div class="tab-content form-v4-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                            aria-labelledby="pills-home-tab">
                            <div class="post-property">
                                <div class="wrap-description wrap-style">
                                    <h4 class="title">معرفی شرکت</h4>

                                    {!! $company->bio !!}
                                </div>
                                <div class="wrap-cppo-overview wrap-style">
                                    <h4 class="title">مشخصات شرکت</h4>
                                    <div class="listing-info">
                                        <div class="row">
                                            <div class="col-xl-6 col-md-6 item">
                                                <div class="inner listing-infor-box">
                                                    <div class="icon">
                                                        <i class="icon-Vector-7"></i>
                                                    </div>
                                                    <div class="content-listing-info">
                                                        <span class="listing-info-title">نام کالا</span>
                                                        <p class="listing-info-value">{{ $company->goods_name }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-md-6 item">
                                                <div class="inner listing-infor-box">
                                                    <div class="icon">
                                                        <i class="icon-Vector-7"></i>
                                                    </div>
                                                    <div class="content-listing-info">
                                                        <span
                                                            class="listing-info-title">{{ __('company.fields.brand_name') }}</span>
                                                        <p class="listing-info-value">{{ $company->brand_name }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-md-6 item">
                                                <div class="inner listing-infor-box">
                                                    <div class="icon">
                                                        <i class="icon-Vector-7"></i>
                                                    </div>
                                                    <div class="content-listing-info">
                                                        <span
                                                            class="listing-info-title">{{ __('company.fields.licensing_authority') }}</span>
                                                        <p class="listing-info-value">
                                                            {{ $company->licensing_authority }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-md-6 item">
                                                <div class="inner listing-infor-box">
                                                    <div class="icon">
                                                        <i class="icon-Vector-7"></i>
                                                    </div>
                                                    <div class="content-listing-info">
                                                        <span
                                                            class="listing-info-title">{{ __('company.fields.registration_date') }}</span>
                                                        <p class="listing-info-value">
                                                            {{ $company->registration_date }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-md-6 item">
                                                <div class="inner listing-infor-box">
                                                    <div class="icon">
                                                        <i class="icon-Vector-7"></i>
                                                    </div>
                                                    <div class="content-listing-info">
                                                        <span
                                                            class="listing-info-title">{{ __('company.fields.distribution_type') }}</span>
                                                        <p class="listing-info-value">
                                                            {{ $company->distribution_type }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-md-6 item">
                                                <div class="inner listing-infor-box">
                                                    <div class="icon">
                                                        <i class="icon-Vector-7"></i>
                                                    </div>
                                                    <div class="content-listing-info">
                                                        <span
                                                            class="listing-info-title">{{ __('company.fields.after_sales') }}</span>
                                                        <p class="listing-info-value">{{ $company->after_sales }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="wrap-cppo-review wrap-style">
                                    <h4 class="title">میانگین امتیازات</h4>
                                    <div class="listing-customer-review">
                                        <div id="overall-rating-progress" class="progress">
                                            <svg class="progress-circle" width="187" height="186"
                                                viewBox="0 0 187 186" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M186 93C186 144.362 144.362 186 93 186C41.6375 186 0 144.362 0 93C0 41.6375 41.6375 0 93 0C144.362 0 186 41.6375 186 93ZM7.84935 93C7.84935 140.027 45.9726 178.151 93 178.151C140.027 178.151 178.151 140.027 178.151 93C178.151 45.9726 140.027 7.84935 93 7.84935C45.9726 7.84935 7.84935 45.9726 7.84935 93Z"
                                                    fill="#F6F6F6"></path>
                                                <path
                                                    d="M182.747 65.2706C189.087 85.458 188.32 107.192 180.572 126.887C172.824 146.582 158.559 163.063 140.128 173.61C121.698 184.157 100.204 188.141 79.1915 184.905C58.1789 181.668 38.903 171.404 24.5432 155.807C10.1834 140.209 1.59749 120.209 0.201677 99.105C-1.19414 78.0013 4.68351 57.0547 16.8651 39.7202C29.0468 22.3857 46.8047 9.69872 67.2099 3.75201C87.6151 -2.1947 109.449 -1.04598 129.109 7.0087L126.104 14.2665C108.103 6.89165 88.1118 5.83988 69.4288 11.2847C50.7459 16.7295 34.4867 28.3456 23.3332 44.2171C12.1798 60.0885 6.7982 79.2672 8.0762 98.5897C9.35421 117.912 17.2155 136.224 30.3633 150.506C43.5111 164.787 61.1601 174.184 80.3992 177.148C99.6382 180.111 119.318 176.463 136.193 166.806C153.068 157.149 166.129 142.06 173.223 124.027C180.317 105.994 181.019 86.0945 175.214 67.611L182.747 65.2706Z"
                                                    fill="#D01818"></path>
                                            </svg>

                                            <div class="progress-text" data-progress="0">
                                                <p>میانگین رتبه بندی</p>
                                                <h3 class="overall-rating-number">4.4</h3>
                                                <p>از 5</p>
                                            </div>
                                        </div>
                                        <div class="overall-rating-detail">
                                            <div class="overall-rating-detail-item">
                                                <label class="overall-rating-detail-label">شاخص امتیاز 1</label>
                                                <div class="content">
                                                    <div class="rating-info">
                                                        <span>امتیاز 4.8 </span>
                                                        <div class="overall-rating-detail-star">
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <span>5.0</span>
                                                        </div>
                                                    </div>
                                                    <div class=" bg-primary overall-rating-detail-progress"
                                                        role="progressbar" aria-valuenow="60" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="overall-rating-detail-item">
                                                <label class="overall-rating-detail-label">شاخص امتیاز 1</label>
                                                <div class="content">
                                                    <div class="rating-info">
                                                        <span>امتیاز 4.8 </span>
                                                        <div class="overall-rating-detail-star">
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <span>5.0</span>
                                                        </div>
                                                    </div>
                                                    <div class=" bg-primary overall-rating-detail-progress"
                                                        role="progressbar" aria-valuenow="60" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="overall-rating-detail-item">
                                                <label class="overall-rating-detail-label">شاخص امتیاز 1</label>
                                                <div class="content">
                                                    <div class="rating-info">
                                                        <span>امتیاز 4.8 </span>
                                                        <div class="overall-rating-detail-star">
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <span>5.0</span>
                                                        </div>
                                                    </div>
                                                    <div class=" bg-primary overall-rating-detail-progress"
                                                        role="progressbar" aria-valuenow="60" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="overall-rating-detail-item">
                                                <label class="overall-rating-detail-label">شاخص امتیاز 1</label>
                                                <div class="content">
                                                    <div class="rating-info">
                                                        <span>امتیاز 4.8 </span>
                                                        <div class="overall-rating-detail-star">
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <i class="icon-Vector3"></i>
                                                            <span>5.0</span>
                                                        </div>
                                                    </div>
                                                    <div class=" bg-primary overall-rating-detail-progress"
                                                        role="progressbar" aria-valuenow="60" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>


                        @if ($company->conference->is_public)
                            <div class="tab-pane fade" id="pills-poll" role="tabpanel"
                                aria-labelledby="pills-poll-tab">
                                @livewire('front.page.company-poll', ['company' => $company])
                            </div>
                        @endif


                    </div>



                </div>
                <div class="col-lg-4 col-md-12">

                    <div class="author-contact-listing-wrap">
                        <div class="author-contact-wrap">
                            <div class="author-contact-avatar">

                                @if ($company->logo)
                                    <img src="{{ asset('storage/' . $company->logo) }}"
                                        alt="{{ $company->company_name }} logo">
                                @else
                                    <img src="{{ asset('assets/images/company-placeholder.jpg') }}"
                                        alt="Default company logo">
                                @endif

                            </div>
                            <div class="author-contact-info">
                                <h4 class="name">
                                    <span class="name">{{ $company->user->name }}</span>
                                </h4>
                                <p class="desc">{{ $company->user->job_title }}</p>
                                @if ($company->tel_office)
                                    <span class="number-phone">
                                        <i class=" icon-Group-14"></i>
                                        {{ $company->user->tel_office }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <ul class="contact-info">
                                <li class="info-item">
                                    <span class="info-title">
                                        <i class=" icon-Group-14"></i>
                                        تلفن تماس
                                    </span>
                                    <p class="info-value">{{ $company->tel_factory }}</p>
                                </li>
                                <li class="info-item">
                                    <span class="info-title">
                                        <i class="icon-map-1-1"></i>
                                        آدرس کارخانه تماس
                                    </span>
                                    <p class="info-value">{{ $company->address_factory }}</p>
                                </li>
                                <li class="info-item">
                                    <span class="info-title">
                                        <i class=" icon-shuffle-2-1"></i>
                                        فکس
                                    </span>
                                    <p class="info-value">{{ $company->fax }}</p>
                                </li>
                                <li class="info-item">
                                    <span class="info-title">
                                        <i class="icon-search-1"></i>
                                        وب سایت
                                    </span>
                                    <p class="info-value">{{ $company->website }}</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    @push('footer_js')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize tabs
                const tabLinks = document.querySelectorAll('.menu-tab .item-title');
                const tabContents = document.querySelectorAll('.content-tab .content-inner');

                tabLinks.forEach((tab, index) => {
                    tab.addEventListener('click', () => {
                        // Remove active class from all tabs
                        tabLinks.forEach(t => t.classList.remove('active'));
                        tabContents.forEach(c => c.classList.remove('active'));

                        // Add active class to current tab
                        tab.classList.add('active');
                        tabContents[index].classList.add('active');
                    });
                });

                // Initialize slider if it exists

                var swiper = new Swiper(".property-gallary", {
                    spaceBetween: 20,
                    slidesPerView: 7,
                    freeMode: true,
                    watchSlidesProgress: true,
                    breakpoints: {
                        0: {
                            slidesPerView: 3,
                        },
                        480: {
                            slidesPerView: 3,
                        },
                        767: {
                            slidesPerView: 5,
                        },
                    },
                });
                var swiper2 = new Swiper(".property-gallary2", {
                    spaceBetween: 10,
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                    thumbs: {
                        swiper: swiper,
                    },
                });
            });
        </script>
    @endpush

    @push('styles')
        <style>
            .contact-info .info-item {
                margin: 15px;
            }

            .contact-info .info-value {
                padding-right: 15px;
            }

            .company-bio {
                padding: 20px;
                line-height: 1.8;
            }

            .gallery-slider {
                position: relative;
                overflow: hidden;
            }

            .gallery-item {
                position: relative;
            }

            .gallery-item img {
                width: 100%;
                height: auto;
                border-radius: 8px;
            }

            .gallery-caption {
                padding: 15px;
                background-color: rgba(0, 0, 0, 0.7);
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                color: #fff;
                border-bottom-left-radius: 8px;
                border-bottom-right-radius: 8px;
            }

            .gallery-caption h4 {
                margin-bottom: 5px;
                font-size: 18px;
            }

            .related-companies {
                display: grid;
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .company-card {
                border: 1px solid #eee;
                border-radius: 8px;
                padding: 15px;
                transition: all 0.3s ease;
            }

            .company-card:hover {
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .company-name {
                font-size: 16px;
                margin-bottom: 5px;
            }

            .company-category {
                font-size: 13px;
                color: #777;
                margin-bottom: 10px;
            }

            .company-location {
                display: flex;
                align-items: center;
                font-size: 14px;
                color: #555;
                margin-bottom: 15px;
            }

            .company-location i {
                margin-left: 5px;
            }

            .view-details-btn {
                display: inline-flex;
                align-items: center;
                background-color: #f5f5f5;
                padding: 8px 15px;
                border-radius: 20px;
                font-size: 14px;
                transition: all 0.3s ease;
            }

            .view-details-btn:hover {
                background-color: #007bff;
                color: #fff;
            }

            .view-details-btn i {
                margin-right: 5px;
            }
        </style>
    @endpush


</div>
