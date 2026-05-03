<x-layout title="Home">
    <section class="home-hero mb-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="eyebrow">Fandomix</span>
                <h1 class="hero-title mt-3">Series, livros, jogos, filmes e animes no mesmo catalogo.</h1>
                <p class="hero-text mt-3">
                    Organize seus titulos favoritos por tipo de midia, com status, nota final e cards personalizados por cor.
                </p>
                <div class="hero-stats mt-4">
                    <div class="detail-box">
                        <span class="detail-label">Itens cadastrados</span>
                        <strong>{{ $itemsCount }}</strong>
                    </div>
                    <div class="detail-box">
                        <span class="detail-label">Finalizados</span>
                        <strong>{{ $finishedCount }}</strong>
                    </div>
                </div>
                <div class="type-stats mt-4">
                    @foreach ($mediaTypes as $type => $label)
                        <div class="detail-box">
                            <span class="detail-label">{{ $label }}</span>
                            <strong>{{ $countsByType[$type] }}</strong>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex gap-3 mt-4">
                    <a href="{{ route('series.index') }}" class="btn btn-primary app-btn-primary">Ver catalogo</a>
                    <a href="{{ route('series.create') }}" class="btn btn-outline-light app-btn-secondary">Adicionar item</a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
