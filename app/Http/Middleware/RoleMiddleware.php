<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->guest(route($request->is('admin/*') ? 'admin.login' : 'login'));
        }
        if (auth()->user()->role !== $role) {
            abort(403, __('You do not have access to this page.'));
        }
        return $next($request);
    }
}