<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Attributes\Fillable;

 #[Fillable(['examinateur_id', 'collaborateur_id', 'note'])]
class Evaluation extends Model
{
     public function examinateur(): BelongsTo
    {
        return $this->belongsTo(Examinateur::class);
    }

    public function collaborateur(): BelongsTo
    {
        return $this->belongsTo(Collaborateur::class);
    }

    public function recompense(): HasOne
    {
        return $this->hasOne(Recompense::class);
    }
}
