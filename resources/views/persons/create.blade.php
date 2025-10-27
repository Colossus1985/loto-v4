@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter une personne</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('persons.store') }}">
        @csrf

        <div class="form-group">
            <label for="nom">Nom *</label>
            <input id="nom" name="nom" class="form-control" value="{{ old('nom') }}" required>
        </div>

        <div class="form-group">
            <label for="prenom">Prénom *</label>
            <input id="prenom" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}">
        </div>

        <div class="form-group">
            <label for="age">Âge</label>
            <input id="age" name="age" type="number" class="form-control" value="{{ old('age') }}">
        </div>

        <div class="form-group">
            <label for="sexe">Sexe</label>
            <select id="sexe" name="sexe" class="form-control">
                <option value="">--</option>
                <option value="male" {{ old('sexe') === 'male' ? 'selected' : '' }}>Homme</option>
                <option value="female" {{ old('sexe') === 'female' ? 'selected' : '' }}>Femme</option>
                <option value="other" {{ old('sexe') === 'other' ? 'selected' : '' }}>Autre</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Ajouter</button>
    </form>
</div>
@endsection
