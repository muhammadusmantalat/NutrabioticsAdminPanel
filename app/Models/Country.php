<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;
    protected $fillable = ['name'];
    public function state()
    {
        return $this->hasMany(State::class, 'country_id');
    }

    public function pharmacy()
    {
        return $this->hasMany(Pharmacy::class, 'country');
    }
    public function products()
    {
        return $this->hasMany(Product::class,);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'country_id');
    }
    public function productDetail()
    {
        return $this->hasMany(ProductDetails::class,'country_id','id');
    }
}
