<?php

use App\Models\User;
use App\Notifications\EmailLoginCodeNotification;
use Illuminate\Support\Facades\Notification;

test('example', function () {
    $user = User::factory()->create();

    Notification::fake();

    $response = $this->post(route('login.email.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('login.email.verify'));

    Notification::assertSentTo(
        $user,
        EmailLoginCodeNotification::class
    );

    $this->get(route('login.email.verify'))
        ->assertOk();

    $code = $user->emailLoginCodes()->latest()->first()->code;

    $verifyResponse = $this->post(route('login.email.verify.store'), [
        'code' => $code,
    ]);

    $verifyResponse
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});
