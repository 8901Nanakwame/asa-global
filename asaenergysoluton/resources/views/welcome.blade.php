<x-app>



    <!-- Vertical Swiper (No HTML headers) -->

    <!-- Swiper container -->

    {{-- content --}}


    <main class="pt-20">

        <header class="headermain  relative w-full h-screen overflow-hidden z-0 ">
            <div class="swiper headerSwiper h-full z-0">
                <div class="swiper-wrapper z-0 ">
                    <div class="swiper-slide flex items-center justify-center bg-cover bg-center h-full  "
                        style="background-image: url('{{ asset('product3.jpg') }}')">
                        <div class="absolute inset-0 bg-black/40"></div>
                        <div class="relative z-10 text-center px-6 flex  flex-col items-center justify-center  h-full">
                            <p class="text-white text-4xl md:text-6xl font-extrabold leading-tight">Reliable Energy
                                Solutions</p>
                            <p class="mt-4 text-white/90 text-lg md:text-xl max-w-2xl mx-auto">Supplying clean, safe and
                                affordable energy across Ghana.</p>
                            <div class="mt-6 flex justify-center gap-4">
                                <a href="{{ route('midstream') }}"
                                    class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg">Our Services</a>
                                <a href="{{ route('about') }}"
                                    class="bg-white/90 hover:bg-white text-gray-900 px-5 py-3 rounded-lg">Contact Us</a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide flex items-center justify-center bg-cover bg-center h-full  "
                        style="background-image: url('{{ asset('midstream and trading.webp') }}')">
                        <div class="absolute inset-0 bg-black/40"></div>
                        <div class="relative z-10 text-center px-6 flex  flex-col items-center justify-center  h-full">
                            <p class="text-white text-4xl md:text-6xl font-extrabold leading-tight">Integrated
                                Midstream & Upstream</p>
                            <p class="mt-4 text-white/90 text-lg md:text-xl max-w-2xl mx-auto">From procurement to
                                distribution — a full supply chain partner.</p>
                            <div class="mt-6">
                                <a href="{{ route('upstream') }}"
                                    class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg">Learn More</a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide flex items-center justify-center bg-cover bg-center h-full  "
                        style="background-image: url('{{ asset('about person.jpeg') }}')">
                        <div class="absolute inset-0 bg-black/40"></div>
                        <div class="relative z-10 text-center px-6 flex  flex-col items-center justify-center  h-full">
                            <p class="text-white text-4xl md:text-6xl font-extrabold leading-tight">Committed to
                                Communities</p>
                            <p class="mt-4 text-white/90 text-lg md:text-xl max-w-2xl mx-auto">Sustainable growth and
                                engagement where we operate.</p>
                        </div>
                    </div>
                </div>

                <!-- pagination & navigation (unique selectors) -->
                <div class="swiper-pagination hero-swiper-pagination"></div>
                <div class="swiper-button-next hero-swiper-next"></div>
                <div class="swiper-button-prev hero-swiper-prev"></div>
            </div>

            <!-- small gradient at bottom to blend into page -->
            <div
                class="absolute bottom-0 left-0 right-0 h-20 bg-gradient-to-t from-white/80 to-transparent pointer-events-none">
            </div>

            <script>
                if (window.headerSwiper) {
                    window.headerSwiper.destroy(true, true);
                }

                window.headerSwiper = new Swiper('.headerSwiper', {
                    direction: 'horizontal',
                    loop: true,
                    effect: 'fade',
                    autoplay: {
                        delay: 3500,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    speed: 800,
                    pagination: {
                        el: '.hero-swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.hero-swiper-next',
                        prevEl: '.hero-swiper-prev',
                    },
                    keyboard: {
                        enabled: true
                    },
                    a11y: true,
                });
            </script>
        </header>

        <style>
            @keyframes myAnimation {
                from {
                    background-color: #FF7D00;
                }

                to {
                    background-color: red;
                }
            }

            /* base .helo styling (keeps height from Tailwind h-2) */
        </style>



        <section class="w-full bg-white py-10 px-6">







            <h2 class="text-3xl md:text-4xl try text-center font-bold m-1">ABOUT US</h2>
            <div class="helo bg-[#FF7D00] mb-4"></div>

            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

                <!-- TEXT -->
                <div>




                    <h3 class="text-gray-700  text-xl font-semibold mx-auto leading-relaxed mb-4 px-12 ">
                        <span class=" font-bold ">
                            ASA Global Energy

                        </span> Solutions Limited is a dynamic and innovative Limited Liability company (LLC) registered
                        in Ghana as a downstream petroleum and oil and gas company to supply petroleum products to the
                        Ghanaian and the African consuming market in order to ease the current shortfalls in the supply
                        of petroleum products across the continent. We operate as both an Oil Marketing Company (OMC)
                        and a Bulk Distribution Company (BDC), providing a comprehensive range of energy solutions to
                        meet the growing demand across Africa.
                    </h3>


                </div>

                <!-- IMAGE -->
                {{-- <div>
            <img src="{{ asset('about person.jpeg') }}"
                 alt="Ghanstock Depot"
                 class="rounded-xl shadow-lg w-full object-cover">
        </div> --}}

                <div class="relative w-full max-w-md mx-auto">
                    <!-- Decorative shapes -->
                    <div
                        class="absolute -top-6 -left-6 w-20 h-20 bg-red-100/70 rounded-2xl transform rotate-12 blur-sm pointer-events-none">
                    </div>
                    <div
                        class="absolute -bottom-6 -right-6 w-24 h-24 bg-rose-100/60 rounded-3xl transform -rotate-6 blur-sm pointer-events-none">
                    </div>

                    <div class="swiper testimonialSwiper h-[390px] rounded-2xl overflow-hidden shadow-lg bg-white">
                        <div class="swiper-wrapper">
                            <!-- Slide 1 -->
                            <div class="swiper-slide ">
                                <div class="w-full h-full flex flex-col items-center justify-center gap-4 text-center">
                                    {{-- <img src="https://picsum.photos/400/280?random=1" class="w-full h-64 object-cover rounded-lg" /> --}}
                                    <h3 class="text-9xl font-bold whitespace-nowrap">50<span
                                            class="text-red-500">+</span></h3>
                                    <p class="text-4xl text-gray-600 capitalize font-semibold ">employees</p>
                                    <div>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 2 -->
                            <div class="swiper-slide p-6">
                                <div class="w-full h-full flex flex-col items-center justify-center  gap-4 scale-105 ">

                                    <p class="text-4xl text-gray-600 capitalize font-semibold ">over</p>

                                    <h3 class="text-9xl font-bold whitespace-nowrap flex items-baseline">
                                        40<span class="text-red-500">+</span>
                                        <span class="text-2xl ml-2">years</span>
                                    </h3>
                                    <p class="text-4xl text-gray-600 capitalize font-semibold ">team work experience
                                    </p>
                                    <div>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 3 -->
                            {{-- <div class="swiper-slide p-6">
        <div class="w-full h-full flex flex-col items-start gap-4">
          <img src="https://picsum.photos/400/280?random=3" class="w-full h-64 object-cover rounded-lg" />
          <div>
            <h3 class="text-lg font-semibold">Slide Three</h3>
            <p class="text-sm text-gray-600">A third slide to complete the loop.</p>
          </div>
        </div>
      </div>
    </div> --}}

                            <!-- Pagination -->
                            <div class="swiper-pagination"></div>

                            <!-- Navigation -->
                            {{-- <div class="swiper-button-next hidden "></div>
    <div class="swiper-button-pre hidden "></div> --}}
                        </div>
                    </div>

                    <!-- Include Swiper JS (keep in your layout/footer) -->
                    <script>
                        if (window.verticalSwiper) {
                            window.verticalSwiper.destroy(true, true);
                        }

                        window.verticalSwiper = new Swiper('.testimonialSwiper', {
                            direction: 'vertical',
                            loop: true,

                            autoplay: {
                                delay: 2500,
                                disableOnInteraction: false,
                                pauseOnMouseEnter: true,
                            },
                            speed: 700,
                            pagination: {
                                el: '.swiper-pagination',
                                clickable: true,
                            },
                            navigation: {
                                nextEl: '.swiper-button-next',
                                prevEl: '.swiper-button-pre',
                            },
                            mousewheel: true,
                            keyboard: {
                                enabled: true
                            },
                            a11y: true,
                        });
                    </script>


                </div>
        </section>

        <style>

        </style>
        <section class="bg-no-repeat bg-cover bg-fixed bg-center bg-white/80 bg-blend-color-dodge"
            style="background-image: url('{{ asset('what we do back lit.jpg') }}');">
            <div class="max-w-7xl mx-auto px-6 py-16">

                <!-- HEADER -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl try  md:text-4xl font-bold ">What We Do</h2>
                    <div class="helo bg-red-400"></div>

                    <p class="text-black text-lg md:text-xl mt-4 md:mx-28">
                        Asa Global Energy solutions Limited helps Ghana meet its energy needs by investing in every part
                        of the supply chain.
                        From procurement to distribution, we ensure our customers receive the best products at the
                        best prices.
                    </p>
                </div>

                <!-- GRID -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-8  ">

                    <!-- Card 1 -->
                    <a href=" {{ route('midstream') }} "
                        class="group relative rounded-3xl overflow-hidden shadow-lg h-[380px]">
                        <img src="{{ asset('midstream and trading.webp') }}"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                        <div class="absolute inset-0 bg-black/30"></div>

                        <div class="absolute inset-0 flex flex-col justify-end p-6 text-white">
                            <h4 class="uppercase text-sm tracking-widest">Midstream</h4>
                            <h3 class="text-xl font-semibold mt-2">We procure, store & distribute fuel</h3>
                        </div>

                        <div
                            class="absolute bottom-5 right-5 w-10 h-10 rounded-full border border-white flex items-center justify-center">
                            <span class="text-white text-xl">→</span>
                        </div>
                    </a>

                    <!-- Card 2 -->
                    <a href=" {{ route('upstream') }} "
                        class="group relative rounded-3xl overflow-hidden shadow-lg h-[380px]">
                        <img src="{{ asset('upstream.webp') }}"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                        <div class="absolute inset-0 bg-black/30"></div>

                        <div class="absolute inset-0 flex flex-col justify-end p-6 text-white">
                            <h4 class="uppercase text-sm tracking-widest">Upstream</h4>
                            <h3 class="text-xl font-semibold mt-2">Fuel exploration</h3>
                        </div>

                        <div
                            class="absolute bottom-5 right-5 w-10 h-10 rounded-full border border-white flex items-center justify-center">
                            <span class="text-white text-xl">→</span>
                        </div>
                    </a>




                </div>
            </div>
        </section>


        <section class="values  bg-gray-100 ">

            <h2 class="text-center text-3xl  try uppercase pt-12 font-bold ">
                Core values and principles
            </h2>
            <div class="helo bg-red-400"></div>


            <div x-data="{
                active: 'sustainability',
            
                items: {
                    sustainability: `We are committed to minimizing our environmental footprint and providing
                        sustainable energy solutions for the long term.`,
            
                    innovation: `We embrace technology and innovation to continuously improve our operations,
                        product quality, and service delivery.`,
            
                    operationalExcellence: `We maintain a focus on safety, reliability, and cost-efficiency in all
                        our endeavours.`,
            
                    respect: `We treat our employees, clients, partners, and communities with dignity and respect, fostering a positive
                        work environment built on mutual trust.`,
            
                    communityEngagement: `We actively engage with communities, industry stakeholders, and
                        governments to foster growth and development in the regions where we operate.`
                },
            
                headimg: {
                    sustainability: '{{ asset('icons/sustainable.svg') }}',
                    innovation: '{{ asset('icons/innovation.svg') }}',
                    operationalExcellence: '{{ asset('icons/operational-excellence.svg') }}',
                    respect: '{{ asset('icons/respect.svg') }}',
                    communityEngagement: '{{ asset('icons/community-engagement.svg') }}'
                }
            }" class="py-8">

                <!-- Heading Image -->
                <div class="flex justify-center mb-6 ">
                    <img :src="headimg[active]" alt=""
                        class="w-24 h-24 object-contain transition-all duration-300  ">
                </div>

                <!-- Heading + Text -->
                <div class="text-center max-w-4xl mx-auto px-6">
                    <h2 class="text-3xl font-bold tracking-wide"
                        x-text="{
                    sustainability: 'Sustainability',
                    innovation: 'Innovation',
                    operationalExcellence: 'Operational Excellence',
                    respect: 'Respect',
                    communityEngagement: 'Community Engagement'
                }[active]">
                    </h2>

                    <div class="w-16 h-1 bg-red-500 mx-auto mt-2"></div>

                    <p class="mt-8 text-lg leading-relaxed" x-text="items[active]"></p>
                </div>

                <!-- OPTIONS -->
                <div class="mt-16 flex  flex-wrap gap-6 max-w-9xl justify-center mx-auto px-6">

                    <template
                        x-for="(label, key) in {
                sustainability: 'Sustainability',
                innovation: 'Innovation',
                operationalExcellence: 'Operational Excellence',
                respect: 'Respect',
                communityEngagement: 'Community Engagement'
            }"
                        :key="key">

                        <div @mouseover="active = key"
                            class="cursor-pointer rounded-2xl shadow-md bg-white p-6 text-center
                           transition-all duration-300 group hover:bg-red-600 hover:shadow-lg">
                            <span
                                class="font-semibold tracking-wider text-red-600 group-hover:text-white
                               transition-colors duration-300"
                                x-text="label">
                            </span>

                            <!-- Bottom Triangle -->
                            <div
                                class="opacity-0 group-hover:opacity-100 transition-opacity duration-300
                        w-0 h-0 mx-auto mt-2
                        border-l-[10px] border-r-[10px] border-b-[10px]
                        border-l-transparent border-r-transparent border-b-red-600">
                            </div>
                        </div>

                    </template>

                </div>

            </div>

        </section>



        <livewire:project.fuel></livewire:project.fuel>


        <section class="mt-10 stakeholders ">
            <div class="">
                <p class=" m text-2xl font-black uppercase ps-10 max-w-2xl "> stakeholders </p>
            </div>

            <div class="max-w-7xl mx-auto px-6 py-12 flex justify-center  h-50 cursor-pointer  " >
                <div class="swiper stakeholdersSwiper  w-full md:w-2/3 ">

                    <div class="swiper-wrapper">
                        <div class="swiper-slide flex items-center justify-center bgh-16 md:h-20 rounded-lg">
                            <img class="max-h-full max-w-full object-contain"
                                src="{{ asset('stakeholder/stakeholder1.jpg') }}" alt="">
                        </div>

                        <div class="swiper-slide flex items-center justify-center h-16 md:h-20 rounded-lg">
                            <img class="max-h-full max-w-full object-contain"
                                src="{{ asset('stakeholder/stakeholder.png') }}" alt="">
                        </div>

                        <div class="swiper-slide flex items-center justify-center h-16 md:h-20 rounded-lg">
                            <img class="max-h-full max-w-full object-contain"
                                src="{{ asset('stakeholder/stakeholder2.png') }}" alt="">
                        </div>

                        <div class="swiper-slide flex items-center justify-center h-16 md:h-20 rounded-lg">
                            <img class="max-h-full max-w-full object-contain"
                                src="{{ asset('stakeholder/stakeholder3.png') }}" alt="">
                        </div>

                        <div class="swiper-slide flex items-center justify-center h-16 md:h-20 rounded-lg">
                            <img class="max-h-full max-w-full object-contain"
                                src="{{ asset('stakeholder/stakeholder4.jpeg') }}" alt="">
                        </div>

                        <div class="swiper-slide flex items-center justify-center h-16 md:h-20 rounded-lg">
                            <img class="max-h-full max-w-full object-contain"
                                src="{{ asset('stakeholder/stakeholder5.png') }}" alt="">
                        </div>
                    </div>

                    <div class="swiper-pagination"></div>
                    {{-- <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div> --}}
                </div>

                <script>
                    if (window.stakeholdersSwiper) {
                        window.stakeholdersSwiper.destroy(true, true);
                    }

                    window.stakeholdersSwiper = new Swiper('.stakeholdersSwiper', {
                        direction: 'horizontal',
                        loop: true,
                        slidesPerView: 1,
                        spaceBetween: 20,
                        autoplay: {
                            delay: 3000,
                            disableOnInteraction: false,
                        },
                        pagination: {
                            el: '.swiper-pagination',
                            clickable: true,
                        },
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        breakpoints: {
                            640: {
                                slidesPerView: 2
                            },
                            1024: {
                                slidesPerView: 3
                            },
                        },
                    });
                </script>
                <script>
                    // Replace previous instance with a continuous (marquee-like) auto-scrolling swiper
                    if (window.stakeholdersSwiper) {
                        window.stakeholdersSwiper.destroy(true, true);
                    }

                    window.stakeholdersSwiper = new Swiper('.stakeholdersSwiper', {
                        direction: 'horizontal',
                        loop: true,
                        spaceBetween: 20,
                        autoplay: {
                            delay: 0, // no delay so it scrolls continuously
                            disableOnInteraction: false,
                            pauseOnMouseEnter: true
                        },
                        speed: 4000, // longer duration = slower continuous motion
                        freeMode: {
                            enabled: true,
                            momentum: false
                        },
                        slidesPerView: 3,
                        breakpoints: {
                            0: {
                                slidesPerView: 3
                            },
                            640: {
                                slidesPerView: 4
                            },
                            1024: {
                                slidesPerView: 5
                            }
                        },
                        loopedSlides: 7,
                        allowTouchMove: true
                    });
                </script>
            </div>
        </section>





    </main>


</x-app>
