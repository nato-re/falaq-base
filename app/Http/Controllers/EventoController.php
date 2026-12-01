<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventoFormRequest;
use App\Http\Requests\StorePerguntaRequest;
use App\Models\Evento;
use App\Models\Pergunta;
use Illuminate\Support\Facades\Auth;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::withCount('perguntas')->get();
        return view('eventos.index', compact('eventos'));
    }

    public function show($id)
    {
        $evento = Evento::findOrFail($id);

        $perguntas = Pergunta::where('evento_id', $evento->id) // #001/#002: só o evento atual
            ->where('is_public', true)                         // #006: apenas perguntas aprovadas
            ->with('user')                                     // #004: Eager Loading (sem N+1)
            ->withCount('votos')                               // contador de upvotes sem N+1
            ->when(Auth::check(), fn ($q) => $q->withExists([
                'votos as votado' => fn ($v) => $v->where('users.id', Auth::id()),
            ]))
            ->orderByDesc('votos_count')                       // ranking por votos (Sprint 06)
            ->latest()                                         // desempate: mais recentes primeiro
            ->paginate(10);                                    // #002: 10 por página

        return view('eventos.show', compact('evento', 'perguntas'));
    }

    public function storePergunta(StorePerguntaRequest $request, $id)
    {
        $evento = Evento::findOrFail($id);

        Pergunta::create([
            'evento_id' => $evento->id,
            'user_id'   => Auth::id(),
            'texto'     => $request->input('texto'),
            'status'    => 'pendente',
            // is_public fica false (padrão do banco) até o organizador aprovar
        ]);

        return redirect()->route('eventos.show', $evento->id)
            ->with('sucesso', 'Sua pergunta foi enviada e aguarda moderação!');
    }

    public function create()
    {
        return view('eventos.create');
    }

    public function store(EventoFormRequest $request)
    {
        $evento = $request->user()->eventos()->create($request->validated());
        return redirect()->route('eventos.show', $evento->id);
    }
}
