<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rating extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'tag_id',
        'rate',
        'comment'
    ];
    protected $guarded = ['id'];

    public function tag(){
        return $this->hasOne(Tag::class, 'id', 'tag_id');
    }
}
