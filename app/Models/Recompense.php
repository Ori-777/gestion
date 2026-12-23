<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recompense extends Model
{
     public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class);
    }
}
