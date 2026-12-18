<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produit extends Model
{
    protected $table = 'produits';

    protected $fillable = ['nom', 'description', 'photo', 'categorie_id'];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->photo ? asset('storage/'.$this->photo) : null);
    }
}