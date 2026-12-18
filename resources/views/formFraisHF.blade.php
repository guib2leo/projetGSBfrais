@extends('layouts.master')

@section('content')
    <form method="POST" action="{{ route('validFraisHF') }}">
        {{ csrf_field() }}
        <input type="hidden" name="id_frais" value="{{ $fraisHF->id_frais }}">
        <input type="hidden" name="id_fraishorsforfait" value="{{ $fraisHF->id_fraishorsforfait }}">

        <h1>@if($fraisHF->id_fraishorsforfait) Modification @else Ajout @endif Frais Hors Forfait</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Date</label>
                <div class="col-md-6">
                    <input type="date" name="date" class="form-control" value="{{ $fraisHF->date_fraishorsforfait }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Libellé</label>
                <div class="col-md-6">
                    <input type="text" name="libelle" class="form-control" maxlength="200" value="{{ $fraisHF->lib_fraishorsforfait }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Montant</label>
                <div class="col-md-6">
                    <input type="number" name="montant" class="form-control" min="0" step="0.01" value="{{ $fraisHF->montant_fraishorsforfait }}" required>
                </div>
            </div>
            <hr>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Valider</button>
                <a href="{{ route('listFraisHF', $fraisHF->id_frais) }}" class="btn btn-secondary">Annuler</a>
            </div>
        </div>
    </form>
@endsection
