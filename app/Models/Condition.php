<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Condition extends Model
{
    protected $guarded = [];

    public $incrementing = false;

    protected $keyType = 'string';

    public function scopeInProjectScope(Builder $query): void
    {
        $query->whereIn('crop', array_keys(config('cropshield.crops')))->where('kind', 'Disease');
    }

    public function scopeAvailableForScreening(Builder $query): void
    {
        $query->inProjectScope()->where('enabled', true)
            ->whereIn('review_status', ['Reviewed', 'Source checked', 'Pilot reference']);
    }

    protected function casts(): array
    {
        return ['enabled' => 'boolean', 'reviewed_on' => 'date'];
    }
}
