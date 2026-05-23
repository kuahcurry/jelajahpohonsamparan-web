<?php

namespace App\Http\Controllers;

use App\Models\Tree;
use Illuminate\Http\Request;

class TreeController extends Controller
{
    // GET /api/trees?search=&page=&limit=&sortBy=&sortOrder=
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $limit = (int) $request->query('limit', 10);
        $page = (int) $request->query('page', 1);
        $sortBy = $request->query('sortBy', 'nama_lokal');
        $sortOrder = strtoupper($request->query('sortOrder', 'ASC')) === 'DESC' ? 'DESC' : 'ASC';

        $query = Tree::query();
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lokal', 'like', "%$search%")
                  ->orWhere('nama_ilmiah', 'like', "%$search%")
                  ->orWhere('famili', 'like', "%$search%")
                  ->orWhere('deskripsi', 'like', "%$search%");
            });
        }
        if (in_array($sortBy, ['nama_lokal','nama_ilmiah','famili','created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $paginator = $query->paginate($limit, ['*'], 'page', $page);
        return response()->json([
            'success' => true,
            'data' => $paginator->items(),
            'pagination' => [
                'currentPage' => $paginator->currentPage(),
                'totalPages' => $paginator->lastPage(),
                'totalItems' => $paginator->total(),
                'itemsPerPage' => $paginator->perPage(),
            ],
        ]);
    }

    // GET /api/trees/{tree}
    public function show(Tree $tree)
    {
        return response()->json(['success' => true, 'data' => $tree]);
    }
}
