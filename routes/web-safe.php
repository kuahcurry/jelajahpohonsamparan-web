<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tree;

// Home page
Route::get('/', function () {
    return view('home');
});

// Tree detail page with enhanced error handling
Route::get('/tree/{slug}', function ($slug) {
    try {
        // Try to find tree by slug
        $tree = Tree::where('slug', $slug)->first();
        
        if (!$tree) {
            // If not found by slug, try by ID (fallback)
            if (is_numeric($slug)) {
                $tree = Tree::find($slug);
            }
            
            // If still not found, try by name similarity
            if (!$tree) {
                $tree = Tree::where('nama_lokal', 'like', '%' . str_replace('-', ' ', $slug) . '%')->first();
            }
        }
        
        if (!$tree) {
            abort(404, 'Tree not found');
        }
        
        return view('tree', ['tree' => $tree]);
        
    } catch (Exception $e) {
        // Log the error
        \Log::error('Tree route error', [
            'slug' => $slug,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        // Return a friendly error page or redirect
        return response()->view('errors.tree-not-found', ['slug' => $slug], 404);
    }
});

// Maps page
Route::get('/maps', function () {
    return view('maps');
});

// Admin routes with error handling
Route::get('/admin', function () {
    try {
        return view('admin.login');
    } catch (Exception $e) {
        \Log::error('Admin login page error', ['error' => $e->getMessage()]);
        return response('Admin page temporarily unavailable', 500);
    }
});

Route::get('/admin/dashboard', function () {
    try {
        return view('admin.dashboard');
    } catch (Exception $e) {
        \Log::error('Admin dashboard page error', ['error' => $e->getMessage()]);
        return response('Admin dashboard temporarily unavailable', 500);
    }
});

// Debug routes (remove these after fixing)
Route::get('/debug/trees', function () {
    $trees = Tree::select('id', 'nama_lokal', 'slug')->limit(10)->get();
    return response()->json($trees);
});

Route::get('/debug/tree/{slug}', function ($slug) {
    $tree = Tree::where('slug', $slug)->first();
    return response()->json([
        'found' => $tree ? true : false,
        'tree' => $tree,
        'slug_searched' => $slug
    ]);
});
