@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow border border-slate-200">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Modifier le contact</h1>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-rose-100 border-l-4 border-rose-600 text-rose-800 rounded">
            <p class="font-bold">Veuillez corriger les erreurs :</p>
            <ul class="list-disc list-inside text-sm mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contacts.update', $contact) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="prenom" class="block text-sm font-medium text-slate-700 mb-1">Prénom *</label>
            <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $contact->prenom) }}" 
                   class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none" required>
        </div>

        <div>
            <label for="nom" class="block text-sm font-medium text-slate-700 mb-1">Nom *</label>
            <input type="text" name="nom" id="nom" value="{{ old('nom', $contact->nom) }}" 
                   class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none" required>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Adresse e-mail *</label>
            <input type="email" name="email" id="email" value="{{ old('email', $contact->email) }}" 
                   class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none" required>
        </div>

        <div>
            <label for="telephone" class="block text-sm font-medium text-slate-700 mb-1">Téléphone *</label>
            <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $contact->telephone) }}" 
                   class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none" required>
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('contacts.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection