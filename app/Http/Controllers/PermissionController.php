<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class PermissionController extends Controller
{
    public function index()
    {
        return view('permissions.index');
    }

    public function fetch(Request $request)
    {
        if ($request->ajax()) {

            return DataTables::of(Permission::latest())

                ->addIndexColumn()

                ->addColumn('actions', function ($permission) {

                    return '
                        <button class="btn btn-sm btn-primary editPermission"
                            data-id="'.$permission->id.'"
                            data-name="'.$permission->name.'"
                            data-group="'.$permission->group.'">
                            تعديل
                        </button>

                        <button class="btn btn-sm btn-danger deletePermission"
                            data-id="'.$permission->id.'">
                            حذف
                        </button>
                    ';
                })

                ->rawColumns(['actions'])

                ->make(true);
        }

        abort(404);
    }

    public function store(StorePermissionRequest $request)
    {
        Permission::create([
            'name'       => $request->name,
            'group'      => $request->group,
            'guard_name' => 'web',
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم إضافة الصلاحية بنجاح',
        ]);
    }

    public function update(UpdatePermissionRequest $request, Permission $permission)
    {
        $permission->update([
            'name'  => $request->name,
            'group' => $request->group,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'تم تعديل الصلاحية بنجاح',
        ]);
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الصلاحية بنجاح',
        ]);
    }
}