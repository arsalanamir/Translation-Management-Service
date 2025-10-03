<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    protected $fillable = [
        'key',
        'locale_id',
        'value',
    ];

    public function locale()
    {
        return $this->belongsTo(Locale::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'tag_translation');
    }
    protected static function factory()
    {
        return \Database\Factories\TranslationFactory::new();
    }
}
