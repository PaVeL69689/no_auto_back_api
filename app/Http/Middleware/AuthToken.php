<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class AuthToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(
            isset($request->token) && 
            !empty($request->token)
        ){
            try{
                PersonalAccessToken::findToken($request->token)->tokenable;
                return $next($request);
            }
            catch(Exception $e){
                return response('Unauthenticated', 401);
            }            
        }

        return response('Unauthenticated', 401);

    }
}
