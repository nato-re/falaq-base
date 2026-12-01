<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PerfilController extends Controller
{
    /**
     * TICKET #019: busca o avatar no GitHub, com fallback defensivo (ui-avatars).
     */
    public function buscarAvatar(string $username)
    {
        $fallback = 'https://ui-avatars.com/api/?name=' . urlencode($username);

        // Evita estourar o rate limit da API pública do GitHub (60 req/h)
        $cacheKey = 'github_avatar:' . strtolower($username);
        if ($cached = Cache::get($cacheKey)) {
            return response()->json(['avatar' => $cached]);
        }

        try {
            $response = Http::timeout(3)->get('https://api.github.com/users/' . rawurlencode($username));

            if ($response->successful() && $response->json('avatar_url')) {
                $avatarUrl = $response->json('avatar_url');
                Cache::put($cacheKey, $avatarUrl, now()->addHour());

                return response()->json(['avatar' => $avatarUrl]);
            }
        } catch (\Throwable $e) {
            // timeout / falha de rede: cai no fallback
        }

        return response()->json(['avatar' => $fallback]);
    }
}
