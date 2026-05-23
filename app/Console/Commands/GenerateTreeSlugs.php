<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tree;

class GenerateTreeSlugs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trees:generate-slugs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate slugs for existing trees';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $trees = Tree::whereNull('slug')->get();
        
        if ($trees->isEmpty()) {
            $this->info('All trees already have slugs.');
            return;
        }

        $this->info("Generating slugs for {$trees->count()} trees...");

        foreach ($trees as $tree) {
            $tree->slug = Tree::generateUniqueSlug($tree->nama_lokal);
            $tree->save();
            $this->line("Generated slug for '{$tree->nama_lokal}': {$tree->slug}");
        }

        $this->info('Slug generation completed!');
    }
}
