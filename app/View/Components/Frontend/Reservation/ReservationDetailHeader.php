<?php

namespace App\View\Components\Frontend\Reservation;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ReservationDetailHeader extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $head,
        public string $desc
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.frontend.reservation.reservation-detail-header');
    }
}
