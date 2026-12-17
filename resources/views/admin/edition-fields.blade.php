@php($input = 'mt-1 w-full rounded-md border border-neutral-300 px-3 py-2')
<div class="sm:col-span-2">
    <label class="text-sm font-medium">Ville / lieu
        <input name="ville" required maxlength="200" value="{{ $edition['ville'] ?? '' }}" class="{{ $input }}">
    </label>
</div>
<div>
    <label class="text-sm font-medium">Date de début
        <input type="date" name="date_debut" required value="{{ $edition['date_debut'] ?? '' }}" class="{{ $input }}">
    </label>
</div>
<div>
    <label class="text-sm font-medium">Date de fin
        <input type="date" name="date_fin" required value="{{ $edition['date_fin'] ?? '' }}" class="{{ $input }}">
    </label>
</div>
<div class="sm:col-span-2">
    <label class="text-sm font-medium">Description
        <textarea name="description" rows="2" maxlength="1000" class="{{ $input }}">{{ $edition['description'] ?? '' }}</textarea>
    </label>
    <p class="mt-1 text-xs text-neutral-500">Astuce : une description contenant « Grand Fenou Higbé » ou « Marché de Noël » met l'édition en avant sur le site.</p>
</div>
