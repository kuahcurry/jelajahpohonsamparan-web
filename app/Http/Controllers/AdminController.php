<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\ImportLog;
use App\Models\Tree;
use App\Support\QrHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lokal' => 'required|string',
            'nama_ilmiah' => 'nullable|string',
            'famili' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'asal' => 'nullable|string',
            'habitat' => 'nullable|string',
            'persebaran' => 'nullable|string',
            'manfaat' => 'nullable|string',
            'budidaya' => 'nullable|string',
            'kelebihan' => 'nullable|string',
            'kekurangan' => 'nullable|string',
        ]);

        $tree = Tree::create($data);
        $qr = QrHelper::generateTreeQRCode($tree, $data);
        $tree->qr_code = $qr['qrCode'];
        $tree->save();

        return response()->json([
            'success' => true,
            'message' => 'Tree added successfully',
            'data' => [
                'tree' => $tree,
                'qrImagePath' => $qr['qrImagePath'],
            ],
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $tree = Tree::find($id);
        if (!$tree) {
            return response()->json(['error' => 'Not Found','message' => 'Tree not found'], 404);
        }
        $data = $request->validate([
            'nama_lokal' => 'required|string',
            'nama_ilmiah' => 'nullable|string',
            'famili' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'asal' => 'nullable|string',
            'habitat' => 'nullable|string',
            'persebaran' => 'nullable|string',
            'manfaat' => 'nullable|string',
            'budidaya' => 'nullable|string',
            'kelebihan' => 'nullable|string',
            'kekurangan' => 'nullable|string',
        ]);
        $tree->update($data);
        return response()->json(['success' => true, 'message' => 'Tree updated successfully', 'data' => $tree]);
    }

    public function destroy(int $id)
    {
        $tree = Tree::find($id);
        if (!$tree) {
            return response()->json(['error' => 'Not Found','message' => 'Tree not found'], 404);
        }
        $tree->delete();
        return response()->json(['success' => true, 'message' => 'Tree deleted successfully']);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:json,xlsx,xls|max:10240']);
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());

        $raw = [];
        if ($ext === 'json') {
            $raw = json_decode(file_get_contents($file->getPathname()), true) ?? [];
        } else {
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $raw = $worksheet->toArray(null, true, true, true);
            $headers = array_map(fn($h) => strtolower(trim($h)), array_shift($raw));
            $raw = array_map(function($row) use ($headers) {
                $assoc = [];
                $i = 0;
                foreach ($headers as $key) {
                    $assoc[$key] = array_values($row)[$i++] ?? null;
                }
                return $assoc;
            }, $raw);
        }

        if (!is_array($raw) || count($raw) === 0) {
            return response()->json(['error' => 'Bad Request','message' => 'File must contain an array of tree data'], 400);
        }

        $imported = 0; $failed = 0; $errors = [];
        DB::beginTransaction();
        try {
            foreach ($raw as $idx => $row) {
                try {
                    if (!($row['nama_lokal'] ?? null)) { throw new \Exception('nama_lokal is required'); }
                    Tree::create([
                        'nama_lokal' => $row['nama_lokal'],
                        'nama_ilmiah' => $row['nama_ilmiah'] ?? null,
                        'famili' => $row['famili'] ?? null,
                        'deskripsi' => $row['deskripsi'] ?? null,
                        'asal' => $row['asal'] ?? null,
                        'habitat' => $row['habitat'] ?? null,
                        'persebaran' => $row['persebaran'] ?? null,
                        'manfaat' => $row['manfaat'] ?? null,
                        'budidaya' => $row['budidaya'] ?? null,
                        'kelebihan' => $row['kelebihan'] ?? null,
                        'kekurangan' => $row['kekurangan'] ?? null,
                    ]);
                    $imported++;
                } catch (\Throwable $e) {
                    $failed++; $errors[] = 'Row '.($idx+1).': '.$e->getMessage();
                }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => 'Internal Server Error','message' => 'Failed to import data: '.$e->getMessage()], 500);
        }

        ImportLog::create([
            'admin_id' => $request->attributes->get('auth')['id'] ?? null,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $ext === 'json' ? 'json' : 'xlsx',
            'records_imported' => $imported,
            'records_failed' => $failed,
            'import_status' => $failed === 0 ? 'success' : ($imported > 0 ? 'partial' : 'failed'),
            'error_message' => implode('; ', array_slice($errors, 0, 10)),
            'imported_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Import completed successfully',
            'data' => [
                'totalRecords' => $imported + $failed,
                'imported' => $imported,
                'failed' => $failed,
                'errors' => array_slice($errors, 0, 10),
                'note' => 'Trees imported without QR codes. Use "Generate QR Codes" feature to create QR codes for all trees.'
            ],
        ]);
    }

    public function generateQRCodes(Request $request)
    {
        $treeIds = $request->input('treeIds');
        
        // If specific tree IDs are provided, generate QR codes for those trees
        // Otherwise, generate for trees without QR codes
        if (is_array($treeIds) && count($treeIds) > 0) {
            $trees = Tree::whereIn('id', $treeIds)->get();
        } else {
            $trees = Tree::whereNull('qr_code')->orWhere('qr_code', '')->get();
        }

        if ($trees->isEmpty()) {
            return response()->json(['success' => true, 'message' => 'No trees found for QR generation', 'data' => ['processed' => 0, 'generated' => 0, 'failed' => 0]]);
        }

        $generated = 0; $failed = 0;
        foreach ($trees as $tree) {
            try {
                $qr = QrHelper::generateTreeQRCode($tree, $tree->toArray());
                $tree->qr_code = $qr['qrCode'];
                $tree->save();
                $generated++;
            } catch (\Throwable $e) {
                \Log::error('QR Generation failed for tree ' . $tree->id . ': ' . $e->getMessage());
                $failed++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'QR code generation completed',
            'data' => [
                'processed' => $generated + $failed,
                'generated' => $generated,
                'failed' => $failed,
            ],
        ]);
    }

    public function downloadQRCodes()
    {
        $trees = Tree::whereNotNull('qr_code')->where('qr_code', '!=', '')->get(['id','nama_lokal','qr_code']);
        if ($trees->isEmpty()) {
            return response()->json(['error' => 'Not Found', 'message' => 'No QR codes available for download'], 404);
        }

        $response = new StreamedResponse(function () use ($trees) {
            $zip = new \ZipArchive();
            $tmp = tempnam(sys_get_temp_dir(), 'zip');
            $zip->open($tmp, \ZipArchive::OVERWRITE);
            foreach ($trees as $tree) {
                try {
                    $qr = QrHelper::generateTreeQRCode($tree, $tree->toArray());
                    // Convert SVG data URL to actual data for ZIP
                    $qrData = $qr['qrDataURL'];
                    if (strpos($qrData, 'data:image/svg+xml;base64,') === 0) {
                        $svgData = base64_decode(substr($qrData, strpos($qrData, ',') + 1));
                        $filename = $tree->id . '_' . preg_replace('/[^a-zA-Z0-9\s]/', '', $tree->nama_lokal) . '.svg';
                        $zip->addFromString($filename, $svgData);
                    } else {
                        // Fallback for PNG (if somehow we get PNG data)
                        $pngData = base64_decode(substr($qrData, strpos($qrData, ',') + 1));
                        $filename = $tree->id . '_' . preg_replace('/[^a-zA-Z0-9\s]/', '', $tree->nama_lokal) . '.png';
                        $zip->addFromString($filename, $pngData);
                    }
                } catch (\Throwable $e) {
                    // skip
                }
            }
            $zip->close();
            readfile($tmp);
            unlink($tmp);
        });
        $response->headers->set('Content-Type', 'application/zip');
        $response->headers->set('Content-Disposition', 'attachment; filename="tree_qr_codes_'.time().'.zip"');
        return $response;
    }

    public function importLogs(Request $request)
    {
        $limit = (int) $request->query('limit', 20);
        $logs = ImportLog::query()
            ->leftJoin('admins', 'import_logs.admin_id', '=', 'admins.id')
            ->select('import_logs.*', 'admins.username as admin_username')
            ->orderByDesc('imported_at')
            ->paginate($limit);
        return response()->json([
            'success' => true,
            'data' => $logs->items(),
            'pagination' => [
                'currentPage' => $logs->currentPage(),
                'totalPages' => $logs->lastPage(),
                'totalItems' => $logs->total(),
                'itemsPerPage' => $logs->perPage(),
            ],
        ]);
    }

    public function findDuplicates(Request $request)
    {
        $criteria = $request->query('criteria', 'nama_lokal');
        if (!in_array($criteria, ['nama_lokal','nama_ilmiah','nama_lokal_famili'])) {
            return response()->json(['success' => false, 'message' => 'Invalid criteria. Use "nama_lokal", "nama_ilmiah", or "nama_lokal_famili"'], 400);
        }
        if ($criteria === 'nama_lokal') {
            $duplicates = DB::table('trees')
                ->select('nama_lokal', DB::raw('COUNT(*) as count'), DB::raw('GROUP_CONCAT(id ORDER BY created_at ASC) as ids'))
                ->whereNotNull('nama_lokal')->whereRaw("TRIM(nama_lokal) != ''")
                ->groupBy('nama_lokal')->having('count', '>', 1)->orderByDesc('count')->get();
        } elseif ($criteria === 'nama_ilmiah') {
            $duplicates = DB::table('trees')
                ->select('nama_ilmiah', DB::raw('COUNT(*) as count'), DB::raw('GROUP_CONCAT(id ORDER BY created_at ASC) as ids'))
                ->whereNotNull('nama_ilmiah')->whereRaw("TRIM(nama_ilmiah) != ''")
                ->groupBy('nama_ilmiah')->having('count', '>', 1)->orderByDesc('count')->get();
        } else {
            $duplicates = DB::table('trees')
                ->select('nama_lokal','famili', DB::raw('COUNT(*) as count'), DB::raw('GROUP_CONCAT(id ORDER BY created_at ASC) as ids'))
                ->whereNotNull('nama_lokal')->whereNotNull('famili')
                ->whereRaw("TRIM(nama_lokal) != '' AND TRIM(famili) != ''")
                ->groupBy('nama_lokal','famili')->having('count', '>', 1)->orderByDesc('count')->get();
        }
        $totalDuplicatesToDelete = 0;
        foreach ($duplicates as $g) {
            $ids = array_filter(explode(',', $g->ids));
            $totalDuplicatesToDelete += max(0, count($ids) - 1);
        }
        return response()->json([
            'success' => true,
            'data' => [
                'duplicates' => $duplicates,
                'totalDuplicatesToDelete' => $totalDuplicatesToDelete,
                'totalGroups' => count($duplicates),
                'criteria' => $criteria,
            ]
        ]);
    }

    public function deleteDuplicates(Request $request)
    {
        $criteria = $request->input('criteria', 'nama_lokal');
        if (!in_array($criteria, ['nama_lokal','nama_ilmiah','nama_lokal_famili'])) {
            return response()->json(['success' => false, 'message' => 'Invalid criteria. Use "nama_lokal", "nama_ilmiah", or "nama_lokal_famili"'], 400);
        }
        $groups = collect();
        if ($criteria === 'nama_lokal') {
            $groups = DB::table('trees')
                ->select('nama_lokal', DB::raw('GROUP_CONCAT(id ORDER BY created_at ASC) as ids'), DB::raw('COUNT(*) as count'))
                ->whereNotNull('nama_lokal')->whereRaw("TRIM(nama_lokal) != ''")
                ->groupBy('nama_lokal')->having('count', '>', 1)->get();
        } elseif ($criteria === 'nama_ilmiah') {
            $groups = DB::table('trees')
                ->select('nama_ilmiah', DB::raw('GROUP_CONCAT(id ORDER BY created_at ASC) as ids'), DB::raw('COUNT(*) as count'))
                ->whereNotNull('nama_ilmiah')->whereRaw("TRIM(nama_ilmiah) != ''")
                ->groupBy('nama_ilmiah')->having('count', '>', 1)->get();
        } else {
            $groups = DB::table('trees')
                ->select('nama_lokal','famili', DB::raw('GROUP_CONCAT(id ORDER BY created_at ASC) as ids'), DB::raw('COUNT(*) as count'))
                ->whereNotNull('nama_lokal')->whereNotNull('famili')
                ->whereRaw("TRIM(nama_lokal) != '' AND TRIM(famili) != ''")
                ->groupBy('nama_lokal','famili')->having('count', '>', 1)->get();
        }

        $deleted = 0;
        DB::beginTransaction();
        try {
            foreach ($groups as $group) {
                $ids = array_values(array_filter(explode(',', $group->ids)));
                if (count($ids) > 1) {
                    $idsToDelete = array_slice($ids, 1);
                    $deleted += Tree::whereIn('id', $idsToDelete)->delete();
                }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to delete duplicates: '.$e->getMessage()], 500);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'deletedCount' => $deleted,
                'groupsProcessed' => $groups->count(),
                'criteria' => $criteria,
                'message' => "Successfully deleted {$deleted} duplicate trees from {$groups->count()} groups",
            ]
        ]);
    }
}
