<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use UnexpectedValueException;

class AuthenticateJwt
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        $secret = (string) config('jwt.secret');

        if ($token === null || $secret === '') {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        try {
            $claims = \Firebase\JWT\JWT::decode($token, new Key($secret, 'HS256'));
        } catch (UnexpectedValueException $exception) {
            return response()->json(['message' => 'Token tidak valid atau sudah kedaluwarsa.'], 401);
        }

        if (
            !isset($claims->sub, $claims->iat, $claims->exp, $claims->iss)
            || !is_numeric($claims->sub)
            || !is_numeric($claims->iat)
            || !is_numeric($claims->exp)
            || $claims->iss !== config('app.url')
        ) {
            return response()->json(['message' => 'Token tidak valid.'], 401);
        }

        $user = User::find($claims->sub);
        if ($user === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $request->setUserResolver(static fn (): User => $user);

        return $next($request);
    }
}
