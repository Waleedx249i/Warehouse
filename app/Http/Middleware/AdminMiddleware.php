<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    // التأكد من أن المستخدم مسجل دخول وأنه أدمن
    if (auth()->check() && auth()->user()->role === 'admin') {
        return $next($request);
    }

    // إذا لم يكن أدمن، يتم توجيهه للرئيسية مع رسالة خطأ
    return redirect('/')->with('error', 'عذراً، ليس لديك صلاحية الوصول لهذه الصفحة.');
}
}
