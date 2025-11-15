<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Product extends Model
{
    /**
     * The database connection that should be used by the model.
     * Esta conexión debe ser seleccionada dinámicamente según la estrategia de fragmentación
     *
     * @var string
     */
    protected $connection = 'mongodb_tasks1';

    /**
     * The collection associated with the model.
     *
     * @var string
     */
    protected $collection = 'products';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'category',
        'stock',
        'images',
        'specifications',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'images' => 'array',
        'specifications' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Determina la conexión a usar según la categoría del producto (fragmentación horizontal)
     * Categorías electrónicas y tecnología van a tasks1
     * Otros productos van a tasks2
     *
     * @param string $category
     * @return string
     */
    public static function getConnectionByCategory($category)
    {
        $techCategories = ['electronics', 'computers', 'phones', 'technology'];
        
        if (in_array(strtolower($category), $techCategories)) {
            return 'mongodb_tasks1';
        }
        
        return 'mongodb_tasks2';
    }

    /**
     * Sobrescribe el método setConnection para permitir fragmentación dinámica
     *
     * @param string $category
     * @return void
     */
    public function setConnectionByCategory($category)
    {
        $this->setConnection(self::getConnectionByCategory($category));
    }
}
