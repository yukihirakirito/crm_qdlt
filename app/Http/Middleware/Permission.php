<?php

namespace App\Http\Middleware;

use App\Models\Dra\QldtPermission;
use App\Models\Dra\RoutePermission;
use App\Models\Dra\T1Permission;
use App\Models\Dra\T1RolePermission;
use App\Models\Fu\User;
use App\Utils\ResponseBuilder;
use Closure;
use Illuminate\Http\Request;

    /**
     * Check permission for accessing
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
/**
 * check permission for accessing
 */
class Permission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return  redirect()->route('login');
        } else {
            $roles = session('roles');
            $permissions = session('permissions');
            $routeName = $request->route()->getName();
            if(session('qldtPermissions')) {
                $qldtPermissions = session('qldtPermissions');
            } else {
                $qldtPermissions = QldtPermission::orderBy('code', 'asc')->get()->toArray();
                session(['qldtPermissions' => $qldtPermissions]);
            }

            if(session('route_permissions')) {
                $routePermission = collect(session('route_permissions'));
            } else {
                $routePermission = RoutePermission::orderBy('permission_code', 'asc')->get()->toArray();
                session(['route_permissions' => $routePermission]);
            }
            $checkRoutePermission = collect($routePermission)->where('route_name', $routeName)->first();
            if(!$checkRoutePermission) {
                return $next($request);
            }
            $permissionCodeByRoute = $checkRoutePermission['permission_code'];
            $permission = collect($qldtPermissions)->where('code', $permissionCodeByRoute)->first();
            if(!$permission) {
                if($request->expectsJson()) {
                    return ResponseBuilder::Fail('Permission denied.', ['permission' => $permissionCodeByRoute], 403);
                }
                return redirect()->route('no_permission', ['url' =>  $request->url(), 'permission' => $permissionCodeByRoute, 'UTF-8']);
            }
            $checkPermission = in_array($permission['code'], $permissions);
            if(!$checkPermission) {
                if($request->expectsJson()) {
                    return ResponseBuilder::Fail('Permission denied.', ['permission' => $permission['code']], 403);
                }
                return redirect()->route('no_permission', ['url' =>  $request->url(), 'permission' => $permission['code'], 'UTF-8']);
            }
            return $next($request);
        }
    }
}
