<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $table = 'video';

    protected $guarded = ['id'];

    /** ID video dari berbagai bentuk tautan YouTube. */
    public static function youtubeId(?string $url): ?string
    {
        $pola = '~^https?://(?:www\\.|m\\.)?(?:youtube\\.com/(?:watch\\?(?:[^#]*&)?v=|embed/|shorts/|live/)|youtu\\.be/)([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])~';

        return preg_match($pola, (string) $url, $m) ? $m[1] : null;
    }
}
