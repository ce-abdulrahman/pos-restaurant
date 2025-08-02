<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class OrderCreated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order->load('items.product');
    }

    public function broadcastOn(): Channel
    {
        return new Channel('kitchen');
    }

    public function broadcastWith(): array
    {
        return [
            'id'    => $this->order->id,
            'table' => $this->order->table->name,
            'items' => $this->order->items->map(fn($i)=>[
                'name'     => $i->product->name,
                'quantity' => $i->quantity,
                'note'     => $i->note,
            ]),
        ];
    }
}
