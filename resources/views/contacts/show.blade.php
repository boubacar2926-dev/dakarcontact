@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <!-- Bouton Retour -->
    <div class="mb-4">
        <a href="{{ route('contacts.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition text-sm font-medium">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Retour à la liste</span>
        </a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow border border-slate-200">
        <div class="flex items-center gap-4 mb-6 pb-4 border-b border-slate-200">
            <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-2xl font-bold">
                <i class="fa-solid fa-user"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">{{ $contact->prenom }} {{ $contact->nom }}</h1>
                <p class="text-sm text-slate-500">Contact #{{ $contact->id }}</p>
            </div>
        </div>

        <div class="space-y-4">
            <div class="flex items-center gap-3 text-slate-700">
                <i class="fa-solid fa-envelope text-indigo-600 w-5"></i>
                <span class="font-medium w-28">Adresse email :</span>
                <a href="mailto:{{ $contact->email }}" class="text-indigo-600 hover:underline">{{ $contact->email }}</a>
            </div>

            <div class="flex items-center gap-3 text-slate-700">
                <i class="fa-solid fa-phone text-indigo-600 w-5"></i>
                <span class="font-medium w-28">Téléphone :</span>
                <a href="tel:{{ $contact->telephone }}" class="text-indigo-600 hover:underline">{{ $contact->telephone }}</a>
            </div>

            <!-- Ajout de l'heure et la date d'enregistrement -->
            <div class="flex items-center gap-3 text-slate-700 pt-2 border-t border-slate-100">
                <i class="fa-solid fa-clock text-indigo-600 w-5"></i>
                <span class="font-medium w-28">Ajouté le :</span>
                <span class="text-slate-600">{{ $contact->created_at ? $contact->created_at->format('d/m/Y à H:i') : 'N/A' }}</span>
            </div>
        </div>

        <!-- Actions avec fonds colorés -->
        <div class="mt-8 pt-4 border-t border-slate-200 flex justify-end gap-3">
            <a href="{{ route('contacts.edit', $contact) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition text-sm font-medium shadow-sm">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Modifier</span>
            </a>

            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce contact ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition text-sm font-medium shadow-sm">
                    <i class="fa-solid fa-trash-can"></i>
                    <span>Supprimer</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection