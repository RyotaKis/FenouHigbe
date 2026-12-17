@php($id = 'f-'.$section['key'].'-'.$field['key'])
<div class="{{ $wide ? 'sm:col-span-2' : '' }}">
    @if ($field['type'] === 'image')
        {{-- Image : une adresse, ou un fichier envoyé (compressé, sans EXIF) --}}
        <div x-data="imageField(@js($value))">
            <label class="text-sm font-medium" for="{{ $id }}">{{ $field['label'] }}</label>
            <div class="mt-1 flex items-start gap-4">
                <template x-if="url">
                    <img :src="url" alt="" class="h-16 w-24 shrink-0 rounded-md bg-neutral-100 object-cover">
                </template>
                <div class="min-w-0 flex-1">
                    <input id="{{ $id }}" name="{{ $field['key'] }}" x-model="url" placeholder="https://… ou /images/…" class="w-full rounded-md border border-neutral-300 px-3 py-2">
                    <input type="file" accept="image/*" @change="pick" class="mt-2 block w-full text-sm" aria-label="Envoyer une image pour « {{ $field['label'] }} »">
                    <p x-show="uploading" x-cloak class="mt-1 text-xs text-neutral-500">Envoi…</p>
                    <p x-show="error" x-cloak class="mt-1 text-xs text-red-600" x-text="error"></p>
                </div>
            </div>
        </div>
    @elseif ($field['type'] === 'textarea')
        <label class="text-sm font-medium" for="{{ $id }}">{{ $field['label'] }}</label>
        <textarea id="{{ $id }}" name="{{ $field['key'] }}" rows="3" class="{{ $input }}">{{ $value }}</textarea>
    @else
        <label class="text-sm font-medium" for="{{ $id }}">{{ $field['label'] }}</label>
        <input id="{{ $id }}" name="{{ $field['key'] }}" value="{{ $value }}" class="{{ $input }}">
    @endif
</div>
