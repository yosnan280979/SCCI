<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\NomencladorTiposUsuarios as UserType;
use App\Models\Area;
use App\Models\Specialist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function index()
    {
        $user = auth()->user();
        $userTypes = UserType::all();
        $areas = Area::all();
        $specialists = Specialist::all();
        $prefs = \App\Models\UserNotificationPref::where('user_id', $user->Usuario)->get()->keyBy('evento');
        
        return view('profile.index', compact('user', 'userTypes', 'areas', 'specialists', 'prefs'));
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function edit()
    {
        $user = auth()->user();
        $userTypes = UserType::all();
        $areas = Area::all();
        $specialists = Specialist::all();
        
        return view('profile.edit', compact('user', 'userTypes', 'areas', 'specialists'));
    }

    /**
     * Update the user's profile.
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'Usuario' => [
                'required',
                Rule::unique('Nomenclador Usuarios')->ignore($user->Usuario, 'Usuario'),
                'max:50'
            ],
            'PWD' => ['nullable', 'string',
                'min:' . \App\Services\SettingsService::get('pwd_min_length', 8),
                function ($attr, $value, $fail) {
                    if (\App\Services\SettingsService::get('pwd_require_upper', 1) && !preg_match('/[A-ZÁÉÍÓÚÑ]/u', $value)) {
                        $fail('La contraseña debe incluir al menos una mayúscula.');
                    }
                    if (\App\Services\SettingsService::get('pwd_require_digit', 1) && !preg_match('/\d/', $value)) {
                        $fail('La contraseña debe incluir al menos un número.');
                    }
                    if (\App\Services\SettingsService::get('pwd_require_symbol', 0) && !preg_match('/[^A-Za-z0-9]/', $value)) {
                        $fail('La contraseña debe incluir un símbolo.');
                    }
                }],
            'current_password' => 'required_with:PWD',
            'Id Tipo Usuario' => 'required|exists:Nomenclador Tipos Usuarios,Id Tipo Usuario',
            'Id Area' => 'nullable|exists:Nomenclador Areas,Id Area',
            'Id Especialista' => 'nullable|exists:Nomenclador Especialistas,Id Especialista',
            'Nombre completo' => 'required|max:100',
            'Activo' => 'boolean',
        ]);

        // Verificar contraseña actual si se proporciona una nueva
        if ($request->filled('PWD')) {
            if (!Hash::check($request->current_password, $user->PWD)) {
                return back()->withErrors(['current_password' => 'La contraseña actual es incorrecta.'])
                    ->withInput();
            }
            $historial = \Illuminate\Support\Facades\DB::table('password_history')
                ->where('user_id', $user->Usuario)->orderByDesc('id')
                ->limit((int) \App\Services\SettingsService::get('pwd_history_count', 5))
                ->pluck('PWD');
            foreach ($historial as $hashAnterior) {
                if (Hash::check($validated['PWD'], $hashAnterior)) {
                    return back()->withErrors(['PWD' => 'No puedes repetir una contraseña reciente.'])
                        ->withInput();
                }
            }
            $validated['PWD'] = Hash::make($validated['PWD']);
            $validated['password_changed_at'] = now();
            \Illuminate\Support\Facades\DB::table('password_history')->insert([
                'user_id' => $user->Usuario, 'PWD' => $validated['PWD'],
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $limite = (int) \App\Services\SettingsService::get('pwd_history_count', 5);
            $ids = \Illuminate\Support\Facades\DB::table('password_history')
                ->where('user_id', $user->Usuario)->orderByDesc('id')->skip($limite)->pluck('id');
            if ($ids->count()) \Illuminate\Support\Facades\DB::table('password_history')->whereIn('id', $ids)->delete();
        } else {
            unset($validated['PWD']);
        }

        unset($validated['current_password']);
        
        $user->update($validated);

        return redirect()->route('profile.index')
            ->with('success', 'Perfil actualizado exitosamente.');
    }

    /**
     * Display the user's profile (show).
     */
    public function show()
    {
        $user = auth()->user();
        
        return view('profile.show', compact('user'));
    }
}