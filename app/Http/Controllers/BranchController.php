<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBranchRequest;
use App\Http\Requests\UpdateBranchRequest;
use Yajra\DataTables\Facades\DataTables;

class BranchController extends Controller
{
    public function index()
    {
        $companies = Company::where('is_active', true)
            ->orderBy('company_name_ar')
            ->get();

        return view('branches.index', compact('companies'));
    }

    public function fetch(Request $request)
    {
        if ($request->ajax()) {

            $branches = Branch::with('company')->latest();

            return DataTables::of($branches)
                ->addIndexColumn()

                ->addColumn('company_name', function ($row) {
                    return optional($row->company)->company_name_ar;
                })

                ->addColumn('main_branch', function ($row) {
                    return $row->is_main
                        ? '<span class="badge bg-primary">رئيسي</span>'
                        : '<span class="badge bg-secondary">فرعي</span>';
                })

                ->addColumn('status_badge', function ($row) {
                    return $row->is_active
                        ? '<span class="badge bg-success">نشط</span>'
                        : '<span class="badge bg-danger">غير نشط</span>';
                })

                ->addColumn('actions', function ($row) {
                    return '
                        <button class="btn btn-sm btn-primary editBranch"
                            data-id="'.$row->id.'"
                            data-company_id="'.$row->company_id.'"
                            data-branch_name_ar="'.$row->branch_name_ar.'"
                            data-branch_name_en="'.$row->branch_name_en.'"
                            data-branch_code="'.$row->branch_code.'"
                            data-commercial_register="'.$row->commercial_register.'"
                            data-tax_number="'.$row->tax_number.'"
                            data-phone="'.$row->phone.'"
                            data-mobile="'.$row->mobile.'"
                            data-email="'.$row->email.'"
                            data-country="'.$row->country.'"
                            data-state="'.$row->state.'"
                            data-city="'.$row->city.'"
                            data-address="'.$row->address.'"
                            data-latitude="'.$row->latitude.'"
                            data-longitude="'.$row->longitude.'"
                            data-is_main="'.$row->is_main.'"
                            data-is_active="'.$row->is_active.'">
                            تعديل  
                        </button>

                        <button class="btn btn-sm btn-danger deleteBranch"
                            data-id="'.$row->id.'">
                            حذف
                        </button>
                    ';
                })

                ->rawColumns(['main_branch', 'status_badge', 'actions'])
                ->make(true);
        }

        abort(404);
    }

    public function store(StoreBranchRequest $request)
    {
        $company = Company::with(['subscription', 'branches'])
            ->findOrFail($request->company_id);

        if (! $company->is_active) {
            return response()->json([
                'message' => 'لا يمكن إضافة فرع لشركة غير نشطة.'
            ], 422);
        }

        if (! $company->subscription || ! $company->subscription->is_active) {
            return response()->json([
                'message' => 'لا يمكن إضافة فرع لأن اشتراك الشركة غير نشط.'
            ], 422);
        }

        if ($company->subscription->branches_count !== null &&
            $company->branches()->count() >= $company->subscription->branches_count) {

            return response()->json([
                'message' => 'تم الوصول إلى الحد الأقصى لعدد الفروع في الاشتراك.'
            ], 422);
        }

        if ($request->is_main) {
            Branch::where('company_id', $request->company_id)
                ->update(['is_main' => false]);
        }

        Branch::create([
            'company_id' => $request->company_id,

            'branch_name_ar' => $request->branch_name_ar,
            'branch_name_en' => $request->branch_name_en,

            'branch_code' => $request->branch_code,

            'commercial_register' => $request->commercial_register,
            'tax_number' => $request->tax_number,

            'phone' => $request->phone,
            'mobile' => $request->mobile,
            'email' => $request->email,

            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'address' => $request->address,

            'latitude' => $request->latitude,
            'longitude' => $request->longitude,

            'is_main' => $request->is_main,
            'is_active' => $request->is_active,

            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'تم إضافة الفرع بنجاح'
        ]);
    }

    public function update(UpdateBranchRequest $request, Branch $branch)
    {
        $company = Company::with('subscription')
            ->findOrFail($request->company_id);

        if (! $company->is_active) {
            return response()->json([
                'message' => 'لا يمكن تعديل الفرع لشركة غير نشطة.'
            ], 422);
        }

        if (! $company->subscription || ! $company->subscription->is_active) {
            return response()->json([
                'message' => 'لا يمكن تعديل الفرع لأن اشتراك الشركة غير نشط.'
            ], 422);
        }

        if ($request->is_main) {
            Branch::where('company_id', $request->company_id)
                ->where('id', '!=', $branch->id)
                ->update(['is_main' => false]);
        }

        $branch->update([
            'company_id' => $request->company_id,

            'branch_name_ar' => $request->branch_name_ar,
            'branch_name_en' => $request->branch_name_en,

            'branch_code' => $request->branch_code,

            'commercial_register' => $request->commercial_register,
            'tax_number' => $request->tax_number,

            'phone' => $request->phone,
            'mobile' => $request->mobile,
            'email' => $request->email,

            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'address' => $request->address,

            'latitude' => $request->latitude,
            'longitude' => $request->longitude,

            'is_main' => $request->is_main,
            'is_active' => $request->is_active,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'تم تعديل الفرع بنجاح'
        ]);
    }

    public function destroy(Branch $branch)
    {
        if ($branch->is_main) {
            return response()->json([
                'message' => 'لا يمكن حذف الفرع الرئيسي.'
            ], 422);
        }

        $branch->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الفرع بنجاح'
        ]);
    }
}