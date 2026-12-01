<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $connection = 'mysql_audit';
    protected $table = 'scci_audit_log';
    public $timestamps = false;
    protected $guarded = [];

    protected static function booted(): void
    {
        static::updating(function () { return false; });
        static::deleting(function () { return false; });
    }
}
