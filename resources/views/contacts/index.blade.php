@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <h1 class="text-2xl font-bold text-slate-800">Liste des contacts</h1>

    <!-- Formulaire de recherche -->
    <form action="{{ route('contacts.index') }}" method="GET" class="flex w-full md:w-auto gap-2">
        <input type="text" name="search" value="{{ $search ?? '' }}" 
               placeholder="Rechercher un contact..." 
               class="px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none w-full md:w-64">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
            Chercher
        </button>
        @if($search)
            <a href="{{ route('contacts.index') }}" class="px-3 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition flex items-center">
                X
            </a>
        @endif
    </form>
</div>

@if($contacts->isEmpty())
    <div class="bg-white p-8 rounded-lg shadow border border-slate-200 text-center">
        <p class="text-slate-500 mb-4">Aucun contact trouvé.</p>
        <a href="{{ route('contacts.create') }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            Ajouter un contact
        </a>
    </div>
@else
    <div class="bg-white rounded-lg shadow border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-200 text-slate-600 text-sm uppercase">
                    <th class="py-3 px-4">Nom complet</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Téléphone</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($contacts as $contact)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-3 px-4 font-semibold text-slate-800">
                            {{ $contact->prenom }} {{ $contact->nom }}
                        </td>
                        <td class="py-3 px-4 text-slate-600">{{ $contact->email }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $contact->telephone }}</td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('contacts.show', $contact) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Voir</a>
                            <a href="{{ route('contacts.edit', $contact) }}" class="text-amber-600 hover:text-amber-800 text-sm font-medium">Modifier</a>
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