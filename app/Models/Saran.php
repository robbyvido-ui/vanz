<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saran extends Model
{
    protected $table = 'sarans';
    
    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'kategori',
        'is_anonymous',
        'status',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPengirimAttribute()
    {
        return $this->is_anonymous ? 'Anonim' : $this->user->name;
    }
}
