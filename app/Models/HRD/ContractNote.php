<?php

namespace App\Models\HRD;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContractNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['contract_id', 'user_id', 'note', 'is_pinned'];

    protected $casts = ['is_pinned' => 'boolean'];

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}