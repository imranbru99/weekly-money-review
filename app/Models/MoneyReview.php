<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoneyReview extends Model
{
    protected $table = 'money_reviews';

    protected $fillable = ['week_of', 'surprised', 'cut_next', 'week_total'];

    protected $casts = ['week_of' => 'date', 'week_total' => 'decimal:2'];
}
