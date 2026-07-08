<?php

namespace App\Livewire;

use App\Actions\ValidateCartStock;
use App\Contract\CartServiceInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Cart extends Component
{

    public string $total;

    public string $sub_total;

    public function mount(CartServiceInterface $cart)
    {
        $all = $cart->all();

        $this->sub_total = $all->total_formatted;
        $this->total = $all->total_formatted;
    }

    public function getItemsProperty(CartServiceInterface $cart) : Collection
    {
        return $cart->all()->items->toCollection();
    }

    public function checkout()
    {
        return redirect()->route('checkout');
    }

    public function render()
    {
        return view('livewire.cart', [
            'items' => $this->items,
        ]);
    }
}
