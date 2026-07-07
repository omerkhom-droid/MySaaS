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
        $permissions = Permission::orderBy('group')
            ->orderBy('name')
            ->get();

        return view('roles.index', compact('permissions'));
    }

    public function fetch(Request $request)
    {
        if ($request->ajax()) {

            $roles = Role::with('permissions')->latest();

            return DataTables::of($roles)

                ->addIndexColumn()

                ->addColumn('permissions_count', function ($role) {
                    return $role->permissions->count();
                })

                ->addColumn('actions', function ($role) {

                    return '
                        <button class="btn btn-sm btn-primary editRole"
                            data-id="'.$role->id.'"
                            data-name="'.$role->name.'">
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
        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web'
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
        $role->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الدور بنجاح'
        ]);
    }
}