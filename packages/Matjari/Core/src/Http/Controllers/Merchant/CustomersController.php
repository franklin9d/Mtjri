<?php
namespace Matjari\Core\Http\Controllers\Merchant;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;

class CustomersController extends Controller
{
    public function index(Request $request) { return view('matjari::merchant.' . strtolower(str_replace('Controller', '', 'CustomersController')) . '.index'); }
    public function create() { return view('matjari::merchant.' . strtolower(str_replace('Controller', '', 'CustomersController')) . '.create'); }
    public function store(Request $request) { return back()->with('success', 'تمت الإضافة'); }
    public function show($id) { return view('matjari::merchant.' . strtolower(str_replace('Controller', '', 'CustomersController')) . '.show', compact('id')); }
    public function edit($id) { return view('matjari::merchant.' . strtolower(str_replace('Controller', '', 'CustomersController')) . '.edit', compact('id')); }
    public function update(Request $request, $id) { return back()->with('success', 'تم التحديث'); }
    public function destroy($id) { return back()->with('success', 'تم الحذف'); }
    public function templates() { return view('matjari::merchant.theme.templates'); }
}
