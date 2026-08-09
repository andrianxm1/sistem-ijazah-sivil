<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiLog extends Model
{
    use HasFactory;

    protected $table = 'verifikasi_logs';

    protected $fillable = [
        'nina', 'query_type', 'ip_address', 'user_agent',
        'sivil_valid', 'sivil_status', 'sivil_data',
        'blockchain_valid', 'token_id', 'owner_address',
        'is_non_transferable', 'blockchain_data',
        'dual_verified',
    ];

    protected function casts(): array
    {
        return [
            'sivil_valid' => 'boolean',
            'blockchain_valid' => 'boolean',
            'is_non_transferable' => 'boolean',
            'dual_verified' => 'boolean',
            'sivil_data' => 'array',
            'blockchain_data' => 'array',
        ];
    }
}
