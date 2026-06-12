<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Unguarded]

class Menu extends Model
{
    use SoftDeletes;
    protected $table = 'menu';

    public function transaksiItems(): HasMany
    {
        return $this->hasMany(TransaksiItem::class, 'menu_id');
    }
}
