<?php

namespace App\Listeners;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\Events\RefreshTokenCreated;
use Laravel\Passport\Token;
use Laravel\Passport\TokenRepository;
use Laravel\Passport\RefreshTokenRepository;

// TODO: не используется

class PruneOldTokens
{
    public function __construct()
    {
        //
    }

    public function handle(RefreshTokenCreated $event)
    {
        // DB::table('oauth_refresh_tokens')
        //     ->where('id', '<>', $event->refreshTokenId)
        //     ->where('access_token_id', '<>', $event->accessTokenId)
        //     ->update(['revoked' => true]);
    }
}
