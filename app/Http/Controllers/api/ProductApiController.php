<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ProductApiController extends Controller
{

    public function index()
    {

        return response()->json([
            'message' => 'Lista de productos API',
            'data' => []
        ]);
    }
}