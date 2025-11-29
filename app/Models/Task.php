<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'due_date',
        'priority',
        'category_id',
        'is_done',
    ];

    protected static function booted()
    {
        static::saving(function ($task) {

            if ($task->due_date) {
                $days = now()->diffInDays($task->due_date, false);

                if ($days <= 4) {
                    $task->priority = 'genting';
                } elseif ($days <= 13) {
                    $task->priority = 'segera';
                } else {
                    $task->priority = 'aman';
                }
            } else {
                $task->priority = 'low';
            }
        });
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }
}
