@php
    $editing = isset($user) && $user->exists;
    $isSelf = $editing && $user->is(auth()->user());
    $inputClass = 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500';
@endphp

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nombre" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
            :value="old('name', $user->name ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Correo electrónico" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
            :value="old('email', $user->email ?? '')" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="role" value="Rol" />
        <select id="role" name="role" class="{{ $inputClass }}" @disabled($isSelf)>
            @foreach (['administrador' => 'Administrador', 'vendedor' => 'Vendedor'] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role ?? 'vendedor') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @if ($isSelf)
            <input type="hidden" name="role" value="{{ $user->role }}">
            <p class="mt-1 text-xs text-gray-500">No puedes cambiar tu propio rol.</p>
        @endif
        <x-input-error :messages="$errors->get('role')" class="mt-2" />
    </div>

    <div></div>

    <div>
        <x-input-label for="password" value="{{ $editing ? 'Nueva contraseña (opcional)' : 'Contraseña' }}" />
        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
            autocomplete="new-password" :required="! $editing" />
        @if ($editing)
            <p class="mt-1 text-xs text-gray-500">Déjala en blanco para conservar la actual.</p>
        @endif
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password_confirmation" value="Confirmar contraseña" />
        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
            class="mt-1 block w-full" autocomplete="new-password" :required="! $editing" />
    </div>
</div>