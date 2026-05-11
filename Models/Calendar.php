<?php

namespace Modules\Calendar\Models;

use Model;
use Modules\Media\Traits\InteractsWithMedia;
use Modules\Media\Contracts\HasMedia;
use ActionModel;
use App\Models\User; // Importér User modellen

class Calendar extends ActionModel implements HasMedia
{
    use InteractsWithMedia;

    protected $sluggable = 'title';

    protected $fillable = [
        'type',
        'title',
        'description',
        'color',
        'active',
        'user_id',
        'data',
        'link',
        'slug'
    ];

    protected $translatable = ['title', 'slug', 'description'];

    protected $table = 'calendars';

    protected $casts = [
        'data' => 'array'
    ];

    public function getMorphClass()
    {
        return self::class;
    }

    /**
     * Relation til bruger
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
