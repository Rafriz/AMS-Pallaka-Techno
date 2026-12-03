<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $username = $credentials['username'];
        $password = $credentials['password'];
        $remember = $request->boolean('remember');
        $user = User::query()
            ->where('email', $username)
            ->orWhere('nik', $username)
            ->first();

        if ($user) {
            $storedPassword = $user->getRawOriginal('password');
            $storedAlgorithm = password_get_info($storedPassword)['algoName'];
            $validPassword = $storedAlgorithm === 'bcrypt'
                ? Hash::check($password, $storedPassword)
                : hash_equals($storedPassword, $password);

            if ($validPassword) {
                if ($storedAlgorithm !== 'bcrypt') {
                    $user->forceFill(['password' => Hash::make($password)])->save();
                }

                Auth::login($user, $remember);
                $request->session()->regenerate();

                return redirect()->intended(route('dashboard'));
            }
        }

        throw ValidationException::withMessages([
            'username' => 'Nama pengguna/NIK atau kata sandi tidak cocok.',
        ]);
    }

    public function dashboard(): View
    {
        $letters = \App\Models\Letter::query();
        $incomingCount = (clone $letters)->where('type', 'incoming')->count();
        $outgoingCount = (clone $letters)->where('type', 'outgoing')->count();

        return view('dashboard', [
            'user' => Auth::user(),
            'incomingCount' => $incomingCount,
            'outgoingCount' => $outgoingCount,
            'actionCount' => (clone $letters)->where('status', 'action')->count(),
            'newCount' => (clone $letters)->where('type', 'incoming')->where('status', 'new')->count(),
            'pendingCount' => (clone $letters)->where('type', 'outgoing')->where('status', 'pending')->count(),
            'draftCount' => (clone $letters)->where('status', 'draft')->count(),
            'scheduledCount' => (clone $letters)->where('status', 'scheduled')->count(),
            'verificationCount' => (clone $letters)->where('status', 'verification')->count(),
            'recentLetters' => (clone $letters)->latest('document_date')->latest('id')->limit(8)->get(),
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
