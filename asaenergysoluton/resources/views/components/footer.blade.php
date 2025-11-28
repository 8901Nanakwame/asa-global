<footer class="bg-black mt-20">
    <style>
        footer  a{
            font-size: medium;
            margin-left: 8px;

        }
    </style>
    <div class="container px-6 py-12 mx-auto">


        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            <div>
                <p class="font-semibold text-gray-800 dark:text-white">who we are</p>
            <div class=" w-13 h-1 bg-[#FDCE24]   "></div>

                <div class="flex flex-col items-start mt-5 space-y-2 capitalize">
                    <a href="{{ route('about') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">about us</a>
                    <a href="{{ route('mission_and_vision') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">mission and vision</a>
                    <a href="{{ route('history') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">history</a>
                    <a href="{{ route('leaders') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">leaders</a>
                </div>
            </div>

            <div>
                <p class="font-semibold text-gray-800 dark:text-white">what we do</p>
            <div class=" w-13 h-1 bg-[#FDCE24]   "></div>

                <div class="flex flex-col items-start mt-5 space-y-2 capitalize">
                    <a href="{{ route('midstream') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">midstream and trading</a>
                    <a href="{{ route('upstream') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">upstream</a>
                </div>
            </div>

            <div>
                <p class="font-semibold text-gray-800 dark:text-white">product and services</p>
            <div class=" w-13 h-1 bg-[#FDCE24]   "></div>

                <div class="flex flex-col items-start mt-5 space-y-2">
                    <a href=" {{ route('product') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">product</a>
                    <a href=" {{ route('services') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">services</a>
                </div>
            </div>

            <div>
                <p class="font-semibold text-gray-800 dark:text-white">upcoming projects</p>
            <div class=" w-13 h-1 bg-[#FDCE24]   "></div>

                <div class="flex flex-col items-start mt-5 space-y-2">
                    <a href="{{ route('projects') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">upcoming project</a>
                </div>
            </div>
            <div>
                <p class="font-semibold text-gray-800 dark:text-white">contacts</p>
            <div class=" w-13 h-1 bg-[#FDCE24]   "></div>

                <div class="flex flex-col items-start mt-5 space-y-2">
                    <a href="{{ route('contacts') }}" class="text-gray-100 transition-colors duration-300  hover:text-[#fdce24] hover:underline">contacts</a>
                </div>
            </div>
        </div>
        
        
            </div>
</footer>