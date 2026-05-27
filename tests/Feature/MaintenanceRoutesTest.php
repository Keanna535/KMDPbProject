<?php

test('maintenance preview page is reachable', function () {
    $this->get(route('maintenance'))
        ->assertOk()
        ->assertSee('System Maintenance');
});

test('maintainance alias redirects to maintenance page', function () {
    $this->get('/maintainance')->assertRedirect('/maintenance');
});
