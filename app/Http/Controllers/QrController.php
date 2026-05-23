<?php

namespace App\Http\Controllers;

use App\Models\Tree;
use App\Support\QrHelper;
use Illuminate\Http\Request;

class QrController extends Controller
{
    public function validateQr(Request $request)
    {
        $data = $request->validate(['qrCode' => 'required|string']);
        $validation = QrHelper::validateQRCode($data['qrCode']);
        return response()->json([
            'success' => true,
            'data' => [
                'valid' => $validation['valid'],
                'message' => $validation['message'] ?? null,
                'qrData' => $validation['valid'] ? $validation['data'] : null,
            ],
        ]);
    }

    public function scan(Request $request)
    {
        $data = $request->validate(['qrCode' => 'required|string']);
        $validation = QrHelper::validateQRCode($data['qrCode']);
        if (!$validation['valid']) {
            return response()->json([
                'error' => 'Invalid QR Code',
                'message' => $validation['message'] ?? 'Invalid QR code data',
            ], 400);
        }
        $treeId = $validation['data']['id'];
        $tree = Tree::find($treeId);
        if (!$tree) {
            return response()->json([
                'error' => 'Tree Not Found',
                'message' => 'The tree referenced by this QR code no longer exists',
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => [
                'tree' => $tree,
                'qrData' => $validation['data'],
                'scannedAt' => now()->toISOString(),
            ],
        ]);
    }
}
