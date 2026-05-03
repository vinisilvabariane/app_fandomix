<x-layout title="Criar">
    <section class="simple-panel form-panel">
        <div class="section-header mb-4">
            <h1 class="section-title mb-2">Novo item</h1>
            <p class="section-text mb-0">Cadastre series, livros, jogos, filmes ou animes com status, nota final e cor do card.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger app-alert mb-4">
                Corrija os campos destacados para salvar o item.
            </div>
        @endif

        <form action="{{ route('series.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label for="media_type" class="form-label">Tipo</label>
                <select id="media_type" name="media_type" class="form-select app-input @error('media_type') is-invalid @enderror">
                    <option value="">Escolha um tipo</option>
                    @foreach ($mediaTypes as $type => $label)
                        <option value="{{ $type }}" @selected(old('media_type') === $type)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('media_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="name" class="form-label">Nome do titulo</label>
                <input type="text" name="name" id="name" class="form-control app-input @error('name') is-invalid @enderror"
                    placeholder="Ex.: Dark" value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="genre" class="form-label">Genero</label>
                <input type="text" name="genre" id="genre" class="form-control app-input @error('genre') is-invalid @enderror"
                    placeholder="Ex.: Drama, Ficcao, Acao" value="{{ old('genre') }}">
                @error('genre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="card_color" class="form-label">Cor do card</label>
                <div class="color-input-wrap">
                    <input type="color" name="card_color" id="card_color"
                        class="form-control form-control-color app-color-picker @error('card_color') is-invalid @enderror"
                        value="{{ old('card_color', '#1f2937') }}" title="Escolha a cor do card">
                    <span class="color-code">{{ old('card_color', '#1f2937') }}</span>
                </div>
                @error('card_color')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select app-input @error('status') is-invalid @enderror">
                    <option value="">Escolha um status</option>
                    @foreach (['Planejada', 'Em andamento', 'Finalizada'] as $status)
                        <option value="{{ $status }}" @selected(old('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6" id="finished-note-wrapper">
                <label for="finished_note" class="form-label">Nota se finalizado</label>
                <input type="number" name="finished_note" id="finished_note" min="0" max="10" step="0.1"
                    class="form-control app-input @error('finished_note') is-invalid @enderror"
                    placeholder="Ex.: 9.5" value="{{ old('finished_note') }}">
                <div class="form-text text-light-emphasis">Informe uma nota de 0 a 10. Na visualizacao ela aparece como 9/10 ou 9.5/10.</div>
                @error('finished_note')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="summary" class="form-label">Descricao</label>
                <textarea id="summary" name="summary" rows="5" class="form-control app-input @error('summary') is-invalid @enderror"
                    placeholder="Resumo do titulo">{{ old('summary') }}</textarea>
                @error('summary')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 d-flex gap-3">
                <button type="submit" class="btn btn-primary app-btn-primary">Salvar</button>
                <a href="{{ route('series.index') }}" class="btn btn-outline-light app-btn-secondary">Cancelar</a>
            </div>
        </form>
    </section>

    <script>
        (() => {
            const statusField = document.getElementById('status');
            const noteWrapper = document.getElementById('finished-note-wrapper');
            const colorField = document.getElementById('card_color');
            const colorCode = document.querySelector('.color-code');

            const syncFinishedNoteState = () => {
                noteWrapper.classList.toggle('is-highlighted', statusField.value === 'Finalizada');
            };

            const syncColorCode = () => {
                colorCode.textContent = colorField.value;
            };

            statusField.addEventListener('change', syncFinishedNoteState);
            colorField.addEventListener('input', syncColorCode);

            syncFinishedNoteState();
            syncColorCode();
        })();
    </script>
</x-layout>
