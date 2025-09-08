<?php

namespace App\Models;

use Database\Seeders\Admin;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOrder extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function users()
    {
        return $this->belongsTo(User::class,);
    }
    public function admins()
    {
        return $this->belongsTo(Admin::class,);
    }
    public function products()
    {
        return $this->belongsTo(Product::class,);
    }
}
