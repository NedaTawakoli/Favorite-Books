<?php

use Livewire\Component;

new class extends Component
{
    //
    public $name = "Monia";
    public $Date = 0;
    public $greething = "";
    public function mount(){
        date_default_timezone_set("asia/kabul");
        $this->date = date("H");
        if($this->Date>=18){
            $this->greething = "Good Evening";
        }
        elseif ($this->Date>=12) {
            $this->greething = "Good Afternoon";
        }
        else{
            $this->greething = "Good Morning";
        }
    }
};
?>

<div class="w-full flex justify-between h-screen p-5 gap-4">
    <h1 class="text-gray-500 text-3xl font-bold">Hi there,{{ $name }} {{ $greething }}</h1>
    <input type="text" class="border h-11 border-gray-500 rounded-md focas:outline-0">

    {{-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Maria Skłodowska-Curie --}}
</div>
