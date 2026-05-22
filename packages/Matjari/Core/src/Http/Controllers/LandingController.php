<?php

namespace Matjari\Core\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Matjari\Core\Models\Store;
use Matjari\Core\Models\SubscriptionPlan;

class LandingController extends Controller
{
    /**
     * الصفحة الرئيسية للمنصة
     */
    public function index()
    {
        $featuredStores = Store::active()
            ->where('is_verified', true)
            ->latest()
            ->take(8)
            ->get();

        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->get();

        $stats = [
            'total_stores'   => Store::active()->count(),
            'total_products' => DB::table('products')->count(),
            'total_orders'   => DB::table('orders')->count(),
            'governorates'   => 18,
        ];

        return view('matjari::landing.index', compact('featuredStores', 'plans', 'stats'));
    }

    public function about()
    {
        return view('matjari::landing.about');
    }

    public function pricing()
    {
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->get();
        return view('matjari::landing.pricing', compact('plans'));
    }

    public function features()
    {
        return view('matjari::landing.features');
    }

    public function contact()
    {
        return view('matjari::landing.contact');
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // TODO: حفظ في قاعدة البيانات + إرسال بريد
        return redirect()->back()->with('success', 'تم استلام رسالتك، سنتواصل معك قريباً!');
    }

    public function registerForm()
    {
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('sort_order')->get();
        return view('matjari::landing.register-merchant', compact('plans'));
    }

    public function registerSubmit(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'phone'            => 'required|string|max:20',
            'password'         => 'required|string|min:8|confirmed',
            'store_name'       => 'required|string|max:255',
            'store_slug'       => 'nullable|string|max:100|unique:matjari_stores,slug',
            'whatsapp_number'  => 'required|string|max:20',
            'governorate_id'   => 'required|exists:matjari_governorates,id',
            'plan_id'          => 'nullable|exists:matjari_subscription_plans,id',
            'template_key'     => 'nullable|string|max:50',
            'terms_accepted'   => 'required|accepted',
        ]);

        DB::beginTransaction();
        try {
            // إنشاء مستخدم
            $userId = DB::table('users')->insertGetId([
                'name'       => $data['name'],
                'email'      => $data['email'],
                'phone'      => $data['phone'],
                'password'   => Hash::make($data['password']),
                'role_id'    => 2, // assume merchant role
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // الباقة الافتراضية (المجانية)
            $planId = $data['plan_id'] ?? SubscriptionPlan::where('slug', 'free')->value('id');

            // إنشاء المتجر
            $slug = $data['store_slug'] ?? Store::generateUniqueSlug($data['store_name']);
            $store = Store::create([
                'owner_id'         => $userId,
                'name'             => $data['store_name'],
                'slug'             => $slug,
                'whatsapp_number'  => $data['whatsapp_number'],
                'governorate_id'   => $data['governorate_id'],
                'plan_id'          => $planId,
                'template_key'     => $data['template_key'] ?? 'classic',
                'primary_color'    => config('matjari.colors.primary'),
                'secondary_color'  => config('matjari.colors.secondary'),
                'status'           => 'pending',
                'is_verified'      => false,
            ]);

            DB::commit();

            return redirect()->route('matjari.merchant.login')
                ->with('success', 'تم تسجيل متجرك بنجاح! سيتم مراجعته من قبل الإدارة قريباً.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'حدث خطأ: ' . $e->getMessage()]);
        }
    }

    public function storesIndex(Request $request)
    {
        $query = Store::active()->with(['governorate', 'plan']);

        if ($request->filled('governorate')) {
            $query->where('governorate_id', $request->governorate);
        }

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $stores = $query->paginate(24);

        return view('matjari::landing.stores', compact('stores'));
    }
}
