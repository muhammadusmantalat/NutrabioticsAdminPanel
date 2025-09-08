<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StockOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $user;
    protected $product;
    protected $stock;
    public function __construct($user, $product, $stock)
    {
        $this->user = $user;
        $this->product = $product;
        $this->stock = $stock;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.StockOrderMail')->subject('Sub Admin Stock Request')->with([
            'user' => $this->user,
            'product' => $this->product,
            'stock' => $this->stock,
        ]);;
    }
}
