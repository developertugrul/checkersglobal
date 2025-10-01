<?php

namespace App\View\Components\Frontend\Reservation;

use Illuminate\View\Component;
use Illuminate\View\View;

class ReservationForm extends Component
{
    public function __construct(
        public $categories = [],
        public $products = []
    ) {}

    public function render(): View
    {
        return view('components.frontend.reservation.reservation-form');
    }
}
