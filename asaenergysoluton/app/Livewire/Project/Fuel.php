<?php

namespace App\Livewire\Project;

use App\Models\product;
use App\Models\products;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Volt\Compilers\Mount;

class Fuel extends Component
{

    public $products;

   public  function  mount(){
    $this->products = DB::table('product')->get();

    // dd( $this->products);
   }

    public function render()
    {
        return view('livewire.project.fuel');
    }
}
