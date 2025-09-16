<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;


class Tasks extends Model
{

    use HasFactory;
    protected $fillable = [
        "project_id",
        "title",
        "is_completed"
    ];

    public function project():BelongTo{
        return $this->belongsTo(Projects::class);
    }

}
