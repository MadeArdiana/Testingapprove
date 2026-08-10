<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuans';

    protected $fillable = [
        'user_id',
        'direktur_id',
        'status',
        'catatan',
        'approved_direksi_at',
        'direktur_barcode',
    ];

    protected function casts(): array
    {
        return [
            'approved_direksi_at' => 'datetime',
        ];
    }

    public const STATUS_PENDING = 'pending';

    public const STATUS_AWAITING = 'awaiting_direksi';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function direktur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'direktur_id');
    }

    public function atasan(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pengajuan_atasan', 'pengajuan_id', 'atasan_id')
            ->withPivot('approved_at', 'rejected_at', 'barcode', 'created_at', 'updated_at')
            ->withTimestamps()
            ->withCasts(['pivot.approved_at' => 'datetime', 'pivot.rejected_at' => 'datetime']);
    }

    public function subApps(): BelongsToMany
    {
        return $this->belongsToMany(SubApp::class, 'pengajuan_sub_app')->withTimestamps();
    }

    public function semuaAtasanSetuju(): bool
    {
        if ($this->atasan->count() === 0) {
            return false;
        }

        return $this->atasan->contains(fn ($atasan) => $atasan->pivot->approved_at === null) === false;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Atasan',
            self::STATUS_AWAITING => 'Disetujui Semua Atasan, Menunggu Direktur',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
            default => $this->status,
        };
    }
}
