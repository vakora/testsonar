<div class="widget-cppo-service">
    <div class="themesflat-container">
        <div class="header-section tab-cppo-service">
            <div class="heading-section">
                <span class="mb-6 sub-title wow fadeInUp">برایند نظرسنجی های صورت گرفته</span>
                <h2 class="title wow fadeInUp">شرکتهای شاخص</h2>
            </div>

            <!-- Conference Tabs -->
            <ul class="nav nav-pills justify-content-end" id="pills-tab-service" role="tablist">
                @foreach ($conferences as $conference)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $activeConferenceId == $conference->id ? 'active' : '' }}"
                            wire:click="loadCompanies({{ $conference->id }})" type="button" role="tab"
                            aria-selected="{{ $activeConferenceId == $conference->id ? 'true' : 'false' }}">
                            {{ $conference->name }}
                        </button>
                    </li>
                @endforeach
            </ul>

        </div>

        <!-- Companies Content Area -->
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-conference-{{ $activeConferenceId }}" role="tabpanel">
                <!-- Companies List -->
                <div class="cppo-list-item">
                    @forelse($featuredCompanies as $company)
                        <div class="tf-cppo-service">
                            <a href="{{ route('company.show', $company->slug) }}" class="image">
                                <div class="listing-images">
                                    <div class="hover-listing-image">
                                        <div class="wrap-hover-listing">
                                            <div class="listing-item active" title="{{ $company->company_name }}">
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
                                            <div class="listing-item" title="{{ $company->company_name }}">
                                                <div class="images">
                                                    @if ($company->secondary_image)
                                                        <img src="{{ asset('storage/' . $company->secondary_image) }}"
                                                            class="swiper-image tfcl-light-gallery"
                                                            alt="{{ $company->company_name }}">
                                                    @elseif($company->logo)
                                                        <img src="{{ asset('storage/' . $company->logo) }}"
                                                            class="swiper-image tfcl-light-gallery"
                                                            alt="{{ $company->company_name }}">
                                                    @else
                                                        <img src="{{ asset('assets/images/products/no-image.png') }}"
                                                            class="swiper-image tfcl-light-gallery" alt="No Image">
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="bullet-hover-listing">
                                                <div class="bl-item active"></div>
                                                <div class="bl-item"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <div class="content">
                                <span
                                    class="sub-title">{{ $company->productGroup ? $company->productGroup->name : 'دسته‌بندی نشده' }}</span>
                                <h6 class="title"><a wire:navigate
                                        href="{{ route('company.show', $company->slug) }}">{{ $company->company_name }}</a>
                                </h6>
                                <span class="price">{{ $company->votes_count ?? 0 }} رای</span>

                                <div class="bottom-btn-wrap">
                                    <div class="btn-read-more">
                                        <a class="more-link" href="{{ route('company.show', $company->slug) }}"
                                            wire:navigate>

                                            <span>مشاهده شرکت</span>
                                            <i class="icon-arrow-right2"></i>
                                        </a>
                                    </div>
                                    <div class="btn-group">
                                        <a href="#" class="icon-service">
                                            <i class="icon-heart-1-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="no-companies">
                            <p>هیچ شرکتی برای این همایش یافت نشد</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
