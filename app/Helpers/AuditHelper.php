<?php

namespace App\Helpers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditHelper
{
    public static function log($action, $module, $record_id = null, $description = null)
    {
        if (Auth::check()) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'role' => Auth::user()->role,
                'action' => $action,
                'module' => $module,
                'record_id' => $record_id,
                'description' => $description,
                'ip_address' => Request::ip(),
            ]);
        }
    }
}