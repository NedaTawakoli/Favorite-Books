<?php

use Livewire\Component;

new class extends Component
{
    //

};
?>

<div class="w-full flex justify-between h-screen p-5 gap-4">
    <h1 class="text-gray-500 text-3xl font-bold">Hi there,{{ $name }} {{ $greething }}</h1>
    <input type="text" class="border h-11 border-gray-500 rounded-md focas:outline-0">

    {{-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Maria Skłodowska-Curie --}}
</div>
