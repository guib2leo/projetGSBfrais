@extends('layouts.master')

@section('content')
    <form method="POST" action="{{ url('/authentifier') }}">
        {{ csrf_field() }}

        <h1>Authentification</h1>
        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Identifiant</label>
                <div class="col-md-6">
                    <input type="text" name="login" class="form-control" placeholder="votre identifiant" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Mot de passe</label>
                <div class="col-md-6">
                    <input type="password" name="pwd" class="form-control" placeholder="votre mot de passe" required>
                </div>
            </div>
            <hr>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Se connecter</button>
                <a href="{{ url('/') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </div>
    </form>

    @if(isset($erreur))
        <div class="alert alert-danger" role="alert">{{ $erreur }}</div>
    @endif
@endsection
