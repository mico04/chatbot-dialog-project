<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Dyrynda\Database\Support\CascadeSoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tag extends Model
{
    use SoftDeletes, CascadeSoftDeletes;
    protected $guarded = ['id'];

    protected $cascadeDeletes = ['patterns', 'responses', 'user_input_email_send', 'rating'];


    protected $fillable = [
        'tag',
        'tag_title',
        'context_set',
        'context_filter',
        'end_robot_response',
        'for_recovery',
        'created_by'
    ];

    public function patterns(){
        return $this->belongsTo(Pattern::class, 'id', 'tag_id')->withTrashed();
    }

    public function responses(){
        return $this->belongsTo(Response::class, 'id', 'tag_id')->withTrashed();
    }

    public function user_input_email_send(){
        return $this->belongsTo(UserInputEmailSend::class, 'id', 'tag_id')->withTrashed();
    }

    public function user(){
        return $this->belongsTo(User::class, 'created_by', 'employee_id')->withTrashed();
    }

    public function rating(){
        return $this->belongsTo(Rating::class, 'id', 'tag_id')->withTrashed();
    }

    public function user_input_email_send_without_trashed(){
        return $this->belongsTo(UserInputEmailSend::class, 'id', 'tag_id');
    }
}
