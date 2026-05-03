<?php

namespace App\Http\Controllers;

use App\Models\Serie;
use Illuminate\Http\Request;

class SeriesController extends Controller
{
    public function home()
    {
        $countsByType = collect(Serie::MEDIA_TYPES)
            ->mapWithKeys(fn (string $label, string $type): array => [
                $type => Serie::where('media_type', $type)->count(),
            ]);

        return view('home', [
            'itemsCount' => Serie::count(),
            'finishedCount' => Serie::where('status', 'Finalizada')->count(),
            'countsByType' => $countsByType,
            'mediaTypes' => Serie::MEDIA_TYPES,
        ]);
    }

    public function index()
    {
        $series = Serie::query()
            ->latest()
            ->get();

        $groupedSeries = collect(Serie::MEDIA_TYPES)
            ->mapWithKeys(fn (string $label, string $type): array => [
                $type => $series->where('media_type', $type)->values(),
            ]);

        return view('series.index', [
            'groupedSeries' => $groupedSeries,
            'mediaTypes' => Serie::MEDIA_TYPES,
            'totalCount' => $series->count(),
        ]);
    }

    public function create()
    {
        return view('series.create', [
            'mediaTypes' => Serie::MEDIA_TYPES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'media_type' => ['required', 'in:' . implode(',', array_keys(Serie::MEDIA_TYPES))],
            'name' => ['required', 'string', 'max:128'],
            'genre' => ['required', 'string', 'max:80'],
            'status' => ['required', 'in:Planejada,Em andamento,Finalizada'],
            'summary' => ['nullable', 'string'],
            'finished_note' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'card_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ], [], [
            'media_type' => 'tipo',
            'name' => 'nome',
            'genre' => 'genero',
            'status' => 'status',
            'summary' => 'descricao',
            'finished_note' => 'nota final',
            'card_color' => 'cor do card',
        ]);

        if ($validated['status'] !== 'Finalizada') {
            $validated['finished_note'] = null;
        }

        $serie = Serie::create($validated);

        return redirect()->route('series.show', $serie->id);
    }

    public function show(int $id)
    {
        $serie = Serie::query()->findOrFail($id);

        return view('series.show', [
            'serie' => $serie,
            'mediaTypes' => Serie::MEDIA_TYPES,
        ]);
    }

    public function destroy(int $id)
    {
        $serie = Serie::query()->findOrFail($id);
        $name = $serie->name;

        $serie->delete();

        return redirect()
            ->route('series.index')
            ->with('status', "Item \"{$name}\" excluido com sucesso.");
    }
}
