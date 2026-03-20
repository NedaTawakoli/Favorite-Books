<?php

use Livewire\Component;

new class extends Component
{
    //
    public $name = "Monia";
    public $date = 0;
    public $greething = "";
    public function getValue($value){
     $this->name = $value;
    }
        public function mount(){
        date_default_timezone_set("asia/kabul");
        $this->date = date("S");
        if($this->date >= 18){
            $this->greething = "Good Evening";
        }
        elseif ($this->date >= 12) {
            $this->greething = "Good Afternoon";
        }
        else{
            $this->greething = "Good Morning";
        }
    }
};
?>

<div>
    <div class="w-full max-w-6xl mx-auto flex bg-gray-100 rounded-b-xl backdrop-blur-3xl justify-between p-5">
   <h1 class="text-blue-400 text-2xl font-bold">Hello there,{{ $name }} {{ $greething }} </h1>
   <input wire:input="getValue($event.target.value)" type="text" placeholder="Enter your name" class="ring-2 ring-white px-2 py-1.5 w-1/2  rounded-md  focus:outline-0">
</div>
    {{-- Because you are alive, everything is possible. - Thich Nhat Hanh --}}
</div>
