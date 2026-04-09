<?php

use App\Models\Admin;

test('guest cannot access admin dashboard and is redirected to admin login', function () {
    $response = $this->get('/admin/dashboard');

    $response->assertRedirect('/admin/login');
});

test('admin can login with valid credentials', function () {
    $admin = Admin::create([
        'name' => 'Auth Admin',
        'email' => 'authadmin@example.com',
        'password' => bcrypt('secret123'),
    ]);

    $response = $this->post('/admin/login', [
        'email' => $admin->email,
        'password' => 'secret123',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($admin, 'admin');
});
