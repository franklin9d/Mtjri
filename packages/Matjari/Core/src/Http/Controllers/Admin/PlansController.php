<?php

namespace Matjari\Core\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\SubscriptionPlan;

class PlansController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::orderBy('sort_order')->get();
        return view('matjari::admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('matjari::admin.plans.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                 => 'required|string|max:255',
            'slug'                 => 'required|string|max:100|unique:matjari_subscription_plans,slug',
            'price'                => 'required|numeric|min:0',
            'period'               => 'required|in:monthly,yearly,lifetime',
            'max_products'         => 'required|integer',
            'max_orders_per_month' => 'required|integer',
            'max_staff'            => 'required|integer',
            'features'             => 'nullable|array',
            'is_active'            => 'boolean',
        ]);
        SubscriptionPlan::create($data);
        return redirect()->route('matjari.admin.plans.index')->with('success', 'تم إنشاء الباقة');
    }

    public function edit(SubscriptionPlan $plan)
    {
        return view('matjari::admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $plan->update($request->all());
        return redirect()->route('matjari.admin.plans.index')->with('success', 'تم تحديث الباقة');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        $plan->delete();
        return back()->with('success', 'تم حذف الباقة');
    }
}
