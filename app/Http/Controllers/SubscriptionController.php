<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SubscriptionController extends Controller
{
    public function index()
    {
        return view('subscriptions.index');
    }

    public function fetch(Request $request)
    {
        if ($request->ajax()) {

            $subscriptions = Subscription::query()->latest();

            return DataTables::of($subscriptions)
                ->addIndexColumn()

                ->addColumn('type_text', function ($subscription) {
                    return match ($subscription->type) {
                        'trial' => 'تجربة',
                        'monthly' => 'شهري',
                        'quarterly' => 'ربع سنوي',
                        'half_yearly' => 'نصف سنوي',
                        'yearly' => 'سنوي',
                        'lifetime' => 'مدى الحياة',
                        default => $subscription->type,
                    };
                })

                ->addColumn('status_badge', function ($subscription) {
                    return $subscription->is_active
                        ? '<span class="badge bg-success">نشط</span>'
                        : '<span class="badge bg-danger">غير نشط</span>';
                })

                ->addColumn('actions', function ($subscription) {
                    return '
                        <button class="btn btn-sm btn-primary editSubscription"
                            data-id="'.$subscription->id.'"
                            data-name="'.$subscription->name.'"
                            data-type="'.$subscription->type.'"
                            data-price="'.$subscription->price.'"
                            data-companies_count="'.$subscription->companies_count.'"
                            data-branches_count="'.$subscription->branches_count.'"
                            data-users_count="'.$subscription->users_count.'"
                            data-is_active="'.$subscription->is_active.'"
                            data-notes="'.$subscription->notes.'">
                            تعديل
                        </button>

                        <button class="btn btn-sm btn-danger deleteSubscription"
                            data-id="'.$subscription->id.'">
                            حذف
                        </button>
                    ';
                })

                ->rawColumns(['status_badge', 'actions'])
                ->make(true);
        }

        abort(404);
    }

    public function store(StoreSubscriptionRequest $request)
    {
        Subscription::create([
            'name' => $request->name,
            'type' => $request->type,
            'price' => $request->price,
            'duration_days' => $this->getDurationDays($request->type),
            'companies_count' => $request->companies_count,
            'branches_count' => $request->branches_count,
            'users_count' => $request->users_count,
            'is_active' => $request->is_active,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'تم إضافة الاشتراك بنجاح',
        ]);
    }

    public function update(UpdateSubscriptionRequest $request, Subscription $subscription)
    {
        $subscription->update([
            'name' => $request->name,
            'type' => $request->type,
            'price' => $request->price,
            'duration_days' => $this->getDurationDays($request->type),
            'companies_count' => $request->companies_count,
            'branches_count' => $request->branches_count,
            'users_count' => $request->users_count,
            'is_active' => $request->is_active,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'تم تعديل الاشتراك بنجاح',
        ]);
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الاشتراك بنجاح',
        ]);
    }

    private function getDurationDays(string $type): ?int
    {
        return match ($type) {
            'trial' => 15,
            'monthly' => 30,
            'quarterly' => 90,
            'half_yearly' => 180,
            'yearly' => 365,
            'lifetime' => null,
            default => 30,
        };
    }
}