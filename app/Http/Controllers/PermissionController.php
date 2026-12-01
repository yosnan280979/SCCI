<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Module;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:edit,usuarios');
    }

    public function index()
    {
        $areas = Area::orderBy('Area')->get();
        $modules = Module::orderBy('order')->get();
        
        $permissions = Permission::with(['area', 'module'])
            ->get()
            ->groupBy('id_area');
        
        return view('permissions.index', compact('areas', 'modules', 'permissions'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'permissions' => 'required|array',
            'permissions.*.area_id' => 'required',
            'permissions.*.module_id' => 'required',
        ]);

        foreach ($request->permissions as $permissionData) {
            $areaId = $permissionData['area_id'];
            $moduleId = $permissionData['module_id'];
            $payload = [
                'view' => !empty($permissionData['view']),
                'create_p' => !empty($permissionData['create']),
                'edit' => !empty($permissionData['edit']),
                'delete_p' => !empty($permissionData['delete']),
            ];
            $old = Permission::where('id_area', $areaId)->where('id_module', $moduleId)->first();
            Permission::updateOrCreate(['id_area' => $areaId, 'id_module' => $moduleId], $payload);
            try { \App\Services\AuditService::log('rbac_permission_update','permission',$areaId.'-'.$moduleId,$old? $old->toArray():null,$payload); } catch (\Throwable $e) {}
        }

        return redirect()->route('permissions.index')
            ->with('success', 'Permisos actualizados correctamente');
    }

    public function resetArea($areaId)
    {
        $area = Area::findOrFail($areaId);
        
        // Resetear todos los permisos del área a false
        Permission::where('id_area', $areaId)->update([
            'view' => false,
            'create_p' => false,
            'edit' => false,
            'delete_p' => false,
        ]);

        return redirect()->route('permissions.index')
            ->with('success', "Permisos del área {$area->Area} reseteados");
    }

    public function copyFromArea(Request $request)
    {
        $request->validate([
            'source_area_id' => 'required',
            'target_area_ids' => 'required|array',
            'target_area_ids.*' => 'required',
        ]);

        $sourcePermissions = Permission::where('id_area', $request->source_area_id)->get();
        
        foreach ($request->target_area_ids as $targetAreaId) {
            foreach ($sourcePermissions as $sourcePermission) {
                Permission::updateOrCreate(
                    [
                        'id_area' => $targetAreaId,
                        'id_module' => $sourcePermission->id_module,
                    ],
                    [
                        'view' => $sourcePermission->view,
                        'create_p' => $sourcePermission->create_p,
                        'edit' => $sourcePermission->edit,
                        'delete_p' => $sourcePermission->delete_p,
                    ]
                );
            }
        }

        return redirect()->route('permissions.index')
            ->with('success', 'Permisos copiados correctamente');
    }
}