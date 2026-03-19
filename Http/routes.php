<?php

Route::group(['middleware' => 'web', 'prefix' => \Helper::getSubdirectory(), 'namespace' => 'Modules\Mattermost\Http\Controllers'], function()
{
    Route::get('/mailbox/mattermost-settings/{mailbox_id}', ['uses' => 'MattermostModuleController@settings', 'middleware' => ['auth', 'roles'], 'roles' => ['admin']])->name('mattermost.settings');
    Route::post('/mailbox/mattermost-settings/{mailbox_id}', ['uses' => 'MattermostModuleController@saveSettings', 'middleware' => ['auth', 'roles'], 'roles' => ['admin']])->name('mattermost.settings');
});
