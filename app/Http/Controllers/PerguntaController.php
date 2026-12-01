<?php

namespace App\Http\Controllers;

use App\Models\Pergunta;
use Illuminate\Http\Request;

class PerguntaController extends Controller
{
    /**
     * TICKET #017: alterna (toggle) o voto do usuário logado.
     * Responde JSON para fetch()/AJAX e faz redirect para formulário comum.
     */
    public function votar(Request $request, Pergunta $pergunta)
    {
        $pergunta->votos()->toggle(auth()->id());

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'votos_count' => $pergunta->votos()->count(),
                'votado'      => $pergunta->votos()->where('user_id', auth()->id())->exists(),
            ]);
        }

        return back();
    }
}
