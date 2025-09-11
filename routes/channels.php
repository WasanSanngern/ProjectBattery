<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// This is the authorization logic for our admin dashboard channel.
// It checks if the currently logged-in user has the role of 'admin'.
Broadcast::channel('admin-dashboard', function ($user) {
    // Make sure your User model has a 'role' column or attribute.
    // Adjust this condition if you check for admin status differently.
    return $user !== null && $user->role === 'admin';
});

