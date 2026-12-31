<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HimbigAlbumPhoto extends Model
{
    protected $table = 'himbig_album_photos';

    protected $fillable = [
        'album_id',
        'foto',
        'caption',
        'sort_order',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(HimbigAlbum::class, 'album_id');
    }
}
