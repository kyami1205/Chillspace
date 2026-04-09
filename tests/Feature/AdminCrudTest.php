<?php

use App\Models\Admin;

beforeEach(function () {
    // create and authenticate an admin for protected routes
    $this->admin = Admin::create([
        'name' => 'Tester',
        'email' => 'tester@example.com',
        'password' => bcrypt('secret1234'),
    ]);
    $this->actingAs($this->admin, 'admin');
});

test('admin can view admins index', function () {
    $response = $this->get('/admin/admins');
    $response->assertStatus(200);
});

test('admin can create a new admin', function () {
    $response = $this->post('/admin/admins', [
        'name' => 'New Admin',
        'email' => 'newadmin@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect('/admin/admins');
    $this->assertDatabaseHas('admins', ['email' => 'newadmin@example.com']);
});

test('admin can edit an existing admin', function () {
    $other = Admin::create([
        'name' => 'Other',
        'email' => 'other@example.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->put('/admin/admins/'.$other->id, [
        'name' => 'Other Updated',
        'email' => 'other@example.com',
    ]);

    $response->assertRedirect('/admin/admins');
    $this->assertDatabaseHas('admins', ['id' => $other->id, 'name' => 'Other Updated']);
});

test('admin can delete another admin', function () {
    $other = Admin::create([
        'name' => 'DeleteMe',
        'email' => 'deleteme@example.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->delete('/admin/admins/'.$other->id);

    $response->assertRedirect('/admin/admins');
    $this->assertDatabaseMissing('admins', ['email' => 'deleteme@example.com']);
});
