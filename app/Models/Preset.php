<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Preset extends Model
{
    public const FLAME_LEVELS = ['low', 'medium', 'high'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'name',
        'min_temp',
        'max_temp',
        'target_temp',
        'flame_level',
        'fry_time',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_temp' => 'decimal:2',
            'max_temp' => 'decimal:2',
            'target_temp' => 'decimal:2',
            'fry_time' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function fryLogs(): HasMany
    {
        return $this->hasMany(FryLog::class);
    }
}
