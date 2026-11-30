<?php

namespace App\Traits;

use App\Models\Tag;
use App\Models\Topic;
use Carbon;
use Illuminate\Database\Eloquent\Collection;

trait Tags
{
    public function byTopic( $topic, $visible = null, $tags = null ): Collection
    {
        $tagList = empty( $tags) ? [] : explode(' ', $tags);

        $oTags = Tag::query();
        $oTags->where('topic', $topic);
        if( $visible){
            $oTags->where('visible', $visible);
        }
        if( ! empty( $tagList)){
            $oTags->whereIn('name', $tagList);
        }
        if( ! empty( $tagCategory)){
            $oTags->where('category', $tagCategory);
        }
        return $oTags->get();
    }
}
