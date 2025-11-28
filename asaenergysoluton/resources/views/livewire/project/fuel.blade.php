<section class="w-full justify-center  " >

    <div class=" ms-8 md:ms-10 pt-12">

        <h3 class="text-3xl ms-7 font-bold"><span class="h-8 w-12  text-amber-400  bg-amber-400 "></span> Our Product and Services</h3>
        <p class=" ms-12 text-m p-4 max-w-xl "  >Perfect Solution for Industry</p>

    </div>

    <div class="swiper productSwiper mx-auto max-w-[1200px] w-[90vw] px-4  ">

        <div class="swiper-wrapper   ">

               @foreach ($this->products as $product)
            <!-- Slide 1 -->
            <div class="swiper-slide flex justify-center  ">
                <div class="w-full bg-white rounded-lg shadow-sm overflow-hidden border">

                    <img src="{{ asset( 'product/'.$product->image) }}" class="w-full h-40 object-cover">

                    <div class="p-6 text-start h-20pc ">
                        <h3 class="text-lg font-semibold  ">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mt-2">
                         
                            {{ \Illuminate\Support\Str::words($product->description, 10, '...') }}
                        </p>

                 
                <a href=" {{  route('product',$product->id) }} " class=" text-amber-500 font-semibold text-sm mb-2 inline-flex items-center">
                            VIEW DETAILS →
                        </a>
                    </div>

                </div>
            </div>
    @endforeach
            <!-- Repeat more slides... -->
        </div>

        <!-- Buttons MUST be here -->
        <button class="swiper-button-prev w-10 h-10 bg-white shadow-md rounded-full flex items-center justify-center border border-gray-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <button class="swiper-button-next w-10 h-10 bg-white shadow-md rounded-full flex items-center justify-center border border-gray-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <div class="swiper-pagination mt-5"></div>

    </div>

</section>

<script>




    const swiper = new Swiper(".productSwiper", {
        loop: true,
        spaceBetween: 20,

            autoplay: {
      delay: 2500,
      disableOnInteraction: false,
      pauseOnMouseEnter: true,
    },
        slidesPerView: 1,

        breakpoints: {
            640: { slidesPerView: 1 },
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },

        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>

