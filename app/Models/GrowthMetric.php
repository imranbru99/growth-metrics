<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrowthMetric extends Model
{
    protected $table = 'growth_metrics';

    protected $fillable = ['metric', 'week_of', 'number', 'note'];

    protected $casts = ['week_of' => 'date', 'number' => 'decimal:2'];
}
