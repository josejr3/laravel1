<?php

use Livewire\Component;

new class extends Component
{
    public $count=0;

    public function increment(){
        $this->count++;
    }
        public function decrement(){
        $this->count--;
    }

};

?>

<div>
    <span>{{$count}}</span>
    <button wire:click="increment">+</button>
    <button wire:click="decrement">-</button>
</div>