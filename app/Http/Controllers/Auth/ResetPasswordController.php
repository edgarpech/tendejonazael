<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SecurityLog;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * Define la nueva contraseña a partir del enlace enviado por correo.
 */
class ResetPasswordController extends Controller
{
    /**
     * Muestra el formulario para escribir la nueva contraseña.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $token
     * @return \Illuminate\View\View
     */
    public function showForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Valida el enlace y guarda la nueva contraseña.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Escribe la nueva contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $credentials = $request->only('email', 'password', 'password_confirmation', 'token');

        $status = Password::reset($credentials + ['is_active' => 1], function (User $user, string $password) {
            $user->forceFill([
                'password' => $password,
                'remember_token' => Str::random(60),
            ])->save();

            $user->resetLoginAttempts();

            // Cierra las sesiones abiertas de esta cuenta.
            if (config('session.driver') === 'database') {
                DB::table(config('session.table'))->where('user_id', $user->getAuthIdentifier())->delete();
            }

            SecurityLog::log('password_reset', $user->id_user, 'Password reset via email link for ' . $user->email);

            event(new PasswordReset($user));
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'El enlace no es válido o ya venció. Solicita uno nuevo.',
            ]);
        }

        return redirect()->route('login')->with('status', 'Tu contraseña se actualizó. Ya puedes iniciar sesión.');
    }
}
