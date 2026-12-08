<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'roll_no',
        'badge',
        'department',
        'group_type',
        'focus',
        'tags',
        'institution',
        'status',
        'sort_order',
    ];

    // Initials auto-generate accessor (e.g. "Abdul Hannan" -> "AH")
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', trim($this->name));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $initials .= strtoupper(substr($w, 0, 1));
        }
        return $initials ?: 'NB';
    }

    // Tags array accessor
    public function getTagListAttribute(): array
    {
        if (empty($this->tags)) {
            return [];
        }
        return array_map('trim', explode(',', $this->tags));
    }
}
