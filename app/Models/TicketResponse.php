<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
/**
 * @property integer id
 * @property integer ticket_id
 * @property integer user_id
 * @property integer type
 * @property string response
 */
class TicketResponse extends Model
{
    public const TYPE_USER = 1;
    public const TYPE_ADMIN = 2;


    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'type',
        'response',
    ];
}
