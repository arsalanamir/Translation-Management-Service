<?php

namespace App\Console\Commands;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateApiToken extends Command
{
    protected $signature = 'api-token:create {user_id} {name?} {--expires= : Expiration in days}';
    protected $description = 'Create an API token for a user';

    public function handle(): int
    {
        $userId = (int) $this->argument('user_id');
        $name = $this->argument('name') ?? 'cli-token';
        $expires = $this->option('expires');

        $user = User::find($userId);

        if (! $user) {
            $this->error('User not found.');
            return 1;
        }

        $plain = Str::random(60);

        $token = ApiToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $plain),
            'name' => $name,
            'expires_at' => $expires ? now()->addDays((int) $expires) : null,
        ]);

        $this->info('Token created: ' . $plain);

        return 0;
    }
}
