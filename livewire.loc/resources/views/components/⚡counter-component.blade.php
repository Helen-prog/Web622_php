<?php

use Livewire\Component;

new class extends Component
{
    public $count = 0;

    public function decrement(){
        $this->count--;
    }

    public function increment(){
        $this->count++;
    }
};
?>

<div>
    <h1 style="color: #FFF">
        <button style="border: 1px solid #fff" wire:click="decrement">-</button>
        {{ $count }}
        <button style="border: 1px solid #fff" wire:click="increment">+</button>
    </h1>
</div>