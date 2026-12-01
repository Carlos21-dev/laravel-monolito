<?php

test('hello world funciona corretamente', function () {
    $this->get('/hello-world')
        ->assertStatus(200)
        ->assertSee('Hello World!');
});