<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create {email} {--name=Administrator}', function () {
    $email = Str::lower(trim($this->argument('email')));
    $validated = Validator::make(
        ['email' => $email, 'name' => $this->option('name')],
        ['email' => ['required', 'email', 'max:255', 'unique:users'], 'name' => ['required', 'string', 'max:255']],
    );

    if ($validated->fails()) {
        $this->error($validated->errors()->first());

        return 1;
    }

    $password = $this->secret('Admin password (12 to 72 bytes)');
    if (! is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
        $this->error('Password must be between 12 and 72 bytes.');

        return 1;
    }

    $user = new User($validated->validated() + ['password' => $password]);
    $user->is_admin = true;
    $user->save();

    $this->info('Admin account created.');

    return 0;
})->purpose('Create an administrator account');
