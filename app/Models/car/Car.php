<?php

namespace App\Models;
use App\Models\Mf;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // Ensure Model is imported

#[Table('cars')]
class Car extends Model
{
    protected $fillable = ['description', 'model', 'produced_on', 'image', 'mf_id'];
    use HasFactory;
    public function mf(): BelongsTo
    {
        return $this->belongsTo(Mf::class,'mf_id', 'id');
    }
}