<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    // user_id is deliberately NOT fillable: the owner always comes from
    // the logged-in user, never from the browser.
    protected $fillable = [
        'code',
        'name',
        'description',
        'credits',
    ];

    protected function casts(): array
    {
        return [
            'credits' => 'integer',
        ];
    }

    /**
     * A course belongs to the user who created it.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
