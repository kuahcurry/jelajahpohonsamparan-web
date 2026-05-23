<?php

namespace App\Support;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QrHelper
{
    public static function generateTreeQRCode(mixed $tree, array $treeData): array
    {
        $frontendUrl = env('FRONTEND_URL', config('app.url'));
        $treeId = is_object($tree) ? $tree->id : $tree;
        $treeSlug = is_object($tree) ? $tree->slug : null;
        
        // Generate clean URL for QR code (only the link)
        $url = $treeSlug 
            ? rtrim($frontendUrl, '/')."/tree/{$treeSlug}"
            : rtrim($frontendUrl, '/')."/tree/{$treeId}";
        
        // QR code contains only the URL - clean and simple
        $qrString = $url;
        
        // Generate QR code as SVG (doesn't require ImageMagick)
        $svg = QrCode::format('svg')->size(512)->margin(1)->errorCorrection('M')->generate($qrString);
        
        // Convert SVG to base64 data URL for display
        $svgDataURL = 'data:image/svg+xml;base64,' . base64_encode($svg);
        
        $filename = 'tree_'. $treeId . '_' . now()->timestamp . '.svg';
        $dir = base_path('public/uploads');
        if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
        $full = $dir . DIRECTORY_SEPARATOR . $filename;
        file_put_contents($full, $svg);

        return [
            'qrCode' => $qrString,
            'qrImagePath' => '/uploads/'.$filename,
            'qrDataURL' => $svgDataURL,
        ];
    }

    public static function validateQRCode(string $qrString): array
    {
        try {
            // QR codes now contain simple URLs, validate URL format
            if (filter_var($qrString, FILTER_VALIDATE_URL) === false) {
                return ['valid' => false, 'message' => 'Invalid URL format'];
            }
            
            // Check if it's a tree URL
            if (!preg_match('/\/tree\/[a-zA-Z0-9\-_]+$/', $qrString)) {
                return ['valid' => false, 'message' => 'Not a valid tree URL'];
            }
            
            return ['valid' => true, 'url' => $qrString];
        } catch (\Throwable $e) {
            return ['valid' => false, 'message' => 'Invalid QR code data'];
        }
    }
}
