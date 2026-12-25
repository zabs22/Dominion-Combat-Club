<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Money the academy has received from a client, entered by an admin. */
class Payment extends Model
{
    protected $fillable = ['description', 'amount', 'paid_on', 'ends_on'];

    protected $casts = ['amount' => 'decimal:2', 'paid_on' => 'date', 'ends_on' => 'date'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** For example "1,500 birr", with cents only when there are any. */
    public function price(): string
    {
        $amount = (float) $this->amount;

        return number_format($amount, floor($amount) === $amount ? 0 : 2).' birr';
    }
}
