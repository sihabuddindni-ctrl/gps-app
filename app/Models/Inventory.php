<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $item_name
 * @property string|null $kode_barang
 * @property string|null $description
 * @property int $quantity
 * @property string|null $location
 * @property string $status
 * @property int|null $category_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Category|null $category
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereItemName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereKodeBarang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inventory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_name',      // nama barang/perangkat
        'description',    // deskripsi opsional
        'quantity',       // jumlah stok
        'location',       // lokasi penyimpanan
        'status',         // status barang (available / not available)
        'category_id',    // relasi ke kategori
        'kode_barang',    // kode unik barang
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
