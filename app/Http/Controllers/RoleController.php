<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function index()
    {
        $currentRoleLevel = auth()->user()->roles()
            ->min('level') ?? 99;

        $permissions = Permission::orderBy('group')
            ->orderBy('name')
            ->get();

        $roles = Role::where('level', '>', $currentRoleLevel)
            ->orderBy('level')
            ->get();

        return view('roles.index', compact('permissions', 'roles'));
    }

    public function fetch(Request $request)
    {
        if ($request->ajax()) {

            $currentRoleLevel = auth()->user()->roles()->min('level') ?? 99;

            $roles = Role::with('permissions')
                ->where('level', '>', $currentRoleLevel)
                ->orderBy('level');

            return DataTables::of($roles)
                ->addIndexColumn()

                ->addColumn('permissions_count', function ($role) {
                    return $role->permissions->count();
                })

                ->addColumn('actions', function ($role) {
                    return '
                        <button class="btn btn-sm btn-primary editRole"
                            data-id="'.$role->id.'"
                            data-name="'.$role->name.'"
                            data-level="'.$role->level.'">
                            تعديل
                        </button>

                        <button class="btn btn-sm btn-danger deleteRole"
                            data-id="'.$role->id.'">
                            حذف
                        </button>
                    ';
                })

                ->rawColumns(['actions'])
                ->make(true);
        }

        abort(404);
    }

    public function store(StoreRoleRequest $request)
    {

        $currentLevel = auth()->user()->roles()->min('level');

        $role = Role::create([
            'name' => $request->name,
            'level' => $currentLevel + 1,
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($request->permissions ?? []);

        return response()->json([
            'status' => true,
            'message' => 'تم إضافة الدور بنجاح'
        ]);
    }

    public function edit(Role $role)
    {
        return response()->json([
            'role' => $role,
            'permissions' => $role->permissions->pluck('name')
        ]);
    }
    
    public function update(UpdateRoleRequest $request, Role $role)
    {
        $currentRoleLevel = auth()->user()->roles()->min('level') ?? 99;

        if ($role->level <= $currentRoleLevel) {
            return response()->json([
                'message' => 'لا تملك صلاحية تعديل أو حذف هذا الدور.'
            ], 422);
        }

        $role->update([
            'name' => $request->name
        ]);

        $role->syncPermissions($request->permissions ?? []);

        return response()->json([
            'status' => true,
            'message' => 'تم تعديل الدور بنجاح'
        ]);
    }

    public function destroy(Role $role)
    {

        $currentRoleLevel = auth()->user()->roles()->min('level') ?? 99;

        if ($role->level <= $currentRoleLevel) {
            return response()->json([
                'status' => false,
                'message' => 'لا تملك صلاحية تعديل أو حذف هذا الدور.'
            ], 422);
        }

        if ($role->users()->count() > 0) {

            return response()->json([
                'status' => false,
                'message' => 'لا يمكن حذف الدور لأنه مرتبط بمستخدمين.'
            ], 422);

        }
        
        if ($role->level == 1) {

            return response()->json([
                'status' => false,
                'message' => 'لا يمكن حذف الدور الرئيسي للنظام.'
            ], 422);

        }

        $role->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الدور بنجاح'
        ]);
    }
}