<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Assure-toi que Laravel utilise bien la table "tasks"
    protected $table = 'tasks';

    protected $fillable = [
        'title', 'description', 'status', 'priority', 'due_date', 'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}