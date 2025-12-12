<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\JsonResponse;

class MenuController extends Controller
{
    /**
     * Get semua menu
     */
    public function index(): JsonResponse
    {
        $menus = Menu::all();
        
        return response()->json([
            'success' => true,
            'data' => $menus,
        ]);
    }
}
