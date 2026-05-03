<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\DomainContent;
use Illuminate\Http\Request;

class DomainController extends Controller
{
    public function index() 
    {
        $domains = Domain::with('contents')->get();
        return response()->json($domains);
    }

    public function storeContent(Request $request, $domainId)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'content_text' => 'required|string',
        ]);

        $domain = Domain::findOrFail($domainId);

        $existingContent = DomainContent::where('domain_id', $domainId)->where('user_id', $validated['user_id'])->first();

        if ($existingContent) {
            return response()->json([
                'error' => 'Вече има съдържание за този домейн.'
            ], 409);
        }

        $content = $domain->contents()->create([
            'user_id' => $validated['user_id'],
            'content_text' => $validated['content_text'],
        ]);

        return response()->json([
            'message' => 'Съдържанието е добавено успешно.',
            'data' => $content
        ], 201);
    }
}
