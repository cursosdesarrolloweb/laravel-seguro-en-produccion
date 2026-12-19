<div>
    <h1>Suscriptores</h1>

    <form wire:submit="subscribe">
        <input type="email" wire:model="email" placeholder="correo@ejemplo.com">
        @error('email') <p>{{ $message }}</p> @enderror
        <button type="submit">Suscribir</button>
    </form>

    <ul>
        @foreach ($subscribers as $subscriber)
            <li>{{ $subscriber->email }}</li>
        @endforeach
    </ul>
</div>
