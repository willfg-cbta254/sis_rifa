<?php

use App\Models\User;
use Illuminate\Support\Facades\Gate;

it('redirects guests to login from admin pages', function (string $routeName) {
    $this->get(route($routeName))
        ->assertRedirect(route('login'));
})->with([
    'raffles' => 'admin.raffles',
    'sales' => 'admin.sales',
]);

it('forbids non-admin users from admin pages', function (string $routeName) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route($routeName))
        ->assertForbidden();
})->with([
    'raffles' => 'admin.raffles',
    'sales' => 'admin.sales',
]);

it('allows admins to view admin pages', function (string $routeName, string $heading) {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route($routeName))
        ->assertOk()
        ->assertSee($heading);
})->with([
    'raffles' => ['admin.raffles', 'Administrar rifas'],
    'sales' => ['admin.sales', 'Ventas y pagos'],
]);

it('grants access-admin only to admins', function (bool $isAdmin, bool $expected) {
    $factory = User::factory();
    $user = $isAdmin ? $factory->admin()->create() : $factory->create();

    expect(Gate::forUser($user)->allows('access-admin'))->toBe($expected);
})->with([
    'admin' => [true, true],
    'non-admin' => [false, false],
]);
