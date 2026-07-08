<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use Yajra\DataTables\Facades\DataTables;

class CompanyController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('companies.index', compact('subscriptions'));
    }

    public function fetch(Request $request)
    {
        if ($request->ajax()) {

            $companies = Company::with('subscription')
                ->latest();

            return DataTables::of($companies)

                ->addIndexColumn()

                ->addColumn('subscription_name', function ($row) {
                    return optional($row->subscription)->name;
                })

                ->addColumn('status_badge', function ($row) {

                    return $row->is_active
                        ? '<span class="badge bg-success">نشط</span>'
                        : '<span class="badge bg-danger">غير نشط</span>';
                })

                ->addColumn('actions', function ($row) {

                    return '
                        <button class="btn btn-sm btn-primary editCompany"

                            data-id="'.$row->id.'"

                            data-subscription_id="'.$row->subscription_id.'"

                            data-company_name_ar="'.$row->company_name_ar.'"

                            data-company_name_en="'.$row->company_name_en.'"

                            data-company_code="'.$row->company_code.'"

                            data-commercial_register="'.$row->commercial_register.'"

                            data-tax_number="'.$row->tax_number.'"

                            data-phone="'.$row->phone.'"

                            data-mobile="'.$row->mobile.'"

                            data-email="'.$row->email.'"

                            data-website="'.$row->website.'"

                            data-country="'.$row->country.'"

                            data-state="'.$row->state.'"

                            data-city="'.$row->city.'"

                            data-address="'.$row->address.'"

                            data-subscription_start="'.$row->subscription_start.'"

                            data-subscription_end="'.$row->subscription_end.'"

                            data-is_active="'.$row->is_active.'">

                            تعديل

                        </button>

                        <button class="btn btn-sm btn-danger deleteCompany"

                            data-id="'.$row->id.'">

                            حذف

                        </button>
                    ';
                })

                ->rawColumns([
                    'status_badge',
                    'actions'
                ])

                ->make(true);
        }

        abort(404);
    }

    public function store(StoreCompanyRequest $request)
    {
        $company = Company::create([

            'subscription_id' => $request->subscription_id,

            'company_name_ar' => $request->company_name_ar,
            'company_name_en' => $request->company_name_en,

            'company_code' => $request->company_code,

            'commercial_register' => $request->commercial_register,

            'tax_number' => $request->tax_number,

            'phone' => $request->phone,
            'mobile' => $request->mobile,

            'email' => $request->email,
            'website' => $request->website,

            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,

            'address' => $request->address,

            'subscription_start' => $request->subscription_start,
            'subscription_end' => $request->subscription_end,

            'is_active' => $request->is_active,

            'created_by' => auth()->id(),

        ]);
        $company->setting()->create([]);

        return response()->json([
            'status' => true,
            'message' => 'تم إضافة الشركة بنجاح'
        ]);
    }

    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $company->update($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'تم تعديل الشركة بنجاح'
        ]);
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الشركة بنجاح'
        ]);
    }
}