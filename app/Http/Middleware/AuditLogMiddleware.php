<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;

class AuditLogMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            AuditLog::create([
                'user_name' => auth()->user()?->name ?? 'Guest',
                'action' => $request->method() . ' ' . $request->path(),
                'ip_address' => $request->ip(),
                'details' => [
                    'url' => $request->fullUrl(),
                    'status_code' => $response->getStatusCode(),
                ],
            ]);
        }

        return $response;
    }
}
