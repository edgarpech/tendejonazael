<?php

namespace App\Models;

use App\Models\Concerns\HasEnglishVersion;
use App\Models\Concerns\HasThumbnail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * @property int $id_product
 * @property int|null $category_id
 * @property int|null $brand_id
 * @property string $name
 * @property string $slug
 * @property string|null $sku
 * @property string|null $description
 * @property float|null $cost_price
 * @property float $price
 * @property string|null $weight
 * @property string|null $color
 * @property string|null $main_image_url
 * @property array|null $images
 * @property array|null $meta
 * @property int $is_active
 * @property int $sort_order
 * @property int $views_count
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class Product extends Model
{
    use HasFactory, SoftDeletes, HasEnglishVersion, HasThumbnail;

    protected string $thumbnailField = 'main_image_url';

    protected array $translatable = ['name', 'description'];

    protected $primaryKey = 'id_product';

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'description',
        'cost_price',
        'price',
        'stock',
        'stock_min',
        'tracks_stock',
        'stock_synced_at',
        'weight',
        'color',
        'main_image_url',
        'images',
        'meta',
        'is_active',
        'sort_order',
        'views_count',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'price' => 'decimal:2',
        'stock' => 'decimal:3',
        'stock_min' => 'decimal:3',
        'tracks_stock' => 'integer',
        'stock_synced_at' => 'datetime',
        'images' => 'array',
        'meta' => 'array',
        'is_active' => 'integer',
        'sort_order' => 'integer',
        'views_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id_category');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'id_brand');
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = $value;
        if (!isset($this->attributes['slug']) || empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value);
        }
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function stockStatus(): ?string
    {
        if (! $this->tracks_stock || $this->stock === null) {
            return null;
        }

        $stock = (float) $this->stock;
        if ($stock <= 0) {
            return 'agotado';
        }

        $low = max((float) $this->stock_min, (float) config('inventory.low_stock_threshold', 1));

        return $stock <= $low ? 'pocas' : 'disponible';
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}