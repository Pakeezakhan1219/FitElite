<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIProviderManager;

class AIController extends Controller
{
    public function chat(Request $request, AIProviderManager $ai)
    {
        $request->validate([
            'message' => 'required|string|max:100',
        ]);

        $result = $ai->sendMessage(
            $request->message
        );

        return response()->json($result);
    }
}