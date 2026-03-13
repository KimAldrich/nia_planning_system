<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemOfWork extends Model
{
    // This stops Laravel from guessing the wrong table name!
    protected $table = 'items_of_work';

    // This allows us to save data to it
    protected $guarded = [];
}