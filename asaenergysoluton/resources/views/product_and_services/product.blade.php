<x-app title="product">



<?php

try {
    //code...
    $request = request()->all();
     $key = array_keys($request);
    
    
    echo($key[0] );
     $products=App\Models\product::where('id',$key[0])->first()  ;
    ?>



<section class=" py-12 w-[80vw] md:w-[70vw] mx-auto pt-30">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 items-center px-4">
        
        <!-- IMAGE -->
        @foreach ($products as $product )
        {{-- dd($products->name ); --}}
        <div class="w-full">
            <img src="{{ asset('product/'.$products->image) }}" 
                 alt="{{ $products->name }}" 
                 class="w-full h-auto rounded-lg shadow">
        </div>

        <!-- TEXT CONTENT -->
        <div class="space-y-4">
            
            <p class="text-orange-600 font-semibold tracking-wide">FUEL</p>

            
            
        <h2 class="text-4xl font-bold text-gray-800"> {{ $products->name }} </h2>
        
        <!-- Description -->
        <p class="text-gray-700 leading-relaxed">
                {{ $products->description }}
            </p>
            
            
        <p class="text-gray-700 leading-relaxed">
                {{ $products->text }}
            </p>
            
            

            

            <!-- Bullet Points -->
            <ul class="list-disc pl-5 text-gray-700 space-y-1">
                <li>{{  $products->application }}</li>
                
            
            </ul>

            @break
            @endforeach

            <!-- Bottom Link -->
   

        </div>
    </div>
</section>

<?php
} catch (\Throwable $th) {
    //throw $th;
    $products = App\Models\product::all();

    ?>




<section class=" py-12 w-[80vw] md:w-[70vw] mx-auto ">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach ($products as $product )
            
        <!-- Card 1 -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
          <img src="{{ asset('product/'.$product->image) }}" 
                 alt="{{ $product->name }}" 
                 class="w-full h-64 object-cover">
    
            <div class="p-6">
                <h3 class="text-2xl font-semibold mb-3"> {{ $product->name }}</h3>
                <p class="text-gray-600 leading-relaxed">
                  {{ $product->description }}
                </p>
    
                <a href=" {{  route('product',$product->id) }} " class=" text-amber-500 font-semibold text-sm mb-2 inline-flex items-center">
                            VIEW DETAILS →
                        </a>
            </div>
        </div>
    
            @endforeach
    
    </div>
    </div>
        

    
</section>

<?php

}

//  dd($product);

 


?>


</x-app>