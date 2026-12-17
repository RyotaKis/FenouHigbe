<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Connexion — Fenou Higbé</title>
    <link rel="icon" href="/favicon.ico">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="flex min-h-screen items-center justify-center bg-neutral-950 px-6">
        <form method="POST" action="{{ route('admin.login') }}" x-data="{ pending: false }" @submit="pending = true" class="w-full max-w-sm rounded-2xl bg-white p-8">
            @csrf
            <img src="{{ \App\Support\Content::logos()['header'] }}" alt="Fenou Higbé" width="608" height="306" class="h-9 w-auto">
            <p class="mt-2 text-sm text-neutral-500">Panel d'administration</p>

            <div class="mt-6 space-y-4">
                <div>
                    <label class="text-sm font-medium" for="email">Email</label>
                    <input id="email" name="email" type="email" required autocomplete="username" value="{{ old('email') }}" class="mt-1 w-full rounded-md border border-neutral-300 px-3 py-2">
                </div>
                <div>
                    <label class="text-sm font-medium" for="password">Mot de passe</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-1 w-full rounded-md border border-neutral-300 px-3 py-2">
                </div>
            </div>

            @error('email')
                <p class="mt-4 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <button type="submit" :disabled="pending" class="mt-6 w-full rounded-full bg-brand-green px-6 py-3 font-semibold text-white disabled:opacity-60" x-text="pending ? 'Connexion…' : 'Se connecter'">Se connecter</button>
        </form>
    </div>
</body>
</html>
