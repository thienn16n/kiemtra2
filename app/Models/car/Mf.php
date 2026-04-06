<?php

namespace App\Models;

use App\Models\Car;
use Illuminate\Database\Eloquent\Model; // Thêm dòng này
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('mfs')]
class Mf extends Model
{
    use HasFactory;
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class,'mf_id', 'id');
    }
}
