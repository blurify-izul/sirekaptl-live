<?php
namespace App\Helpers;

class GlobalVars
{
    // Legacy callers supply context. ActivityLog writes only once after the response.
    public static function writeLog($accessType, $tableName = null, $fieldName = null, $keyIndex = null)
    {
        request()->attributes->set('audit_hint', [$accessType, $tableName, $keyIndex]);
    }
}
