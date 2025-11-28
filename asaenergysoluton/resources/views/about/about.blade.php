<x-app title="about us">


    <header>

        <div class="w-full  h-[80vh]  bg-fixed flex items-end justify-center  "
            style="background-image: url('{{ asset('about.jpg') }}'); background-size: cover; background-position: center;">
            <div class="   pb-45   
             w-full   text-center  ">
                <div class="w-full text-center pb-12   absolute   ">
                    <div class=" font-bold capitalize text-7xl md:text-8xl lg:text-9xl 
                       text-transparent backdrop-blur-3xl bg-clip-text bg-cover bg-center mix-blend-multiply bg-fixed "
                        style="background-image: url('{{ asset('about.jpg') }}');">
                        <h1 class=" text-rose-400/50">

                            about us
                        </h1>
                        <p class="text-4xl md:text-5xl lg:text-6xl">
                            ASA Global Energy Solutions Limited
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </header>


    <main>
        <section class=" grid col justify-center  align-middle ">

            <h2 class="heading text-center text-3xl pt-10 font-bold">
                WHAT YOU NEED TO KNOW


            </h2>
            <div class="w-16 h-1 bg-red-500 mx-auto mt-2"></div>


            <p class=" text-md  ms-4 mt-10 w-[90vw] md:w-[70vw] ">
                ASA Global Energy Solutions Limited is a dynamic and innovative Limited Liability company (LLC)
                registered in Ghana as a downstream petroleum and oil and gas company to supply petroleum products to
                the Ghanaian and the African consuming market in order to ease the current shortfalls in the supply of
                petroleum products across the continent. We operate as both an Oil Marketing Company (OMC) and a Bulk
                Distribution Company (BDC), providing a comprehensive range of energy solutions to meet the growing
                demand across Africa.
            </p>


        </section>
        <section class="mt-8  w-[90vw] md:w-[70vw] mx-auto ">
            <h2 class="heading text-center text-3xl pt-10 font-bold">
            WHY ASA
            </h2>
            <div class="w-16 h-1 bg-red-500 mx-auto mt-2"></div>

            <div class="grid md:grid-cols-2 items-center relative gap-6">

                <!-- Text block: centered, and on large screens shifted right so ~20% overlays the image -->
                <div class="flex justify-start">
                    <div
                        class="relative bg-gray-100/50 p-8 max-w-2xl text-center transform lg:translate-x-[20%] lg:z-20">

                        <!-- TOP LEFT -->
                        <div class="absolute top-2 left-2 flex items-center gap-1">
                            <div class="w-8 h-1 bg-red-600"></div>
                            <div class="w-1 h-1 bg-red-600 rounded-full"></div>
                        </div>

                        <!-- BOTTOM RIGHT -->
                        <div class="absolute bottom-2 right-2 flex items-center gap-1">
                            <div class="w-1 h-1 bg-red-600 rounded-full"></div>
                            <div class="w-8 h-1 bg-red-600"></div>
                        </div>

                        <h3 class="text-start text-md p-6 md:p10 ">
                            Asa Energy Global is poised to make a significant impact in the global Petroleum, Oil,
                            and Gas Downstream sector. Asa Energy Global is seriously committed to sustainability,
                            innovation, and operational excellence. The company is also well-positioned to meet the
                            global energy demands while adhering to stringent environmental standards.
                        </h3>
                    </div>
                </div>


                <!-- Image: sits under the text on large screens (z-index lower) -->
                <div class="rounded-2xl overflow-hidden w-full">
                    <img src="{{ asset('about1.jpg') }}" alt="asa global energy"
                        class="object-cover w-[80vw]  md:w-[70vw]  h-[18pc] lg:h-[25pc] mx-auto  ">
                </div>
            </div>
        </section>





        <div class="mt-8  mx-auto ">
    
            <livewire:project.fuel ></livewire:project.fuel>
        </div>
    </main>


</x-app>