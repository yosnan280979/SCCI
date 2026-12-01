<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     * Note: We need to authenticate using 'Usuario' field, not the primary key (PWD).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'Usuario' => 'required|string',
            'password' => 'required|string',
        ]);

        Log::info('Login attempt', [
            'usuario' => $credentials['Usuario'],
            'has_password' => !empty($credentials['password'])
        ]);

        // IMPORTANTE: Buscar usuario por campo 'Usuario' ya que la PK es 'PWD'
        $user = \App\Models\User::where('Usuario', $credentials['Usuario'])->first();

        if (!$user) {
            Log::warning('User not found', ['usuario' => $credentials['Usuario']]);
            return back()->withErrors([
                'Usuario' => 'Las credenciales proporcionadas no son válidas.',
            ])->onlyInput('Usuario');
        }

        Log::info('User found', ['usuario' => $user->Usuario]);

        // Bloqueo temporal tras intentos fallidos
        if ($user->locked_until && now()->lessThan(\Carbon\Carbon::parse($user->locked_until))) {
            return back()->withErrors([
                'Usuario' => 'Cuenta bloqueada temporalmente. Intente mas tarde.',
            ])->onlyInput('Usuario');
        }
        // Verificar si el usuario está activo
        if (!$user->Activo) {
            Log::warning('Inactive user attempt', ['usuario' => $credentials['Usuario']]);
            return back()->withErrors([
                'Usuario' => 'Su cuenta está inactiva. Contacte al administrador.',
            ])->onlyInput('Usuario');
        }

        // Verificar la contraseña manualmente
        if (\Illuminate\Support\Facades\Hash::check($credentials['password'], $user->PWD)) {
            $user->failed_login_attempts = 0;
            $user->locked_until = null;
            if (!$user->password_changed_at) {
                $user->password_changed_at = now();
            }
            $user->save();

            $diasCaducidad = (int) \App\Services\SettingsService::get('pwd_expire_days', 90);
            if ($user->password_changed_at && \Carbon\Carbon::parse($user->password_changed_at)->lt(now()->subDays($diasCaducidad))) {
                $request->session()->flash('warning', 'Su contraseña supera los ' . $diasCaducidad . ' días. Actualícela en Mi Perfil.');
            }
            // Si el usuario activó 2FA, exigir código antes de autenticar.
            if (DB::table('user_2fa')->where('user_id', $user->Usuario)->where('enabled', 1)->exists()) {
                $request->session()->put('2fa_pending_user', $user->Usuario);
                $request->session()->regenerate();
                return redirect()->route('avanzado.twofa.verify');
            }

            // Autenticar manualmente al usuario
            Auth::login($user, $request->filled('remember'));
            
            Log::info('Login successful', ['usuario' => $user->Usuario]);
            
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        $user->failed_login_attempts = (int) $user->failed_login_attempts + 1;
        if ($user->failed_login_attempts >= 5) {
            $user->locked_until = now()->addMinutes(15);
            $user->failed_login_attempts = 0;
            \App\Services\SecurityAlertService::notify(
                'Cuenta bloqueada por intentos fallidos',
                'El usuario ' . $user->Usuario . ' acumuló 5 intentos fallidos desde ' . $request->ip(),
                '/auditoria'
            );
        }
        $user->save();
        Log::warning('Invalid password', ['usuario' => $credentials['Usuario']]);
        return back()->withErrors([
            'Usuario' => 'Las credenciales proporcionadas no son válidas.',
        ])->onlyInput('Usuario');
    }

    /**
     * Handle a logout request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}