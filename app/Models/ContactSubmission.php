<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'water_source',
        'testing_required',
        'urgent',
        'additional_info',
        'contact_method',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'testing_required' => 'array',
        'urgent' => 'boolean',
    ];

    public function getTestingRequiredDisplayAttribute()
    {
        if (!$this->testing_required) {
            return 'None specified';
        }

        $labels = [
            'microbiological' => 'Microbiological',
            'chemical' => 'Chemical',
            'physical' => 'Physical',
            'full_analysis' => 'Full Analysis',
        ];

        return collect($this->testing_required)
            ->map(fn($type) => $labels[$type] ?? $type)
            ->join(', ');
    }

    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'new' => 'warning',
            'contacted' => 'info',
            'in_progress' => 'primary',
            'completed' => 'success',
            default => 'secondary',
        };
    }
}
