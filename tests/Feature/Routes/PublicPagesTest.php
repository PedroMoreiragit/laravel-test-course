<?php

use App\Models\User;

it('Shows welcome page', function () {
    $page = visit('/');
    $page->assertSee('Laravel has an incredibly rich ecosystem.');
});


it('Shows the login page', function () {
    $page = visit('/login');

    $page->click('Log in')->assertSee('Log in to your account')->assertPathIs('/login');
});


it('tests that there are no console logs and errors', function () {
    $pages = visit(['/', '/login', '/register']);
    [$home, $login, $register] = $pages;
    $home->assertTitle('Welcome - Laravel');
    $login->assertTitle('Log in - Laravel');
    $register->assertTitle('Register - Laravel');

    $pages->assertNoConsoleLogs()
    ->assertNoJavaScriptErrors();
})->only();
