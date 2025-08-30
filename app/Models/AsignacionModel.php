<?php

namespace App\Models;

use CodeIgniter\Model;

class AsignacionModel extends Model
{
    protected $table = 'detalle_alumno_curso';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'alumno',
        'curso',
        'fecha_asignacion'
    ];
}