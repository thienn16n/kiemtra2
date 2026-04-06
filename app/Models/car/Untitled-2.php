<?php

namespace App\Models;
use App\Models\Mf;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Table('cars')]
class Car extends Model
{
    use HasFactory;
    public function mf(): BelongsTo
    {
        return $this->belongsTo(Mf::class,'mf_id', 'id');
    }
}