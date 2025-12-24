<?php

namespace App\Livewire\Quotes;

use App\Models\Quote;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Orçamento')]
class Show extends Component
{
    public Quote $quote;

    public function mount(Quote $quote): void
    {
        $this->quote = $quote->load(['client','items']);
    }

    public function render()
    {
        return view('livewire.quotes.show');
    }
}