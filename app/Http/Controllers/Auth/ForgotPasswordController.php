<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/**
 * Controlador de recuperación de contraseña.
 *
 * Envía por correo un enlace temporal para restablecerla. La contraseña
 * actual no cambia hasta que la persona usa ese enlace.
 */
class ForgotPasswordController extends Controller
{
    /**
     * Muestra el formulario de recuperación de contraseña.
     *
     * @return \Illuminate\View\View
     */
    public function showForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Envía el enlace de restablecimiento.
     * Responde con mensaje genérico para no revelar si el email existe.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $key = 'forgot-password:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Demasiados intentos. Intenta de nuevo en {$seconds} segundos.",
            ]);
        }

        RateLimiter::hit($key, 300);

        try {
            Password::sendResetLink([
                'email' => $request->input('email'),
                'is_active' => 1,
            ]);
        } catch (Throwable $e) {
            // Un fallo de correo no debe revelar que la cuenta existe.
            report($e);
        }

        return back()->with('status', 'Si el correo existe en nuestro sistema, recibirás un enlace para restablecer tu contraseña.');
    }
}
