<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class EnsureAdmin {
    public function handle(Request $request, Closure $next): Response {
        if (!$request->user() || (string)$request->user()->usertype !== '1' || !$request->user()->is_active) {
            abort(403, 'Administrator access required.');
        }
        return $next($request);
    }
}
