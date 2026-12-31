<?php

describe('Subscriber Flow', function () {
    it('can create a subscriber', function () {
        $response = $this->post('/subscribers', [
            'email' => 'test@example.com',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Subscriber created successfully.',
        ]);
    });
});
