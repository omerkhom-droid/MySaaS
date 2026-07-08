<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{

    public function index()
    {
        $companies = Company::where('is_active', true)
            ->orderBy('company_name_ar')
            ->get();

        $currentRoleLevel = optional(auth()->user()->roles()->orderBy('level')->first())->level ?? 99;

        $roles = Role::where('level', '>', $currentRoleLevel)
            ->orderBy('level')
            ->get();

        return view('users.index', compact('companies', 'roles'));
    }

    public function fetch(Request $request)
    {
        if ($request->ajax()) {

            $currentUser = auth()->user();

            $currentRoleLevel = $currentUser->roles()
                ->min('level') ?? 99;

            $users = User::with(['company', 'branch', 'roles'])
                ->where('users.id', '!=', $currentUser->id)
                ->whereHas('roles', function ($query) use ($currentRoleLevel) {
                    $query->where('roles.level', '>', $currentRoleLevel);
                })
                ->latest('users.id');

            return DataTables::of($users)

                ->addIndexColumn()

                ->addColumn('company_name', function ($row) {
                    return optional($row->company)->company_name_ar;
                })

                ->addColumn('branch_name', function ($row) {
                    return optional($row->branch)->branch_name_ar;
                })

                ->addColumn('role_name', function ($row) {
                    return $row->roles->pluck('name')->implode(', ');
                })

                ->addColumn('status_badge', function ($row) {
                    return $row->is_active
                        ? '<span class="badge bg-success">نشط</span>'
                        : '<span class="badge bg-danger">غير نشط</span>';
                })

                ->addColumn('actions', function ($row) {
                    $actions = '';

                    if (auth()->user()->can('تعديل مستخدم')) {
                        $actions .= '
                            <button class="btn btn-sm btn-primary editUser"
                                data-id="'.$row->id.'"
                                data-company_id="'.$row->company_id.'"
                                data-branch_id="'.$row->branch_id.'"
                                data-name="'.$row->name.'"
                                data-email="'.$row->email.'"
                                data-role="'.$row->roles->pluck('name')->first().'"
                                data-is_active="'.$row->is_active.'">
                                تعديل
                            </button>
                        ';
                    }

                    if (auth()->user()->can('حذف مستخدم')) {
                        $actions .= '
                            <button class="btn btn-sm btn-danger deleteUser"
                                data-id="'.$row->id.'">
                                حذف
                            </button>
                        ';
                    }

                    return $actions;
                })

                ->rawColumns(['status_badge', 'actions'])
                ->make(true);
        }

        abort(404);
    }

    public function store(StoreUserRequest $request)
    {
        $company = Company::with('subscription')->findOrFail($request->company_id);

        if (! $company->is_active) {
            return response()->json([
                'message' => 'لا يمكن إضافة مستخدم لشركة غير نشطة.'
            ], 422);
        }

        if (! $company->subscription || ! $company->subscription->is_active) {
            return response()->json([
                'message' => 'لا يمكن إضافة مستخدم لأن اشتراك الشركة غير نشط.'
            ], 422);
        }

        if ($company->subscription->users_count !== null &&
            $company->users()->count() >= $company->subscription->users_count) {

            return response()->json([
                'message' => 'تم الوصول إلى الحد الأقصى لعدد المستخدمين في الاشتراك.'
            ], 422);
        }

        $branch = Branch::where('id', $request->branch_id)
            ->where('company_id', $request->company_id)
            ->first();

        if (! $branch) {
            return response()->json([
                'message' => 'الفرع المحدد لا يتبع الشركة المحددة.'
            ], 422);
        }

        if (! $branch->is_active) {
            return response()->json([
                'message' => 'لا يمكن إضافة مستخدم إلى فرع غير نشط.'
            ], 422);
        }

        $user = User::create([
            'company_id' => $request->company_id,
            'branch_id' => $request->branch_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => $request->is_active,
        ]);

        $user->syncRoles([$request->role]);

        return response()->json([
            'status' => true,
            'message' => 'تم إضافة المستخدم بنجاح'
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $company = Company::with('subscription')->findOrFail($request->company_id);

        if (! $company->is_active) {
            return response()->json([
                'message' => 'لا يمكن تعديل المستخدم لشركة غير نشطة.'
            ], 422);
        }

        $branch = Branch::where('id', $request->branch_id)
            ->where('company_id', $request->company_id)
            ->first();

        if (! $branch) {
            return response()->json([
                'message' => 'الفرع المحدد لا يتبع الشركة المحددة.'
            ], 422);
        }

        $user->update([
            'company_id' => $request->company_id,
            'branch_id' => $request->branch_id,
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->is_active,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        $user->syncRoles([$request->role]);

        return response()->json([
            'status' => true,
            'message' => 'تم تعديل المستخدم بنجاح'
        ]);
    }

    public function getBranches(Company $company)
    {
        $branches = $company->branches()
            ->where('is_active', true)
            ->orderBy('branch_name_ar')
            ->get(['id', 'branch_name_ar']);

        return response()->json($branches);
    }
    
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return response()->json([
                'message' => 'لا يمكنك حذف المستخدم الحالي.'
            ], 422);
        }

        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف المستخدم بنجاح'
        ]);
    }
}