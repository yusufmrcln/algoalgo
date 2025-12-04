<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Order;

class Menu extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image_path',
        'discount',
        'is_active',
        'updated_by_admin_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'discount' => 'decimal:2',
        'is_active' => 'boolean',
        'updated_by_admin_at' => 'datetime',
    ];

    /**
     * Relasi ke Category (satu menu milik satu kategori).
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi many-to-many ke Order melalui pivot table order_details
     */
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_details')->withPivot('quantity', 'price');
    }
}