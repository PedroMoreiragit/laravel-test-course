<?php

use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create([
        'password' => bcrypt('password123')
    ]);
});


it('tests that login works', function () {


    visit('/login')
        ->type('email', $this->user->email)
        ->type('password', 'password123')
        ->press('Log in')
        ->assertPathIs('/dashboard');

});


it('tests that mobile menu works', function () {

    visit('/login')
        ->on()->mobile()
        ->type('email', $this->user->email)
        ->type('password', 'password123')
        ->press('Log in')
        ->assertPathIs('/dashboard')
        ->press('[data-sidebar=trigger]')
        ->assertVisible('Dashboard');
});
