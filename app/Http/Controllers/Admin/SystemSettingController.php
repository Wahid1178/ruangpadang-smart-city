<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::all()->groupBy('group');

        return view('admin.sistem.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'nullable|string',
            'settings.*.group' => 'nullable|string',
        ]);

        foreach ($data['settings'] as $row) {
            SystemSetting::set($row['key'], $row['value'], $row['group'] ?? 'general');
        }

        AuditLog::record('update_system_settings', 'Pengaturan Sistem', 'Memperbarui pengaturan sistem');

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    public function auditLog(Request $request)
    {
        $logs = AuditLog::with('user')
            ->when($request->module, fn ($q) => $q->where('module', $request->module))
            ->when($request->from, fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->latest()
            ->paginate(25);

        return view('admin.sistem.audit', compact('logs'));
    }
}
