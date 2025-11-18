<!-- Slide -->
<div class="widget-tf-slider ">
    <div class="slider-wrap swiper-wrapper">
        @foreach ($sliders as $slider)
            <div class="tf-slide-item swiper-slide">


                @if (isset($slider['background_image']))
                    <div class="slide-item-image">
                        <img src="{{ asset('storage/' . $slider['background_image']) }}" alt="">
                        <div class="overlay"></div>
                    </div>
                @endif

                <div class="slide-item-content">
                    <div class="slide-content">
                        <span class="wow fadeInUp sub-title" data-wow-delay="100ms" data-wow-duration="2000ms">در راستای
                            حمایت از حقوق مصرف کنندگان</span>
                        <h1 class=" title-slide wow slideInUp" data-wow-delay="50ms" data-wow-duration="200ms">
                            {{ $slider['title'] ?? '' }}</h1>
                        <p class="description wow fadeInUp" data-wow-delay="300ms" data-wow-duration="2000ms">
                            {{ $slider['description'] ?? '' }}
                        <div class="box">
                            <!-- Button -->
                            <div class="btn-main wow fadeInUp" data-wow-delay="400ms" data-wow-duration="2000ms">


                                @if (isset($slider['button_text']) && isset($slider['button_url']))
                                    <a href="{{ $slider['button_url'] }}" class="button_main_inner ">
                                        <span>
                                            {{ $slider['button_text'] }}
                                        </span>
                                    </a>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>


    <!-- Add navigation buttons -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>

    <!-- Add pagination dots -->
    <div class="swiper-pagination"></div>
</div><!-- Slide -->
