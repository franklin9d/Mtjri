<?php
namespace Matjari\Core\Http\Controllers\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Matjari\Core\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function showLogin() { return view('matjari::merchant.auth.login'); }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            return redirect()->intended(route('matjari.merchant.dashboard'));
        }
        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة']);
    }

    public function showRegister() { return view('matjari::merchant.auth.register'); }
    public function register(Request $request) { return redirect()->route('matjari.merchant.register'); }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('matjari.merchant.login');
    }

    public function showForgotPassword() { return view('matjari::merchant.auth.forgot-password'); }
    public function sendResetLink(Request $request) { return back()->with('status', 'تم إرسال رابط الاستعادة'); }
}
