<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'role_name',
        'division_name',
        'action_type',
        'description',
        'old_data',
        'new_data',
        'ip_address',
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function record(string $actionType, string $description, ?array $oldData = null, ?array $newData = null, ?User $actor = null): self
    {
        $user = $actor ?? Auth::user();

        return self::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Sistem / Tamu',
            'role_name' => $user?->formatted_role ?? 'Tamu',
            'division_name' => $user?->division?->name ?? ($user?->isAdminUtama() ? 'Global (Admin Utama)' : '-'),
            'action_type' => $actionType,
            'description' => $description,
            'old_data' => $oldData,
            'new_data' => $newData,
            'ip_address' => Request::ip(),
        ]);
    }
}
