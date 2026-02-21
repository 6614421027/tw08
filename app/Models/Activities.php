<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activities extends Model
{
    use HasFactory;

    protected $table = 'activities';

    protected $fillable = [
        'community_id', // เชื่อมกับ Community
        'name',
        'date',
    ];

    // ความสัมพันธ์กับ Community
    public function community()
    {
        return $this->belongsTo(Communities::class);
    }
}
