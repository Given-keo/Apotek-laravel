<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    // Tentukan primary key jika bukan 'id'
    protected $primaryKey = 'kode_customer';
    
    // Karena kode_customer adalah string (CUST-0001)
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_customer',
        'nama_customer',
        'jenis_kelamin',
        'telepon',
        'alamat',
        'tipe_customer',
        'total_belanja',
    ];

    protected $casts = [
        'total_belanja' => 'decimal:2',
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class, 'customer_id', 'kode_customer');
    }
}