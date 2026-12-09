<?php

namespace App\Models;

use App\Enums\FolioItemType;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FolioItem extends Model
{
    protected $fillable = ['folio_id', 'type', 'description', 'quantity', 'unit_price'];

    protected function casts(): array
    {
        return [
            'type' => FolioItemType::class,
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
        ];
    }

    public function folio(): BelongsTo
    {
        return $this->belongsTo(Folio::class);
    }

    protected function amount(): Attribute
    {
        return Attribute::get(fn () => round($this->quantity * (float) $this->unit_price, 2));
    }
}