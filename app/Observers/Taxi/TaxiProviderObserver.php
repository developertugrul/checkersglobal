<?php

namespace App\Observers\Taxi;

use App\Models\Taxi\TaxiProvider;
use App\Models\Taxi\TaxiProviderWallet;
use Illuminate\Support\Facades\Mail;

class TaxiProviderObserver
{
    public function created(TaxiProvider $provider): void
    {
        try {
            TaxiProviderWallet::firstOrCreate([
                'taxi_provider_id' => $provider->id
            ], [
                'balance' => 0,
                'currency' => 'EUR'
            ]);
            Mail::raw('Yeni Taxi Provider kaydı: '.$provider->name.' (ID: '.$provider->id.')', function ($m) {
                $m->to('info@checkersglobal.com')->subject('Yeni Taxi Provider');
            });
        } catch (\Throwable) {}
    }

    public function updated(TaxiProvider $provider): void
    {
        if ($provider->isDirty('is_approved') && $provider->is_approved) {
            try {
                $email = $provider->owner?->email;
                if ($email) {
                    Mail::raw('Taxi Provider başvurunuz onaylandı: '.$provider->name, function ($m) use ($email) {
                        $m->to($email)->subject('Taxi Provider Onayı');
                    });
                }
            } catch (\Throwable) {}
        }
    }
}


