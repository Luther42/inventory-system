<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'activity_log_id';

    public function getRouteKeyName()
    {
        return 'activity_log_id';
    }

    protected static function booted() {
        static::creating(function ($log) {
            $log->created_at = now();
        });
    }

    protected $fillable = [
        'user_id', 'action', 'table_name',
        'record_id', 'old_values', 'new_values',
        'ip_address', 'user_agent', 'created_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        // Remove array cast here — we'll handle it manually below
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Manually decode to handle both already-decoded arrays and raw JSON strings
    public function getOldValuesAttribute($value)
    {
        if (is_array($value)) return $value;
        if (is_null($value) || $value === '') return null;
        $decoded = json_decode($value, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }

    public function getNewValuesAttribute($value)
    {
        if (is_array($value)) return $value;
        if (is_null($value) || $value === '') return null;
        $decoded = json_decode($value, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }

    // Always store as JSON string 
    public function setOldValuesAttribute($value)
    {
        $this->attributes['old_values'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setNewValuesAttribute($value)
    {
        $this->attributes['new_values'] = is_array($value) ? json_encode($value) : $value;
    }
}