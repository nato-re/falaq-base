@extends('layouts.app')

@section('title', 'Moderação — ' . $evento->titulo)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold m-0">🛡️ Fila de Moderação</h3>
    <a href="{{ route('eventos.show', $evento->id) }}" class="btn btn-outline-secondary btn-sm">&larr; Voltar ao evento</a>
</div>
<p class="text-secondary">{{ $evento->titulo }}</p>

@forelse($moderacoes as $moderacao)
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <p class="text-white fs-5 mb-1">{{ $moderacao->pergunta->texto }}</p>
            <p class="text-secondary mb-2"><strong>Motivo da denúncia:</strong> {{ $moderacao->motivo }}</p>
            <div class="d-flex justify-content-between align-items-center">
                <span class="badge bg-warning text-dark">{{ $moderacao->status }}</span>
                <form action="{{ route('moderacoes.status', $moderacao->id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('PATCH')
                    <button name="status" value="aprovado" class="btn btn-sm btn-success">Aprovar</button>
                    <button name="status" value="rejeitado" class="btn btn-sm btn-danger">Rejeitar</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-dark text-center p-4">Nenhuma denúncia na fila.</div>
@endforelse

<div class="d-flex justify-content-center mt-4">
    {{ $moderacoes->links() }}
</div>
@endsection
