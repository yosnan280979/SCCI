<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $q = Audit::query();
        if ($request->filled('usuario')) {
            $q->where('usuario', 'like', '%' . $request->usuario . '%');
        }
        if ($request->filled('action')) {
            $q->where('action', $request->action);
        }
        if ($request->filled('modelo')) {
            $q->where('model_type', 'like', '%' . $request->modelo . '%');
        }
        if ($request->filled('desde')) {
            $q->whereDate('created_at', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $q->whereDate('created_at', '<=', $request->hasta);
        }
        $audits = $q->latest()->paginate(40)->withQueryString();
        return view('auditoria.index', compact('audits'));
    }
}
