<?php

use App\Models\Admin;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;

test('admin reset password link screen can be rendered', function () {
    $response = $this->get('/admin/forgot-password');

    $response->assertStatus(200);
});

test('admin reset password link can be requested', function () {
    Notification::fake();

    $admin = Admin::create([
        'name' => 'Admin Test',
        'email' => 'admintest@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->post('/admin/forgot-password', ['email' => $admin->email]);

    Notification::assertSentTo($admin, ResetPassword::class);
});

test('admin reset password screen can be rendered', function () {
    Notification::fake();

    $admin = Admin::create([
        'name' => 'Admin Test',
        'email' => 'admintest2@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->post('/admin/forgot-password', ['email' => $admin->email]);

    Notification::assertSentTo($admin, ResetPassword::class, function ($notification) {
        $response = $this->get('/admin/reset-password/'.$notification->token);

        $response->assertStatus(200);

        return true;
    });
});

test('admin password can be reset with valid token', function () {
    Notification::fake();

    $admin = Admin::create([
        'name' => 'Admin Test',
        'email' => 'admintest3@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->post('/admin/forgot-password', ['email' => $admin->email]);

    Notification::assertSentTo($admin, ResetPassword::class, function ($notification) use ($admin) {
        $response = $this->post('/admin/reset-password', [
            'token' => $notification->token,
            'email' => $admin->email,
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.login'));

        return true;
    });
});
