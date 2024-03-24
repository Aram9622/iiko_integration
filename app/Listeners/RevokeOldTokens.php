<?php

namespace App\Listeners;

use App\Models\User;
use Laravel\Passport\Events\AccessTokenCreated;
use Laravel\Passport\Token;
use Laravel\Passport\TokenRepository;
use Laravel\Passport\RefreshTokenRepository;

class RevokeOldTokens
{
    public function __construct()
    {
        //
    }

    public function handle(AccessTokenCreated $event)
    {
        // $event->userId, $event->tokenId, $event->clientId;
        // TODO: https://laracasts.com/discuss/channels/laravel/laravel-passport-how-to-revoke-and-delete-refresh-token
        // https://stackoverflow.com/questions/40758505/laravel-passport-revoke-and-prune-event-listener-is-not-doing-anything
        $accessTokens = Token::query()->where('user_id', $event->userId)->where('revoked', 0)->where('id', '!=', $event->tokenId)->get();

        if(count($accessTokens) >= User::MAX_SEANS) {
            $tokenRepository = app(TokenRepository::class);
            $refreshTokenRepository = app(RefreshTokenRepository::class);
            
            foreach ($accessTokens as $accessToken) {
                $tokenRepository->revokeAccessToken($accessToken->id);
                $refreshTokenRepository->revokeRefreshTokensByAccessTokenId($accessToken->id);
            }
        }
    }
}
