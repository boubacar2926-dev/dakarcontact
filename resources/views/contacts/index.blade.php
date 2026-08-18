@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
        <i class="fa-solid fa-users text-indigo-600"></i>
        <span>Liste des contacts</span>
    </h1>

    <!-- Formulaire de recherche -->
    <form action="{{ route('contacts.index') }}" method="GET" class="flex w-full md:w-auto gap-2">
        <div class="relative w-full md:w-64">
            <input type="text" name="search" value="{{ $search ?? '' }}" 
                   placeholder="Rechercher..." 
                   class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none text-sm">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400 text-xs"></i>
        </div>
        
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition flex items-center gap-2 text-sm font-medium shadow-sm">
            <i class="fa-solid fa-search"></i>
            <span>Chercher</span>
        </button>

        @if($search)
            <a href="{{ route('contacts.index') }}" class="px-3 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition flex items-center justify-center" title="Réinitialiser">
                <i class="fa-solid fa-xmark"></i>
            </a>
        @endif
    </form>
</div>

@if($contacts->isEmpty())
    <div class="bg-white p-8 rounded-lg shadow border border-slate-200 text-center">
        <i class="fa-solid fa-user-slash text-4xl text-slate-300 mb-3"></i>
        <p class="text-slate-500 mb-4">Aucun contact trouvé.</p>
        <a href="{{ route('contacts.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-sm font-medium transition shadow-sm">
            <i class="fa-solid fa-user-plus"></i>
            <span>Ajouter un contact</span>
        </a>
    </div>
@else
    <div class="bg-white rounded-lg shadow border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                    <th class="py-3 px-4">Nom complet</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Téléphone</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                @foreach($contacts as $contact)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-3 px-4 font-semibold text-slate-800">
                            {{ $contact->prenom }} {{ $contact->nom }}
                        </td>
                        <td class="py-3 px-4 text-slate-600">
                            <i class="fa-regular fa-envelope text-slate-400 mr-1"></i>
                            {{ $contact->email }}
                        </td>
                        <td class="py-3 px-4 text-slate-600">
                            <i class="fa-solid fa-phone text-slate-400 mr-1"></i>
                            {{ $contact->telephone }}
                        </td>
                        <td class="py-3 px-4 text-right space-x-1">
                            <!-- Bouton Voir (Fond Bleu / Indigo) -->
                            <a href="{{ route('contacts.show', $contact) }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-xs font-medium shadow-sm" 
                               title="Consulter">
                                <i class="fa-solid fa-eye"></i>
                                <span>Voir</span>
                            </a>

                            <!-- Bouton Modifier (Fond Orange / Amber) -->
                            <a href="{{ route('contacts.edit', $contact) }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition text-xs font-medium shadow-sm" 
                               title="Modifier">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>Modifier</span>
                            </a>

                            <!-- Bouton Supprimer (Fond Rouge / Rose) -->
                            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce contact ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition text-xs font-medium shadow-sm" 
                                        title="Supprimer">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span>Supprimer</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Liens de pagination -->
    <div class="mt-4">
        {{ $contacts->links() }}
    </div>
@endif
@endsection