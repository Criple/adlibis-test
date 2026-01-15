<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
use Staudenmeir\LaravelAdjacencyList\Eloquent\Relations\MorphToManyOfDescendants;

class Comment extends Model
{
    use HasRecursiveRelationships;

    protected $with = [
        'comments'
    ];

    public function getParentKeyName()
    {
        return 'parent_id';
    }

    protected $fillable = [
        'user_id',
        'commentable_id',
        'commentable_type',
        'text'
    ];

    /**
     * Get comments.
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(__CLASS__, 'commentable');
    }

}
