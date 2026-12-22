<?php

use Illuminate\Support\Facades\Storage;
use EddysStudio\GroupChat\Support\GroupChatSettingsStore;
use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

beforeEach(function () {
    config()->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
});

it('Open chat page', function () {
    $store = GroupChatSettingsStore::all();
    //dump($store);
    
    get('/'.$store["url"]) 
        ->assertOk();
});

it('Send message', function () {
    $store = GroupChatSettingsStore::all();

    $response = postJson('/'.$store["url"].'/messages', [
        'message' => 'hello!',
    ], [
        'X-CSRF-TOKEN' => csrf_token(), 
    ]);

    $response->assertOk();
});