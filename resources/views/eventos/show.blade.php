@extends('layouts.app')

@section('title', $evento->titulo . ' — FalaQ')

@section('content')
<div class="row">
    <!-- Formulário de envio de Pergunta -->
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm p-3">
            <h4 class="fw-bold mb-3">💬 Faça sua Pergunta</h4>

            @auth
                <form action="{{ route('eventos.perguntas.store', $evento->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="texto" class="form-label text-secondary">Texto da Pergunta</label>

                        <textarea name="texto" id="texto" rows="4"
                                  class="form-control bg-dark text-white border-secondary @error('texto') is-invalid @enderror"
                                  placeholder="Digite sua dúvida ou comentário para o palestrante...">{{ old('texto') }}</textarea>

                        @error('texto')
                            <div class="invalid-feedback fw-bold">{{ $message }}</div>
                        @enderror
                        @error('evento_id')
                            <div class="text-danger small fw-bold mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Enviar Pergunta</button>
                </form>
            @else
                <p class="text-secondary mb-3">Você precisa estar logado para enviar perguntas.</p>
                <a href="{{ route('login.create') }}" class="btn btn-primary w-100 fw-bold">Entrar</a>
            @endauth
        </div>

        @can('moderate', $evento)
            <a href="{{ route('eventos.moderacoes', $evento->id) }}" class="btn btn-outline-warning w-100 mt-3">
                🛡️ Fila de Moderação
            </a>
        @endcan
    </div>

    <!-- Lista de Perguntas -->
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold m-0">📋 Perguntas do Evento</h4>
            <span class="text-secondary small">Total publicado: {{ $perguntas->total() }}</span>
        </div>

        @error('motivo')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        @forelse($perguntas as $pergunta)
            @php $autor = $pergunta->user; @endphp
            <div class="card mb-3 shadow-sm border-start border-4 border-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        {{-- Ticket #020: avatar dinâmico (preenchido via fetch) --}}
                        @if($autor?->github_username)
                            <img data-github="{{ $autor->github_username }}"
                                 src="https://ui-avatars.com/api/?name={{ urlencode($autor->github_username) }}"
                                 alt="Avatar de {{ $autor->name }}" width="36" height="36"
                                 class="rounded-circle me-2" style="object-fit:cover;">
                        @else
                            <span class="rounded-circle bg-secondary d-inline-flex justify-content-center align-items-center me-2 text-white"
                                  style="width:36px;height:36px;">
                                {{ strtoupper(mb_substr($autor->name ?? 'A', 0, 1)) }}
                            </span>
                        @endif
                        {{-- Ticket #003 --}}
                        <strong class="text-white">{{ $pergunta->user->name ?? 'Anônimo' }}</strong>
                    </div>

                    <p class="fs-5 mb-2 text-white">{{ $pergunta->texto }}</p>

                    <div class="d-flex justify-content-between align-items-center text-secondary small">
                        <span>Status: <span class="badge bg-success">{{ $pergunta->status }}</span></span>
                        <span>{{ $pergunta->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        {{-- Tickets #017/#018: upvote sem recarregar a página --}}
                        @auth
                            <form action="{{ route('perguntas.votar', $pergunta->id) }}" method="POST"
                                  onsubmit="votarPergunta({{ $pergunta->id }}, this.querySelector('button')); return false;">
                                @csrf
                                <button type="submit"
                                        class="btn btn-sm {{ ($pergunta->votado ?? false) ? 'btn-primary' : 'btn-outline-primary' }}">
                                    👍 <span class="contador-votos">{{ $pergunta->votos_count }}</span>
                                </button>
                            </form>

                            <button class="btn btn-sm btn-outline-danger" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#denuncia-{{ $pergunta->id }}">
                                🚩 Denunciar
                            </button>
                        @else
                            <a href="{{ route('login.create') }}" class="btn btn-sm btn-outline-primary">
                                👍 {{ $pergunta->votos_count }}
                            </a>
                        @endauth
                    </div>

                    @auth
                        <div class="collapse mt-3" id="denuncia-{{ $pergunta->id }}">
                            <form action="{{ route('perguntas.moderar', $pergunta->id) }}" method="POST">
                                @csrf
                                <textarea name="motivo" rows="2" required minlength="10" maxlength="255"
                                          class="form-control bg-dark text-white border-secondary mb-2"
                                          placeholder="Descreva o motivo da denúncia (mín. 10 caracteres)"></textarea>
                                <button type="submit" class="btn btn-sm btn-danger">Enviar denúncia</button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        @empty
            <div class="alert alert-dark text-center p-4">
                Nenhuma pergunta publicada ainda. Seja o primeiro!
            </div>
        @endforelse

        <!-- TICKET #002: botões de paginação -->
        <div class="d-flex justify-content-center mt-4">
            {{ $perguntas->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Ticket #018: upvote via fetch(), sem recarregar a página
    function votarPergunta(perguntaId, buttonElement) {
        fetch(`/perguntas/${perguntaId}/votar`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = '{{ route('login.create') }}';
                throw new Error('Não autenticado');
            }
            if (!response.ok) throw new Error('Erro ao votar');
            return response.json();
        })
        .then(data => {
            buttonElement.querySelector('.contador-votos').textContent = data.votos_count;
            buttonElement.classList.toggle('btn-primary', data.votado);
            buttonElement.classList.toggle('btn-outline-primary', !data.votado);
        })
        .catch(err => console.error(err));
    }

    // Ticket #020: carrega avatares do GitHub em segundo plano (1 request por usuário)
    const avatarCache = {};
    document.querySelectorAll('img[data-github]').forEach(img => {
        const username = img.dataset.github;
        avatarCache[username] ??= fetch(`/perfil/${encodeURIComponent(username)}/avatar`, {
            headers: { 'Accept': 'application/json' }
        }).then(r => r.json()).then(d => d.avatar).catch(() => null);

        avatarCache[username].then(url => { if (url) img.src = url; });
    });
</script>
@endpush
