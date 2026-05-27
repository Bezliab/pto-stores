<?php

namespace App\Providers;

use App\Events\OrderPlaced;
use App\Events\PaymentVerified;
use App\Listeners\LogPaymentVerified;
use App\Listeners\SendOrderConfirmation;
use App\Listeners\UpdateInventory;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        OrderPlaced::class => [
            SendOrderConfirmation::class,
            UpdateInventory::class,
        ],
        PaymentVerified::class => [
            LogPaymentVerified::class,
        ],
    ];
}
