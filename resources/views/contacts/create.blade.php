@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow border border-slate-200">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Ajouter un nouveau contact</h1>

    <!-- Affichage des erreurs de validation globales -->
    @if ($errors->any())
        <div class="mb-6 p-4 bg-rose-100 border-l-4 border-rose-600 text-rose-800 rounded">
            <p class="font-bold">Veuillez corriger les erreurs suivantes :</p>
            <ul class="list-disc list-inside text-sm mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contacts.store') }}" method="POST" class="space-y-4">
        <!-- Inclusion du formulaire partagé -->
        @include('contacts._form')

        <!-- Boutons d'action -->
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('contacts.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection