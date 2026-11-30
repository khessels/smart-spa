<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Topic;
class TagQueue extends Model
{
    protected $table = 'tags_queue';
    protected $fillable = ['tag_id', 'name', 'visible', 'enables_at', 'expires_at'];
    use HasFactory;
}
