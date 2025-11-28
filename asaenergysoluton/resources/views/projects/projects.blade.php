<x-app title="projects" >

  


  <header  >
    <div class="w-full  h-[80vh]  bg-fixed flex items-end justify-center"
        style="background-image: url('{{ asset('product3.jpg') }}'); background-size: cover; background-position: center;">

        <div class="w-full text-center pb-12  bg-white ">
            <h1
                class="text-6xl md:text-7xl lg:text-9xl font-bold capitalize
                       text-transparent bg-clip-text bg-cover bg-center mix-blend-multiply"
                style="background-image: url('{{ asset('product3.jpg') }}');">
                upcoming <span class="text-red-500 mix-blend-normal">  project</span>
            </h1>
    </div>

    </div>
</header>



<main>
      <section class=" grid col justify-center mx-auto max-w-7xl  align-middle mt-6  text-center">


        <div class="">
            {{-- mission --}}
            <h2 class=" text-4xl my-5 try  font-bold capitalize ">
Upcoming Refinery Project            </h2>

            <div class="helo bg-red-500 mb-4"></div>

            <h3 class=" text-xl px-8 max-w-3xl text-center  mt-12 ">
                We are excited to announce our upcoming refinery project, strategically located in the western region. With an impressive capacity of 350,000 barrels per day (bpd), this state-of-the-art facility is set to revolutionize the local energy landscape. Our refinery will not only enhance the availability of refined petroleum products but also contribute significantly to the country’s economy by reducing dependency on imported fuels.
<br ><br>
The establishment of our refinery is projected to create approximately 200 direct jobs and countless indirect employment opportunities, empowering local communities and fostering economic growth. By investing in local talent and resources, we aim to build a sustainable future that benefits everyone
            </h3>
         



    </section>


    
                <!-- PARAGRAPH -->
             
                <!-- Announcement section – Tailwind CSS -->
<section class="bg-white px-10 mt-7 ">
  <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
    <div class="mx-auto max-w-3xl text-center">
      <h2 class="text-3xl font-bold tracking-tight try pb-6 text-gray-900 sm:text-4xl capitalize">
         Energy expansion project
      </h2>
                  <div class="helo bg-red-500 mb-4"></div>

      <p class="mt-4 - text-xl leading-8 text-black ">
        We are investing in communities across Ghana with 250 new fuel stations nationwide.
        This isn not just about energy. It’s about livelihoods, local opportunity, and a stronger future.
      </p>
    </div>

    <!-- Stats -->
    <div class="mx-auto mt-12 max-w-5xl">
      <dl class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        <div class="flex flex-col hover:scale-120 duration-100 hover:bg-red-300/10  ease-in-out    items-center rounded-2xl bg-gray-50 px-6 py-8 shadow-sm">
          <dt class="text-sm font-medium text-gray-500">Fuel stations</dt>
          <dd class="mt-2 text-4xl font-semibold tracking-tight text-gray-900">250</dd>
          <p class="mt-3 text-center text-sm text-gray-600">
            Nationwide build-out to expand safe, reliable access to energy.
          </p>
        </div>

        <div class="flex flex-col  hover:scale-120 duration-100 hover:bg-red-300/10  ease-in-out   items-center rounded-2xl bg-gray-50 px-6 py-8 shadow-sm">
          <dt class="text-sm font-medium text-gray-500">Direct jobs</dt>
          <dd class="mt-2 text-4xl font-semibold tracking-tight text-gray-900">700</dd>
          <p class="mt-3 text-center text-sm text-gray-600">
            Stable employment with training and growth paths.
          </p>
        </div>

        <div class="flex flex-col  hover:scale-120 duration-100 hover:bg-red-300/10  ease-in-out   items-center rounded-2xl bg-gray-50 px-6 py-8 shadow-sm">
          <dt class="text-sm font-medium text-gray-500">Indirect jobs</dt>
          <dd class="mt-2 text-4xl font-semibold tracking-tight text-gray-900">300</dd>
          <p class="mt-3 text-center text-sm text-gray-600">
            Opportunity for local suppliers and service providers.
          </p>
        </div>
      </dl>
    </div>

    <!-- Impact blurb + CTA -->
    <div class="mx-auto mt-14 max-w-3xl text-center">
      <p class="text-lg leading-7  italic text-gray-700">
        From Accra to every region, we’re partnering with communities, prioritizing safety,
        and creating real value  where people live and work.
      </p>
  
    </div>
  </div>
</section>
    



</main>


</x-app>