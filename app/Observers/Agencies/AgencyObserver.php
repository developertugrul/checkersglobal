<?php

namespace App\Observers\Agencies;

use App\Models\Agencies\Agencies;
use Illuminate\Support\Facades\Mail;
use App\Models\Agencies\AgencyWallet;

class AgencyObserver
{
    public function created(Agencies $agency): void
    {
        try {
            Mail::raw('Yeni acenta kaydı: '.$agency->name.' (ID: '.$agency->id.')', function ($m) {
                $m->to('info@checkersglobal.com')->subject('Yeni Acenta Kaydı');
            });
            // Create agency wallet automatically
            AgencyWallet::firstOrCreate([
                'agency_id' => $agency->id
            ], [
                'balance' => 0,
                'currency' => 'EUR'
            ]);
        } catch (\Throwable) {}
    }

    public function updated(Agencies $agency): void
    {
        if ($agency->isDirty('is_approved') && $agency->is_approved) {
            // send approval email to owner
            try {
                $email = $agency->owner?->email;
                if ($email) {
                    Mail::raw('Acenta başvurunuz onaylandı: '.$agency->name, function ($m) use ($email) {
                        $m->to($email)->subject('Acenta Onayı');
                    });
                }
            } catch (\Throwable) {}
        }
    }
}


