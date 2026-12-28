<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SaveAllOrNothing
{
    /**
     * Undo everything a request stored when it fails halfway, so "nothing was saved" is always true.
     * By the time the response is back here, an error has already become a page or a redirect that carries it.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethodSafe()) {
            return $next($request);
        }

        DB::beginTransaction();
        $response = $next($request);

        if (($response->exception ?? null) === null) {
            DB::commit();
        } else {
            DB::rollBack();
        }

        return $response;
    }
}
