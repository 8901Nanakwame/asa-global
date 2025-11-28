<nav class="   w-full fixed  text-white px-0 lg:py-1 ps-3 lg:ps-5  box-border  z-50  bg-[#e60028] ">

    <section class="hidden  lg:block">

        <div class=" flex justify-between   items-center ">

            <a href="{{ route('home') }}" class="text-2xl font-bold flex justify-center align-middle">
                <img alt="asa  global energy.hogo " class="w-30" src="{{ asset('logo1.png') }}">
                <p class=" content-center uppercase  "> Asa Global Energy Solutions </p>

            </a>

            <ul class="flex space-x-10">
                {{-- main --}}
                <li class="cursor-pointer text-lg">
                    <a href="{{ route('home') }}" rel="home page">


                        HOME
                    </a>

                </li>

                <!-- Platform Menu -->
                <li class="relative group cursor-pointer   z-50">
                    <div class="flex items-center space-x-1">
                        <span>Who We Are</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                    <!-- Dropdown -->
                    <div class="absolute   left-0 top-full mt-4 w-[18rem] bg-[#e60028] text-white  p-6 rounded-xl shadow-xl
                               opacity-0 scale-95 invisible group-hover:opacity-100 group-hover:scale-100 group-hover:visible
                               transition-all duration-300">

                        <p class="text-xs tracking-wide text-white mb-3">who we are</p>

                        <div class="grid grid-cols-1 gap-6">

                            <div class="space-y-4  ">
                                <div
                                    class="flex items-start   rounded-xl     bg-red-500 space-x-3 hover:bg-[#8f1428] hover:shadow-amber-300  hover:ms-8 ease-in-out duration-100 ">
                                    <div class="p-2 rounded-lg"></div>
                                    <a href="{{route('about')}}">
                                        <div class="font-semibold hover:scale-3d text-white hover:font-bold ">ABOUT US</div>
                                        <div class="text-sm text-gray-50">what we are</div>
                                    </a>
                                </div>

                                <div
                                    class="flex items-start  rounded-xl   bg-red-500 space-x-3 hover:bg-[#8f1428] hover:shadow-amber-300  hover:ms-8 ease-in-out duration-100 ">
                                    <div class="p-2 rounded-lg"></div>
                                    <a href="{{route('mission_and_vision')}}">
                                        <div class="font-semibold">MISSION AND VISION</div>
                                        <div class="text-sm text-gray-50">why we are here</div>
                                    </a>
                                </div>

                                <div
                                    class="flex items-start  rounded-xl   bg-red-500 space-x-3 hover:bg-[#8f1428] hover:shadow-amber-300  hover:ms-8 ease-in-out duration-100 ">
                                    <div class="p-2 rounded-lg"></div>
                                    <a href="{{ route('history') }}">
                                        <div class="font-semibold">HISTORY</div>
                                        <div class="text-sm text-gray-50">what is ADA</div>
                                    </a>
                                </div>

                                <div
                                    class="flex items-start  rounded-xl   bg-red-500 space-x-3 hover:bg-[#8f1428] hover:shadow-amber-300  hover:ms-8 ease-in-out duration-100 ">
                                    <div class="p-2 rounded-lg"></div>
                                    <a href="{{ route('leaders') }}">
                                        <div class="font-semibold uppercase ">leadership</div>
                                        <div class="text-sm text-gray-50">those behind ASA</div>
                                    </a>
                                </div>
                            </div>

                            <!-- Right Column -->

                        </div>
                    </div>


                </li>

                <li class="relative group cursor-pointer  z-50">
                    <div class="flex items-center space-x-1 capitalize ">
                        <span>what we do</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                    <!-- Dropdown -->
                    <div class="absolute left-0 top-full mt-4 w-[18rem] bg-[#e60028] text-white  p-6 rounded-xl shadow-xl
                               opacity-0 scale-95 invisible group-hover:opacity-100 group-hover:scale-100 group-hover:visible
                               transition-all duration-300">

                        <div class="text-lg tracking-wide  mb-3">what we do</div>

                        <div class="grid grid-cols-1 gap-6">

                            <div class="space-y-4 uppercase ">
                                <div
                                    class="flex items-start py-2  rounded-xl   not-[]:  bg-red-500 space-x-3 hover:bg-[#8f1428] hover:shadow-amber-300  hover:ms-8 ease-in-out duration-100 ">
                                    <div class="p-2 rounded-lg"></div>
                                    <a href="{{route('midstream')}}">
                                        <div class="font-semibold hover:scale-3d text-white hover:font-bold ">Midstream and trading
                                        </div>
                                    </a>
                                </div>

                                <div
                                    class="flex items-start py-2  rounded-xl   not-[]:  bg-red-500 space-x-3 hover:bg-[#8f1428] hover:shadow-amber-300  hover:ms-8 ease-in-out duration-100 ">
                                    <div class="p-2 rounded-lg"></div>
                                    <a href="{{route('upstream')}}">
                                        <div class="font-semibold">upstream</div>
                                    </a>
                                </div>


                            </div>

                            <!-- Right Column -->

                        </div>
                    </div>


                </li>


                <li class="relative group cursor-pointer  z-50">
                    <div class="flex items-center space-x-1 capitalize ">
                        <span>what we offer</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                    <!-- Dropdown -->
                    <div class="  z-50 absolute left-0 top-full mt-4 w-[18rem] bg-[#e60028] text-white  p-6 rounded-xl shadow-xl
                               opacity-0 scale-95 invisible group-hover:opacity-100 group-hover:scale-100 group-hover:visible
                               transition-all duration-300">

                        <div class="text-lg tracking-wide  mb-3">product and services</div>

                        <div class="grid grid-cols-1 gap-6">

                            <div class="space-y-4 uppercase ">
                                <div
                                    class="flex items-start py-2  rounded-xl   not-[]:  bg-red-500 space-x-3 hover:bg-[#8f1428] hover:shadow-amber-300  hover:ms-8 ease-in-out duration-100 ">
                                    <div class="p-2 rounded-lg"></div>
                                    <a href="{{route('product')}}">
                                        <div class="font-semibold hover:scale-3d text-white hover:font-bold ">product </div>
                                    </a>
                                </div>

                                <div
                                    class="flex items-start py-2  rounded-xl   not-[]:  bg-red-500 space-x-3 hover:bg-[#8f1428] hover:shadow-amber-300  hover:ms-8 ease-in-out duration-100 ">
                                    <div class="p-2 rounded-lg"></div>
                                    <a href="{{route('services')}}">
                                        <div class="font-semibold">services</div>
                                    </a>
                                </div>


                            </div>

                            <!-- Right Column -->

                        </div>
                    </div>


                </li>


                <!-- Other links -->

                <li class="cursor-pointer">
                    <a href="{{route('projects')}}">
                        <div class="font-semibold">Projects</div>
                    </a>

                </li>
                <li class="cursor-pointer">
                    <a href="{{route('contacts')}}">
                        <div class="font-semibold">contacts</div>
                    </a>

                </li>
            </ul>
        </div>
    </section>



    <section x-data="{ isOpen: false }" class="relative bg-shadow box-content lg:hidden">
        <div class="container    py-2 ">
            <div class="lg:flex lg:items-center lg:justify-between">
                <div class="flex items-center justify-between">
                    <a href="{{  route('home') }}">
                        <img class="w-auto  h-20" src="{{ asset('logo1.png') }}" alt="asa global energy.logo ">
                    </a>

                    <!-- Mobile menu button -->
                    <div class="flex lg:hidden">
                        <button x-cloak @click="isOpen = !isOpen" type="button"
                            class="text-white  dark:text-gray-200 hover:scale-150  dark:hover:text-gray-400 focus:outline-none focus:text-black  dark:focus:text-gray-400"
                            aria-label="toggle menu">
                            <svg x-show="!isOpen" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16" />
                            </svg>

                            <svg x-show="isOpen" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu open: "block", Menu closed: "hidden" -->
                <div x-cloak :class="[isOpen ? 'translate-x-0 opacity-100 ' : 'opacity-0 -translate-x-full']"
                    class="absolute inset-x-0 z-20 w-full  py-4 transition-all duration-300 ease-in-out bg-white dark:bg-gray-800 lg:mt-0 lg:p-0 lg:top-0 lg:relative  lg:hidden-100 lg:translate-x-0 lg:flex lg:items-center capitalize ">

         
                           <div class="w-full navdrop   ">
                <div x-data="{ selected: null }">
                    <ul class="shadow-box">

                        <!-- Accordion Item 1 -->
                        <li class="relative border-b border-gray-200 hover:bg-gray-100">
                            <button type="button" class="w-full px-3 py-4 text-left"
                                @click="selected !== 1 ? selected = 1 : selected = null">
                                <div class="flex items-center justify-between hover:bg-gray-100 ">
                                    <span class=" try text-lg font-medium text-gray-500">
                                        who we are

                                    </span>
                                    <span class="ico-plus"></span>
                                </div>
                            </button>
                            <div class="relative overflow-hidden transition-all max-h-0 duration-400" style=""
                                x-ref="container1"
                                x-bind:style="selected == 1 ? 'max-height: ' + $refs.container1.scrollHeight + 'px' : ''">
                                <div class="p-2">
                                    <a href="{{ route('about') }}">
                                        <div
                                            class="flex items-start rounded-xl  py-2 mb-1  bg-gray-200 space-x-3  ms-6  hover:ms-10 ease-in-out duration-100 ">
                                            <div class="p-2 rounded-lg"></div>
                                            <div class="font-semibold hover:scale-3d text-black hover:font-bold ">About us
                                            </div>
                                        </div>
                                    </a>
                                    <a  class=""  href="{{ route('mission_and_vision') }}">
                                        <div
                                            class="flex items-start rounded-xl   py-2 mb-1   bg-gray-200 space-x-3  ms-6  hover:ms-10 ease-in-out duration-100 ">
                                            <div class="p-2 rounded-lg"></div>
                                            <div class="font-semibold hover:scale-3d text-black hover:font-bold ">Mission and
                                                vision
                                            </div>
                                        </div>
                                    </a>
                                    <a href="{{ route('history') }}">
                                        <div
                                            class="flex items-start rounded-xl  py-2 mb-1  bg-gray-200 space-x-3  ms-6  hover:ms-10 ease-in-out duration-100 ">
                                            <div class="p-2 rounded-lg"></div>
                                            <div class="font-semibold hover:scale-3d text-black hover:font-bold ">
                                                history
                                            </div>
                                        </div>
                                    </a>
                                    <a href="{{ route('leaders') }}">
                                        <div
                                            class="flex items-start rounded-xl  py-2 mb-1  bg-gray-200 space-x-3  ms-6  hover:ms-10 ease-in-out duration-100 ">
                                            <div class="p-2 rounded-lg"></div>
                                            <div class="font-semibold hover:scale-3d text-black hover:font-bold ">
                                                leadership
                                            </div>
                                        </div>
                                    </a>


                                </div>
                            </div>
                        </li>

                        <!-- Accordion Item 2 -->
                        <li class="relative border-b border-gray-200 hover:bg-gray-100">
                            <button type="button" class="w-full px-3 py-4 text-left"
                                @click="selected !== 2 ? selected = 2 : selected = null">
                                <div class="flex items-center justify-between hover:bg-gray-100 ">
                                    <span class="text-lg font-medium text-gray-500">
                                        what we do
                                    </span>
                                    <span class="ico-plus"></span>
                                </div>
                            </button>
                            <div class="relative overflow-hidden transition-all max-h-0 duration-400" style=""
                                x-ref="container2"
                                x-bind:style="selected == 2 ? 'max-height: ' + $refs.container2.scrollHeight + 'px' : ''">
                                <a href="{{ route('midstream') }}">
                                        <div
                                            class="flex items-start rounded-xl  py-2 mb-1  bg-gray-200 space-x-3  ms-6  hover:ms-10 ease-in-out duration-100 ">
                                            <div class="p-2 rounded-lg"></div>
                                            <div class="font-semibold hover:scale-3d text-black hover:font-bold ">
                                                midstream
                                            </div>
                                        </div>
                                    </a>

                                     <a href="{{ route('upstream') }}">
                                        <div
                                            class="flex items-start rounded-xl  py-2 mb-1  bg-gray-200 space-x-3  ms-6  hover:ms-10 ease-in-out duration-100 ">
                                            <div class="p-2 rounded-lg"></div>
                                            <div class="font-semibold hover:scale-3d text-black hover:font-bold capitalize ">
                                                upstream
                                            </div>
                                        </div>
                                    </a>
                            </div>
                        </li>

                        <!-- Accordion Item 3 -->
                        <li class="relative"> 
                            <button type="button" class="w-full px-3 py-4 text-left hover:bg-gray-100"
                                @click="selected !== 3 ? selected = 3 : selected = null">
                                <div class="flex items-center justify-between hover:bg-gray-100 ">
                                    <span class="text-lg font-medium text-gray-500">
                                        what we offer
                                    </span>
                                    <span class="ico-plus"></span>
                                </div>
                            </button>
                            <div class="relative overflow-hidden transition-all max-h-0 duration-400" style=""
                                x-ref="container3"
                                x-bind:style="selected == 3 ? 'max-height: ' + $refs.container3.scrollHeight + 'px' : ''">
                                <a href="{{ route('product') }}">
                                        <div
                                            class="flex items-start rounded-xl  py-2 mb-1  bg-gray-200 space-x-3  ms-6  hover:ms-10 ease-in-out duration-100 ">
                                            <div class="p-2 rounded-lg"></div>
                                            <div class="font-semibold hover:scale-3d text-black hover:font-bold ">product
                                            </div>
                                        </div>
                                    </a>
                                <a href="{{ route('services') }}">
                                        <div
                                            class="flex items-start rounded-xl  py-2 mb-1  bg-gray-200 space-x-3  ms-6  hover:ms-10 ease-in-out duration-100 ">
                                            <div class="p-2 rounded-lg"></div>
                                            <div class="font-semibold hover:scale-3d text-black hover:font-bold ">services
                                            </div>
                                        </div>
                                    </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>


                    <div class="flex flex-col -mx-6 ms-3 lg:flex-row lg:items-center lg:mx-8">

                        <a href="{{ route('projects') }}"
                            class="px-3 py-2 mx-3 mt-2 text-gray-700 transition-colors duration-300 text-lg  transform rounded-md lg:mt-0 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            project</a>
                          </div>


                    <div class="flex flex-col -mx-6 ms-3 lg:flex-row lg:items-center lg:mx-8">

                        <a href="{{ route('contacts') }}"
                            class="px-3 py-2 mx-3 mt-2 text-gray-700 transition-colors duration-300 text-lg  transform rounded-md lg:mt-0 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            contacts</a>
                        </div>


                
                </div>
            </div>
        </div>
    </section>
    
</nav>