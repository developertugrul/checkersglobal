<?php

namespace App\View\Components\Frontend\Reservation;

use Illuminate\View\Component;
use Illuminate\View\View;

class Step15Products extends Component
{
    public function __construct(
        public $categories = [],
        public $products = []
    ) {}

    public function render(): View
    {
        return view('components.frontend.reservation.step-1-5-products');
    }
}
