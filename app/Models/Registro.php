<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Registro
 * 
 * @property int $idregistros
 * @property int $idPersona
 * @property Carbon|null $fecha
 * @property string|null $placaVehiculo
 * @property string|null $descripcion
 * 
 * @property Persona $persona
 *
 * @package App\Models
 */
class Registro extends Model
{
	protected $table = 'registros';
	protected $primaryKey = 'idregistros';
	public $timestamps = false;

	protected $casts = [
		'idPersona' => 'int',
		'fecha' => 'datetime'
	];

	protected $fillable = [
		'idPersona',
		'fecha',
		'placaVehiculo',
		'descripcion'
	];

	public function persona()
	{
		return $this->belongsTo(Persona::class, 'idPersona');
	}
}
