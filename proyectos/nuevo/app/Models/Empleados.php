<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleados extends Model
{
    /** @use HasFactory<\Database\Factories\EmpleadosFactory> */
    use HasFactory;
    
    protected $table = "empleados";
    protected $fillable = ["name","departamento_id"] ;

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

}
