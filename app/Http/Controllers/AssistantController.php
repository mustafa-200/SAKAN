<?php

namespace App\Http\Controllers;

use App\Services\Assistant\AssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    private const SESSION_KEY = 'sakani_assistant_criteria';

    public function message(Request $request, AssistantService $assistant): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:'.config('assistant.max_message_length', 500)],
        ]);

        $result = $assistant->reply(
            trim($validated['message']),
            $request->session()->get(self::SESSION_KEY, [])
        );
        $request->session()->put(self::SESSION_KEY, $result['state']);

        return response()->json([
            'reply' => $result['reply'],
            'cards' => $result['cards'],
            'services' => $result['services'],
            'suggestions' => $result['suggestions'],
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $request->session()->forget(self::SESSION_KEY);

        return response()->json(['ok' => true]);
    }
}
