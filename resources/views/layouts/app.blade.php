<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DakarContact - Annuaire de contacts</title>
    <!-- CDN Tailwind CSS pour la phase de démarrage -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col font-sans">

    <!-- En-tête / Navigation -->
    <header class="bg-indigo-600 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('contacts.index') }}" class="text-2xl font-bold tracking-wide">
                Dakar<span class="text-amber-400">Contact</span>
            </a>
            <a href="{{ route('contacts.create') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-medium px-4 py-2 rounded-lg transition shadow">
                + Nouveau contact
            </a>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="max-w-6xl mx-auto px-4 py-8 flex-grow w-full">
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-600 text-emerald-800 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Pied de page -->
    <footer class="bg-white border-t border-slate-200 py-4 text-center text-slate-500 text-sm">
        <p>&copy; {{ date('Y') }} DakarContact — Tous droits réservés.</p>
    </footer>

</body>
</html>