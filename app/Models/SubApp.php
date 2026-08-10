<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubApp extends Model
{
    use HasFactory;

    protected $table = 'sub_apps';

    protected $fillable = [
        'app_id',
        'name',
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }
}
