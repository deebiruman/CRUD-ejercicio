<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre_cargo'])]
class Cargo extends Model
{
    /** @var string */
    protected $table = 'cargos';

    /** @var string */
    protected $primaryKey = 'idcargo';

    /** @var bool */
    public $timestamps = false;

    /**
     * Get the employees associated with this role.
     *
     * @return HasMany<Empleado, $this>
     */
    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'idcargo', 'idcargo');
    }
}
