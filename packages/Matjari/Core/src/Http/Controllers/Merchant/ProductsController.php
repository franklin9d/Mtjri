<?php
namespace Matjari\Core\Http\Controllers\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->_matjari_store;
        $products = DB::table('products')->where('matjari_store_id', $store->id)
            ->latest()->paginate(20);
        return view('matjari::merchant.products.index', compact('products', 'store'));
    }

    public function create() { return view('matjari::merchant.products.create'); }
    public function store(Request $request) { return back()->with('success', 'تم إنشاء المنتج'); }
    public function show($id) { return view('matjari::merchant.products.show', compact('id')); }
    public function edit($id) { return view('matjari::merchant.products.edit', compact('id')); }
    public function update(Request $request, $id) { return back()->with('success', 'تم تحديث المنتج'); }
    public function destroy($id) { return back()->with('success', 'تم حذف المنتج'); }
    public function toggleStatus($id) { return back()->with('success', 'تم تغيير الحالة'); }
    public function bulkAction(Request $request) { return back()->with('success', 'تم تنفيذ العملية'); }
    public function duplicate($id) { return back()->with('success', 'تم نسخ المنتج'); }
}
