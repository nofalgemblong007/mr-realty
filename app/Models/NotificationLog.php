<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $fillable = ['rental_contract_id', 'notification_type', 'sent_at'];
}
