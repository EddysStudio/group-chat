<?php

use Illuminate\Support\Facades\Route;
use EddysStudio\GroupChat\Http\Controllers\GChatController;
use EddysStudio\GroupChat\Support\GroupChatSettingsStore;

Route::middleware('web')->prefix(GroupChatSettingsStore::get('url'))->group(function () {
    Route::get('/', [GChatController::class, 'index'])->name('group-chat.index');
    Route::post('/messages', [GChatController::class, 'storeMessage'])->name('group-chat.messages.store');
    Route::get('/messages', [GChatController::class, 'getMessages'])->name('group-chat.messages.index');
    Route::get('/statuses', [GChatController::class, 'getStatuses'])->name('group-chat.statuses');
});