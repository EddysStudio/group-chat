<?php

use Illuminate\Support\Facades\Storage;
use EddysStudio\GroupChat\Support\GroupChatSettingsStore;
use function Pest\Laravel\get;
use function Pest\Laravel\postJson;
use function Pest\Laravel\getJson;

beforeEach(function () {
    config()->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
});

it('Open chat page', function () {
    $store = GroupChatSettingsStore::all();
    //dump($store);
    
    get('/'.$store["url"]) 
        ->assertOk();
});

it('Send message & check statuses & get messages', function () {
    $store = GroupChatSettingsStore::all();

    $response = postJson('/'.$store["url"].'/messages', [
        'message' => 'hello!',
    ], [
        'X-CSRF-TOKEN' => csrf_token(), 
    ]);

    //dump($response);

    $response->assertOk()
        ->assertJson([
            'ok' => true, 
        ])->assertJsonPath('message.id', 1)->assertJsonPath('message.user_name', "Anonim_1");

    $response = getJson('/'.$store["url"].'/statuses')
        ->assertOk()->assertJsonStructure(['users']); 
    expect($response->json('users'))->toBeArray()->not->toBeEmpty();  
    
    $response2 = getJson('/'.$store["url"].'/messages?after=0')
        ->assertOk()->assertJsonStructure(['messages']);

    expect($response2->json('messages'))->toBeArray()->not->toBeEmpty();    
});