<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Category;

class CheckCategorySlugs extends Command
{
    protected $signature = 'check:slugs';
    protected $description = 'Verify category slugs for admin form';

    public function handle()
    {
        $this->info('Category Slugs:');
        Category::orderBy('name')->each(function ($cat) {
            $this->line("  ID: {$cat->id} | Name: {$cat->name} | Slug: {$cat->slug}");
        });

        $this->info("\nExpected form categories:");
        $this->line("  bedsheets");
        $this->line("  unstitched-suits");
        $this->line("  curtains");
        $this->line("  ac-comforters");
        $this->line("  towels");

        return 0;
    }
}
