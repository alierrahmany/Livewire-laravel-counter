<?php

use Livewire\Component;

new class extends Component
{
    public $count = 0;

    public function increment()
    {
        $this->count++;
    }

    public function decrement()
    {
        $this->count--;
    }
};
?>

<div class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg text-center">

        <h1 class="text-3xl font-bold text-blue-600 mb-6">
            Counter
        </h1>

        <p class="text-5xl font-bold mb-6">
            {{ $count }}
        </p>

        <div class="flex gap-4 justify-center">

            <!-- Decrement -->
            <button
                wire:click="decrement"
                class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-lg transition"
            >
                - Decrement
            </button>

            <!-- Increment -->
            <button
                wire:click="increment"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition"
            >
                + Increment
            </button>

        </div>

    </div>

</div>