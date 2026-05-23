<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tree;
use App\Support\QrHelper;

class GenerateQRCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'qr:generate-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate QR codes for all trees';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $trees = Tree::all();
        $this->info("Generating QR codes for {$trees->count()} trees...");
        
        foreach ($trees as $tree) {
            try {
                $qr = QrHelper::generateTreeQRCode($tree, $tree->toArray());
                $tree->qr_code = $qr['qrCode'];
                $tree->save();
                $this->line("Generated QR for: {$tree->nama_lokal}");
            } catch (\Throwable $e) {
                $this->error("Failed to generate QR for {$tree->nama_lokal}: " . $e->getMessage());
            }
        }
        
        $this->info('QR code generation completed!');
    }
}
