<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['leave_type_id', 'tanggal_mulai', 'tanggal_selesai', 'jumlah_hari', 'alasan', 'status', 'catatan_admin'])]
class LeaveRequest extends Model
{
    protected function casts(): array
    {
        return ['user_id' => 'integer', 'tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }
}