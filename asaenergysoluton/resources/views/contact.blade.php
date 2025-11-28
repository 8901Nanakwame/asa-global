<x-app title="contact us">
 
    
    <section class="relative w-full bg-cover bg-center bg-fixed pt-20"
         style="background-image: url('{{ asset('fuel.jpeg') }}');">
    <div class="backdrop-brightness-50 pt-20">

        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 px-6 text-white">

            <!-- LEFT SIDE: CONTACT DETAILS -->
            <div>
                <h1 class="text-5xl font-bold mb-6">Contact Us</h1>
                <div class="h-1 w-24 bg-white mb-8 "></div>

                <p class="text-lg leading-relaxed mb-6">
                    VRA DPS Rd, 27282, Tema Community 25,<br>
                    Greater Accra, Ghana
                </p>

                <div class="space-y-4 text-lg">
                    <p class="flex items-center gap-3"><span>📞</span> +233 553 804 619</p>
                    <p class="flex items-center gap-3"><span>📞</span> +233 553 804 631</p>
                    <p class="flex items-center gap-3"><span>📦</span> P. O. Box Co 784, Tema - Ghana</p>
                </div>

                <!-- SOCIAL ICONS -->
                <div class="flex gap-4 mt-8">
                    <a class="w-12 h-12 flex items-center justify-center bg-white/20 backdrop-blur-lg rounded-full hover:bg-white/30 transition" href="#">
                        <i class="fab fa-linkedin text-2xl"></i>
                    </a>
                    <a class="w-12 h-12 flex items-center justify-center bg-white/20 backdrop-blur-lg rounded-full hover:bg-white/30 transition" href="#">
                        <i class="fab fa-instagram text-2xl"></i>
                    </a>
                    <a class="w-12 h-12 flex items-center justify-center bg-white/20 backdrop-blur-lg rounded-full hover:bg-white/30 transition" href="#">
                        <i class="fab fa-twitter text-2xl"></i>
                    </a>
                </div>
            </div>

            <!-- RIGHT SIDE: GLASS FORM -->
            <div class="bg-white/20 backdrop-blur-xl border border-white/30 p-8 rounded-xl shadow-2xl">

                <h2 class="text-3xl font-semibold mb-6 text-white">Email Us</h2>

                <form action="#" method="POST" class="space-y-6">

                    <!-- NAME -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" placeholder="First Name"
                            class="w-full px-4 py-3 bg-white/20 border border-white/40 rounded-lg text-white font-black placeholder-white/70 focus:ring-2 focus:ring-white">
                        
                        <input type="text" placeholder="Last Name"
                            class="w-full px-4 py-3 bg-white/20 border border-white/40 rounded-lg text-white font-black placeholder-white/70 focus:ring-2 focus:ring-white">
                    </div>

                    <!-- EMAIL -->
                    <input type="email" placeholder="Email"
                        class="w-full px-4 py-3 bg-white/20 border border-white/40 rounded-lg text-white font-black placeholder-white/70 focus:ring-2 focus:ring-white">

                    <!-- MESSAGE -->
                    <textarea placeholder="Message" rows="5"
                        class="w-full px-4 py-3 bg-white/20 border border-white/40 rounded-lg text-white font-black placeholder-white/70 focus:ring-2 focus:ring-white"></textarea>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full py-3 text-lg font-semibold border border-white/50 bg-white/10 backdrop-blur-md rounded-lg hover:bg-white/20 transition">
                        CONTACT
                    </button>
                </form>

            </div>
        </div>
    </div>
</section>

</x-app>