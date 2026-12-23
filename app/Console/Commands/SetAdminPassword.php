<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('admin:password {email : Email address of the admin account}')]
#[Description('Set a new password for an admin account and sign it out everywhere')]
class SetAdminPassword extends Command
{
    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error('No admin account uses that email address.');

            return self::FAILURE;
        }

        $this->line('Use at least 12 characters, with letters and numbers. Nothing appears on screen while you type.');

        $password = $this->askForPassword();

        if ($password === null) {
            $this->error('The password was NOT changed. Run the command again to retry.');

            return self::FAILURE;
        }

        $user->update(['password' => $password]);
        ActivityLogger::log('reset_password', $user, "Password reset from the command line for {$user->email}");
        $this->info("Password changed for {$user->email}. Any open sessions have been signed out.");

        return self::SUCCESS;
    }

    private function askForPassword(): ?string
    {
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $validator = Validator::make([
                'password' => $this->secret('New password'),
                'password_confirmation' => $this->secret('Type it again'),
            ], ['password' => ['required', 'confirmed', Password::defaults()]]);

            if ($validator->passes()) {
                return $validator->validated()['password'];
            }

            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }
        }

        return null;
    }
}
