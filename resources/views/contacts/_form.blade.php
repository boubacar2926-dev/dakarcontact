@csrf

<div>
    <label for="prenom" class="block text-sm font-medium text-slate-700 mb-1">
        <i class="fa-solid fa-user text-slate-400 mr-1"></i> Prénom *
    </label>
    <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $contact->prenom ?? '') }}" 
           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none text-sm" required>
</div>

<div>
    <label for="nom" class="block text-sm font-medium text-slate-700 mb-1">
        <i class="fa-solid fa-user text-slate-400 mr-1"></i> Nom *
    </label>
    <input type="text" name="nom" id="nom" value="{{ old('nom', $contact->nom ?? '') }}" 
           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none text-sm" required>
</div>

<div>
    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
        <i class="fa-solid fa-envelope text-slate-400 mr-1"></i> Adresse e-mail *
    </label>
    <input type="email" name="email" id="email" value="{{ old('email', $contact->email ?? '') }}" 
           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none text-sm" required>
</div>

<div>
    <label for="telephone" class="block text-sm font-medium text-slate-700 mb-1">
        <i class="fa-solid fa-phone text-slate-400 mr-1"></i> Téléphone *
    </label>
    <input type="text" name="telephone" id="telephone" value="{{ old('telephone', $contact->telephone ?? '') }}" 
           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none text-sm" required>
</div>