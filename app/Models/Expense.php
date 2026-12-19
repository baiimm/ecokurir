<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['courier_id', 'spent_on', 'category', 'amount', 'kwh', 'via', 'receipt_path', 'note'];
    protected $casts = ['spent_on' => 'date'];
}
