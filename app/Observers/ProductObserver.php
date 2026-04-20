<?php

namespace App\Observers;

use App\Models\Product;
use App\Notifications\ProductNotification;
use Illuminate\Support\Facades\Notification;

class ProductObserver
{
    public function created(Product $product)
    {
        Notification::route('mail', 'admin@admin.com')
            ->notify(new ProductNotification($product, 'created'));
    }

    public function deleted(Product $product)
    {
        Notification::route('mail', 'admin@admin.com')
            ->notify(new ProductNotification($product, 'deleted'));
    }
}