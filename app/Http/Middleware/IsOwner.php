<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'owner') {
            abort(403, 'الصفحة دي للملاك بس.');
        }

        // دور مالك من غير سجل مالك مربوط: رسالة واضحة بدل خطأ
        if (!$user->owner) {
            abort(403, 'حسابك لسه مش مربوط بسجل مالك. كلم إدارة سكني تربط حسابك ببياناتك، وبعدها هتقدر تدير شققك من هنا.');
        }

        return $next($request);
    }
}
