<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Events\CommentCreated;
use App\Events\CommentApproved;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'author_name',
        'author_email',
        'content',
        'status',
    ];

    protected $dispatchesEvents = [
        'created' => CommentCreated::class,
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function approve()
    {
        $this->update(['status' => 'approved']);
        event(new CommentApproved($this));
    }

    public function reject()
    {
        $this->update(['status' => 'rejected']);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}