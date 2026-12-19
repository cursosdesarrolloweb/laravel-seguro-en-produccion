<?php

namespace App\Livewire;

use App\Models\Subscriber;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Subscribers extends Component
{
    #[Validate('required|email|unique:subscribers,email')]
    public string $email = '';

    public function subscribe(): void
    {
        $validated = $this->validate();

        Subscriber::create($validated);

        $this->reset('email');
    }

    public function render(): View
    {
        return view('livewire.subscribers', [
            'subscribers' => Subscriber::latest()->get(),
        ]);
    }
}
