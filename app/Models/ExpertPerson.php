<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpertPerson extends Model
{
    protected $table = "expert_person";
    protected $fillable = ["fname", "lname", "description", "community_id"];

        public function community(): BelongsTo
    {
        return $this->belongsTo(Communities::class, 'community_id');
    }
}

