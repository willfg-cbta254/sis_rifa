<?php

it('shows the privacy notice page', function () {
    $this->get(route('aviso-privacidad'))
        ->assertOk()
        ->assertSee('Aviso de Privacidad');
});

it('shows the data usage notice page', function () {
    $this->get(route('aviso-datos'))
        ->assertOk()
        ->assertSee('Aviso de Uso de Datos');
});
