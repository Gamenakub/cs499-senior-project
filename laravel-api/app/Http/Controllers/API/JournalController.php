<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\JournalService;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index(Request $request, JournalService $service)
    {
        $page = $request->input('page', 1);

        $data = $service->getAll($page);

        return response()->json([
            'journals' => $data['journals'],
            'stats' => $data['stats'],
        ]);
    }

    public function show($id, JournalService $service)
    {
        return response()->json(
            $service->find($id)
        );
    }
}
