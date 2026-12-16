<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = ($id = $request->session()->get('admin_id')) ? Admin::find($id) : null;

        if (! $admin) {
            $request->session()->forget('admin_id');

            return redirect()->route('admin.login')->withErrors([
                'password' => 'Silakan masuk sebagai staf kelurahan terlebih dahulu.',
            ]);
        }

        $request->attributes->set('admin', $admin);

        return $next($request);
    }
}
