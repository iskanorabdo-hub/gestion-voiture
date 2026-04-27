// app/Http/Middleware/AdminMiddleware.php
<?php



use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Accès non autorisé. Zone réservée aux administrateurs.');
        }

        return $next($request);
    }
}