<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class App extends Model
{
    use HasFactory;

    protected $table = 'apps';

    protected $fillable = [
        'name',
        'description',
    ];

    public function subApps(): HasMany
    {
        return $this->hasMany(SubApp::class);
    }
}
