<?php

namespace App\Http\Middleware;

use App\Models\ReloadSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MarkReloadOnWrite
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->isWrite($request) && $this->responseWasSuccessful($request, $response)) {
            ReloadSetting::trigger();
        }

        return $response;
    }

    private function isWrite(Request $request): bool
    {
        return ! $request->isMethod('GET')
            && ! $request->isMethod('HEAD')
            && ! $request->isMethod('OPTIONS');
    }

    private function responseWasSuccessful(Request $request, Response $response): bool
    {
        if ($response->getStatusCode() >= 400) {
            return false;
        }

        return ! $request->session()->has('errors');
    }
}
