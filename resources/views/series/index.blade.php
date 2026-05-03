<x-layout title="Catalogo">
    <section>
        <div class="section-header mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="section-title mb-2">Catalogo Fandomix</h1>
                <p class="section-text mb-0">Os titulos aparecem separados por tipo de midia, com status, descricao, nota e cor personalizada.</p>
            </div>
            <a href="{{ route('series.create') }}" class="btn btn-primary app-btn-primary">Novo item</a>
        </div>

        @if (session('status'))
            <div class="alert app-success-alert mb-4">
                {{ session('status') }}
            </div>
        @endif

        @if ($totalCount === 0)
            <div class="simple-panel empty-state">
                <h2 class="serie-title mb-2">Nenhum item cadastrado ainda</h2>
                <p class="section-text mb-3">Use o formulario para criar o primeiro titulo do Fandomix.</p>
                <a href="{{ route('series.create') }}" class="btn btn-primary app-btn-primary">Cadastrar primeiro item</a>
            </div>
        @else
            @foreach ($mediaTypes as $type => $label)
                <section class="media-section">
                    <div class="section-header mb-3">
                        <h2 class="section-subtitle mb-1">{{ $label }}</h2>
                        <p class="section-text mb-0">{{ $groupedSeries[$type]->count() }} item(ns) nessa secao.</p>
                    </div>

                    @if ($groupedSeries[$type]->isEmpty())
                        <div class="detail-box mb-4">
                            <span class="detail-label">Vazio</span>
                            <strong>Nenhum item cadastrado em {{ strtolower($label) }}.</strong>
                        </div>
                    @else
                        <div class="row g-4 mb-5">
                            @foreach ($groupedSeries[$type] as $serie)
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <a href="{{ route('series.show', $serie->id) }}" class="serie-link">
                                        <article class="serie-card h-100" style="--serie-card-accent: {{ $serie->card_color }}">
                                            <div class="serie-card-body">
                                                <div class="serie-card-top">
                                                    <span class="serie-color-dot" aria-hidden="true"></span>
                                                    <span class="serie-meta">{{ $serie->genre }} • {{ $serie->status }}</span>
                                                </div>
                                                <h2 class="serie-title">{{ $serie->name }}</h2>
                                                <p class="serie-text">{{ $serie->summary ?: 'Sem descricao cadastrada.' }}</p>

                                                @if ($serie->status === 'Finalizada' && $serie->finished_note !== null)
                                                    <div class="serie-note mt-3">
                                                        <strong>Nota:</strong> {{ rtrim(rtrim(number_format((float) $serie->finished_note, 1, '.', ''), '0'), '.') }}/10
                                                    </div>
                                                @endif
                                            </div>
                                        </article>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endforeach
        @endif
    </section>
</x-layout>
