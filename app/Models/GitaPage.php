<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GitaPage extends Model
{
    protected $table = 'gita_pages';

    protected $fillable = ['verse_ref', 'read_on', 'commentary', 'kept_line', 'language', 'taught', 'note'];

    protected $casts = ['read_on' => 'date', 'taught' => 'boolean'];
}
