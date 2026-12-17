<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['salario'])]
class Nivel extends Model
{
    /** @var string */
    protected $table = 'niveles';

    /** @var string */
    protected $primaryKey = 'idnivel';

    /** @var bool */
    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'salario' => 'float',
        ];
    }

    /**
     * Get the employees associated with this level.
     *
     * @return HasMany<Empleado, $this>
     */
    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'idnivel', 'idnivel');
    }
}
