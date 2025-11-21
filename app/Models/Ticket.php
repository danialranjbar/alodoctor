<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property integer id
 * @property integer user_id
 * @property integer status
 */
class Ticket extends Model
{
    public const STATUS_PENDING = 1;
    public const STATUS_ANSWERED = 2;
    public const STATUS_CLOSED = 3;


    use HasFactory;
    protected $fillable = [
        'user_id',
        'status'
    ];
    public static function addTicket(
        string $response
    ): self
    {
        $ticket = self::create([
            'user_id' => auth()->id(),
            'status' => self::STATUS_PENDING,
        ]);

        $ticket->addAnswer($response);
        return  $ticket;

    }


    public function close():self
    {
        $this->status = self::STATUS_CLOSED;
        $this->save();
        return $this;
    }
    public function addAnswer(
        string $response
    ): TicketResponse
    {

        if(auth()->user()->isAdmin()){
            $type = TicketResponse::TYPE_ADMIN;
            $this->status = self::STATUS_ANSWERED;
            $this->save();
        }
        else{
            $type = TicketResponse::TYPE_USER;
            $this->status = self::STATUS_PENDING;
            $this->save();
        }
        return $this->TicketResponse()->create([
            'user_id' => auth()->id(),
            'type'=> $type,
            'response' => $response
        ]);
    }

    public function TicketResponse()
    {
        return $this->hasMany(TicketResponse::class);
    }
}
