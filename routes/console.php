<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Tree;
use App\Support\QrHelper;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Import trees from a JSON file into the database.
// Usage:
//   php artisan trees:import-json                 # imports from ./dataPohon.json
//   php artisan trees:import-json path\to\file.json  # imports from a custom JSON path
// Options:
//   --truncate   Truncate the trees table before import
//   --with-qr    Generate QR codes for imported trees after import
Artisan::command('trees:import-json {path?} {--truncate} {--with-qr}', function () {
    $path = $this->argument('path') ?: base_path('dataPohon.json');

    if (!file_exists($path)) {
        $this->error("File not found: {$path}");
        return 1;
    }

    $this->info("Reading JSON: {$path}");
    $json = file_get_contents($path);
    $data = json_decode($json, true);
    if (!is_array($data)) {
        $this->error('Invalid JSON. Expected an array of objects.');
        return 1;
    }

    if ($this->option('truncate')) {
        $this->warn('Truncating trees table...');
        DB::table('trees')->truncate();
    }

    $now = now();
    $rows = [];
    $skipped = 0;
    foreach ($data as $idx => $row) {
        if (!is_array($row)) { $skipped++; continue; }
        $id = $row['id'] ?? null;
        $nama_lokal = isset($row['nama_lokal']) ? trim((string) $row['nama_lokal']) : null;
        if (!$nama_lokal) { $skipped++; continue; }
        $rows[] = [
            // Preserve provided id when available to keep parity with original dataset/QR mapping
            'id' => $id,
            'nama_lokal' => $nama_lokal,
            'nama_ilmiah' => $row['nama_ilmiah'] ?? null,
            'famili' => $row['famili'] ?? null,
            'deskripsi' => $row['deskripsi'] ?? null,
            'asal' => $row['asal'] ?? null,
            'habitat' => $row['habitat'] ?? null,
            'persebaran' => $row['persebaran'] ?? null,
            'manfaat' => $row['manfaat'] ?? null,
            'budidaya' => $row['budidaya'] ?? null,
            'foto' => $row['foto'] ?? null,
            'kelebihan' => $row['kelebihan'] ?? null,
            'kekurangan' => $row['kekurangan'] ?? null,
            'qr_code' => null, // generated later via --with-qr or admin endpoint
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    if (empty($rows)) {
        $this->warn('No valid rows to import.');
        return 0;
    }

    // Chunk to avoid large single statements
    $inserted = 0;
    $updated = 0;
    foreach (array_chunk($rows, 500) as $chunk) {
        // Use upsert to avoid duplicate key errors (primary key: id)
        $result = DB::table('trees')->upsert(
            $chunk,
            ['id'],
            ['nama_lokal','nama_ilmiah','famili','deskripsi','asal','habitat','persebaran','manfaat','budidaya','foto','kelebihan','kekurangan','updated_at']
        );
        // upsert() returns number of affected rows (inserted + updated) on supported drivers
        $affected = (int) $result;
        // We cannot know split precisely; report affected as progress
        $inserted += $affected; // best-effort accounting
    }

    $total = count($rows);
    $this->info("Processed: {$total} rows. Skipped: {$skipped}. Affected: {$inserted}.");

    if ($this->option('with-qr')) {
        $this->info('Generating QR codes for trees without qr_code...');
        $gen = 0; $fail = 0;
        foreach (Tree::whereNull('qr_code')->orWhere('qr_code', '')->cursor() as $tree) {
            try {
                $qr = QrHelper::generateTreeQRCode($tree->id, $tree->toArray());
                $tree->qr_code = $qr['qrCode'];
                $tree->save();
                $gen++;
            } catch (\Throwable $e) {
                $fail++;
            }
        }
        $this->info("QR generation completed. Generated: {$gen}. Failed: {$fail}.");
    }

    $this->info('Import completed successfully.');
    return 0;
})->purpose('Import tree dataset from JSON into the database');
