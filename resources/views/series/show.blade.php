<x-layout title="{{ $serie->name }}">
    <section class="detail-panel">
        <div class="row g-4 align-items-start">
            <div class="col-12">
                <span class="eyebrow">Detalhes do item</span>
                <div class="detail-hero mt-3" style="--serie-card-accent: {{ $serie->card_color }}">
                    <div>
                        <h1 class="detail-title mb-2">{{ $serie->name }}</h1>
                        <p class="detail-summary mb-0">{{ $serie->summary ?: 'Sem descricao cadastrada.' }}</p>
                    </div>
                    <div class="detail-color">
                        <span class="detail-label">Cor do card</span>
                        <strong>{{ $serie->card_color }}</strong>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-sm-6 col-lg-3">
                        <div class="detail-box">
                            <span class="detail-label">Tipo</span>
                            <strong>{{ $mediaTypes[$serie->media_type] ?? ucfirst($serie->media_type) }}</strong>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="detail-box">
                            <span class="detail-label">Genero</span>
                            <strong>{{ $serie->genre }}</strong>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="detail-box">
                            <span class="detail-label">Status</span>
                            <strong>{{ $serie->status }}</strong>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="detail-box">
                            <span class="detail-label">Criado em</span>
                            <strong>{{ $serie->created_at?->format('d/m/Y H:i') }}</strong>
                        </div>
                    </div>
                </div>

                @if ($serie->status === 'Finalizada' && $serie->finished_note !== null)
                    <div class="detail-box mt-3">
                        <span class="detail-label">Nota final</span>
                        <p class="detail-summary mb-0">{{ rtrim(rtrim(number_format((float) $serie->finished_note, 1, '.', ''), '0'), '.') }}/10</p>
                    </div>
                @endif

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('series.index') }}" class="btn btn-primary app-btn-primary">Voltar para catalogo</a>
                    <a href="{{ route('home') }}" class="btn btn-outline-light app-btn-secondary">Ir para home</a>
                    <form action="{{ route('series.destroy', $serie->id) }}" method="POST"
                        onsubmit="return confirm('Excluir o item {{ addslashes($serie->name) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Excluir item</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layout>
