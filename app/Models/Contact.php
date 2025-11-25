<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    // use hasFactory;
    protected $table = "contacts";
    protected $primaryKey = "id";

    protected $fillable = ['name', 'email', 'subject', 'message', 'status', 'admin_action'];
}
