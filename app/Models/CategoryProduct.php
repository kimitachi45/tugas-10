<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    // inisialisasi tabel category_product
    // (harus sama persis dengan nama tabel di database)
    protected $table = 'category_product';

    // inisialisasi primary key di dalam tabel
    // (harus sama persis dengan nama kolom primary key di database)
    protected $primaryKey = 'id_category';

    // inisialisasi kolom yang TIDAK dapat diisi secara massal
    protected $guarded = ['id_category'];
}