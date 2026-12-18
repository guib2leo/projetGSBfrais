@extends('layouts.master')

@section('content')
    <h1>Frais Hors Forfait de la fiche : {{ $frais->anneemois }} / {{ $frais->titre }}</h1>

    <table class="table table-bordered table-striped table-sm">
        <thead>
        <tr>
            <th>Date</th>
            <th>Libellé</th>
            <th class="text-end">Montant</th>
            <th></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($listeHF as $fraisHF)
            <tr>
                <td>{{ $fraisHF->date_fraishorsforfait }}</td>
                <td>{{ $fraisHF->lib_fraishorsforfait }}</td>
                <td class="text-end">{{ number_format($fraisHF->montant_fraishorsforfait, 2, '.', '') }}</td>
                <td class="text-center">
                    <a href="{{ route('editFraisHF', $fraisHF->id_fraishorsforfait) }}" title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </a>
                </td>
                <td class="text-center">
                    <a href="{{ route('removeFraisHF', $fraisHF->id_fraishorsforfait) }}" class="text-danger" title="Supprimer"
                       onclick="return confirm('Supprimer ce frais Hors forfait ?')">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
        @endforeach
        <tr>
            <td colspan="2" class="text-end fw-bold">Montant total</td>
            <td class="text-end fw-bold">{{ number_format($totalHF, 2, '.', '') }}</td>
            <td colspan="2"></td>
        </tr>
        </tbody>
    </table>

    <a href="{{ route('addFraisHF', $frais->id_frais) }}" class="btn btn-info">Ajouter</a>
    <a href="{{ url('/editerFrais/' . $frais->id_frais) }}" class="btn btn-secondary">Retour</a>
@endsection
