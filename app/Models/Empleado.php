<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'nombre',
    'primer_apellido',
    'segundo_apellido',
    'email',
    'idcargo',
    'idnivel',
    'fecha_contraracion',
    'foto',
])]
class Empleado extends Model
{
    use SoftDeletes;

    /** @var string */
    protected $table = 'empleados';

    /** @var string */
    protected $primaryKey = 'idempleado';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_contraracion' => 'date:Y-m-d',
        ];
    }

    /**
     * Get the role assigned to this employee.
     *
     * @return BelongsTo<Cargo, $this>
     */
    public function cargo(): BelongsTo
    {
        return $this->belongsTo(Cargo::class, 'idcargo', 'idcargo');
    }

    /**
     * Get the level assigned to this employee.
     *
     * @return BelongsTo<Nivel, $this>
     */
    public function nivel(): BelongsTo
    {
        return $this->belongsTo(Nivel::class, 'idnivel', 'idnivel');
    }
}
