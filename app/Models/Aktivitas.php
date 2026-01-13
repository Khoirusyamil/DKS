<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Aktivitas extends Model
{
    protected $fillable = [
        'aksi',
        'actor_name',
    ];

    /**
     * Relasi ke user (pivot aktivitas_user)
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'aktivitas_user')
            ->withPivot(['is_read', 'read_at'])
            ->withTimestamps();
    }
}
