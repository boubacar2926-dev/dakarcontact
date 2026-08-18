@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow border border-slate-200">
    <div class="flex justify-between items-center mb-6 border-b pb-4">
        <h1 class="text-2xl font-bold text-slate-800">Détails du contact</h1>
        <a href="{{ route('contacts.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
            &larr; Retour à la liste
        </a>
    </div>

    <div class="space-y-4">
        <div>
            <span class="text-sm font-medium text-slate-500 uppercase tracking-wider block">Nom complet</span>
            <p class="text-lg font-semibold text-slate-800">{{ $contact->prenom }} {{ $contact->nom }}</p>
        </div>

        <div>
            <span class="text-sm font-medium text-slate-500 uppercase tracking-wider block">Adresse e-mail</span>
            <p class="text-base text-slate-700">{{ $contact->email }}</p>
        </div>

        <div>
            <span class="text-sm font-medium text-slate-500 uppercase tracking-wider block">Téléphone</span>
            <p class="text-base text-slate-700">{{ $contact->telephone }}</p>
        </div>

        <div>
            <span class="text-sm font-medium text-slate-500 uppercase tracking-wider block">Date d'ajout</span>
            <p class="text-sm text-slate-600">{{ $contact->created_at->format('d/m/Y à H:i') }}</p>
        </div>
    </div>

    <div class="flex justify-between items-center pt-6 mt-6 border-t border-slate-200">
        <!-- Formulaire de suppression -->
        <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce contact ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-rose-600 text-white text-sm font-medium rounded-lg hover:bg-rose-700 transition">
                Supprimer
            </button>
        </form>

        <a href="{{ route('contacts.edit', $contact) }}" class="px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition">
            Modifier
        </a>
    </div>
</div>
@endsection