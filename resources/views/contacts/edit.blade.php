@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow border border-slate-200">
    <div class="flex items-center gap-3 mb-6">
        <i class="fa-solid fa-user-pen text-amber-500 text-xl"></i>
        <h1 class="text-2xl font-bold text-slate-800">Modifier le contact</h1>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-rose-100 border-l-4 border-rose-600 text-rose-800 rounded-lg">
            <p class="font-bold flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Veuillez corriger les erreurs suivantes :</span>
            </p>
            <ul class="list-disc list-inside text-sm mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contacts.update', $contact) }}" method="POST" class="space-y-4">
        @method('PUT')
        @include('contacts._form')

        <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
            <a href="{{ route('contacts.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition text-sm font-medium">
                <i class="fa-solid fa-xmark"></i>
                <span>Annuler</span>
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition text-sm font-medium">
                <i class="fa-solid fa-rotate"></i>
                <span>Mettre à jour</span>
            </button>
        </div>
    </form>
</div>
@endsection