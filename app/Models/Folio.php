<?php

namespace App\Models;

use App\Enums\FolioStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Folio extends Model
{
    protected $fillable = ['reservation_id', 'status'];

    protected function casts(): array
    {
        return ['status' => FolioStatus::class];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(FolioItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    protected function total(): Attribute
    {
        return Attribute::get(fn () => round($this->items->sum(fn (FolioItem $i) => $i->amount), 2));
    }

    protected function paid(): Attribute
    {
        return Attribute::get(fn () => round((float) $this->payments->sum('amount'), 2));
    }

    protected function balance(): Attribute
    {
        return Attribute::get(fn () => round($this->total - $this->paid, 2));
    }
}