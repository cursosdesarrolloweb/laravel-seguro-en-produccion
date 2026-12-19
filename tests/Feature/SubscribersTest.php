<?php

use App\Livewire\Subscribers;
use App\Models\Subscriber;
use Livewire\Livewire;

test('la página lista los suscriptores', function () {
    Subscriber::factory()->create(['email' => 'ana@example.com']);

    $this->get('/')
        ->assertOk()
        ->assertSeeLivewire(Subscribers::class)
        ->assertSee('ana@example.com');
});

test('un correo repetido no se guarda', function () {
    Subscriber::factory()->create(['email' => 'ana@example.com']);

    Livewire::test(Subscribers::class)
        ->set('email', 'ana@example.com')
        ->call('subscribe')
        ->assertHasErrors(['email' => 'unique']);

    expect(Subscriber::count())->toBe(1);
});
