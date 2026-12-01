<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\MenuCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserPermissionController extends Controller
{
    private function authorizeAdmin(): void
    {
        $u = auth()->user();
        $type = $u->userType?->{'Id Tipo Usuario'} ?? 3;
        $area = $u->area?->Area ?? null;
        if ($type != 1 && $area !== 'Informatica') abort(403, 'Solo administradores pueden gestionar permisos.');
    }

    public function edit(User $user)
    {
        $this->authorizeAdmin();
        $rows = DB::table('user_menu_permissions')->where('usuario', $user->Usuario)->pluck('allowed', 'menu_key')->toArray();
        $catalog = MenuCatalog::GROUPS;
        return view('users.permissions', compact('user', 'rows', 'catalog'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeAdmin();
        $allowed = $request->input('menus', []);
        DB::table('user_menu_permissions')->where('usuario', $user->Usuario)->delete();
        $now = now();
        foreach (array_keys(MenuCatalog::allKeys()) as $key) {
            DB::table('user_menu_permissions')->insert([
                'usuario' => $user->Usuario,
                'menu_key' => $key,
                'allowed' => in_array($key, $allowed, true) ? 1 : 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        return redirect()->route('usuarios.permissions.edit', $user)
            ->with('success', 'Permisos actualizados para ' . $user->Usuario);
    }
}
