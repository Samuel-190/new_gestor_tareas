<div>
    <h2>{{ $mode === 'login' ? 'Login' : 'Registro' }}</h2>

    <form wire:submit.prevent="{{ $mode }}">
        @if($mode === 'register')
            <input type="text" wire:model.defer="name" placeholder="Nombre">
            @error('name') <span>{{ $message }}</span> @enderror
        @endif

        <input type="email" wire:model.defer="email" placeholder="Email">
        @error('email') <span>{{ $message }}</span> @enderror

        <input type="password" wire:model.defer="password" placeholder="Password">
        @error('password') <span>{{ $message }}</span> @enderror

        <button type="submit">
            {{ $mode === 'login' ? 'Entrar' : 'Registrarse' }}
        </button>
    </form>

    <button wire:click="$set('mode', '{{ $mode === 'login' ? 'register' : 'login' }}')">
        {{ $mode === 'login' ? 'Crear cuenta' : 'Ya tengo cuenta' }}
    </button>
</div>

