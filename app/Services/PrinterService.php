<?php

// app/Services/PrinterService.php
namespace App\Services;

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;

class PrinterService
{
    protected Printer $printer;

    public function __construct()
    {
        // Connect to your printer’s IP & port
        $connector = new NetworkPrintConnector("192.168.1.100", 9100);
        $this->printer = new Printer($connector);
    }

    public function printOrderTicket($order)
    {
        $p = $this->printer;
        $p->setJustification(Printer::JUSTIFY_CENTER);
        $p->text("** KITCHEN TICKET **\n\n");
        $p->setJustification(Printer::JUSTIFY_LEFT);
        $p->text("Order #{$order->id}\n");
        $p->text("Table: {$order->table->name}\n\n");
        foreach ($order->items as $i) {
            $p->text("{$i->quantity} x {$i->product->name}\n");
            if ($i->note) {
                $p->text("  *{$i->note}\n");
            }
        }
        $p->feed(2);
        $p->cut();
        $p->close();
    }
}
