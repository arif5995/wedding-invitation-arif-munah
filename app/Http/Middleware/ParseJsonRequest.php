<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ParseJsonRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('ParseJsonRequest middleware called', [
            'isJson' => $request->isJson(),
            'contentType' => $request->header('Content-Type'),
            'content' => $request->getContent(),
        ]);

        if ($request->isJson() && $request->getContent()) {
            $data = json_decode($request->getContent(), true);
            Log::info('Parsed JSON data', ['data' => $data]);
            if (is_array($data)) {
                $request->replace($data);
            }
        }

        return $next($request);
    }
}