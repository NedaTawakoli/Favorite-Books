<?php

use Livewire\Component;
use App/Model/Book;
new class extends Component
{
    //
    public function insertBook(){
    $book = new Book();
    $book->create([
        "title",
        "author",
        "rating",
    ]);
    }
};
?>

<div>
    <form action="">
        <input name="title" type="text">
        <input name="author" type="text">
        <input name="rating" type="number">
        <input name="submit" wire:click="insertBook">
    </form>
    {{-- I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison --}}
</div>
