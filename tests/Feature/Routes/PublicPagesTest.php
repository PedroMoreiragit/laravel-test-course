<?php

use function Pest\Laravel\get;

it('Shows welcome page', function () {
    $response = get('/');

    $response->assertStatus(200);
});


it('Shows the login page', function() {

});
