<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ApiTokenController extends Controller
{
    /**
     * Display a listing of the user's API tokens.
     */
    public function index(Request $request): JsonResponse
    {
        $tokens = $request->user()->tokens()->select([
            'id',
            'name',
            'created_at',
            'last_used_at',
            'expires_at'
        ])->get();

        return response()->json([
            'tokens' => $tokens
        ]);
    }

    /**
     * Store a newly created API token.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'abilities' => 'nullable|array',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $abilities = $request->input('abilities', ['*']);
        $expiresAt = $request->input('expires_at') ? Carbon::parse($request->input('expires_at')) : null;

        $token = $request->user()->createToken(
            $request->input('name'),
            $abilities,
            $expiresAt
        );

        return response()->json([
            'message' => 'API token created successfully',
            'token' => [
                'id' => $token->accessToken->id,
                'name' => $token->accessToken->name,
                'token' => $token->plainTextToken,
                'abilities' => $token->accessToken->abilities,
                'expires_at' => $token->accessToken->expires_at,
                'created_at' => $token->accessToken->created_at,
            ]
        ], 201);
    }

    /**
     * Remove the specified API token.
     */
    public function destroy(Request $request, $tokenId): JsonResponse
    {
        $token = $request->user()->tokens()->findOrFail($tokenId);
        $token->delete();

        return response()->json([
            'message' => 'API token deleted successfully'
        ]);
    }

    /**
     * Remove all API tokens for the user.
     */
    public function destroyAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'All API tokens deleted successfully'
        ]);
    }
}
