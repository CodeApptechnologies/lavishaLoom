<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OrderItem;

class BackfillOrderItemImages extends Command
{
    protected $signature = 'backfill:order-images';
    protected $description = 'Backfill order_items.product_image from products (image1 / featured_image / image)';

    public function handle()
    {
        $this->info('Starting backfill of order_items.product_image...');

        $count = 0;

        OrderItem::whereNull('product_image')
            ->orWhere('product_image', '')
            ->chunkById(200, function ($items) use (&$count) {
                foreach ($items as $item) {
                    $p = $item->product;
                    if (! $p) {
                        continue;
                    }

                    $img = $p->image1 ?? $p->featured_image ?? $p->image;

                    if ($img) {
                        $item->product_image = $img;
                        $item->save();
                        $count++;
                    }
                }
            });

        $this->info("Backfill complete. Updated {$count} records.");

        return 0;
    }
}
