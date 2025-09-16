<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Persona
 * 
 * @property int $idPersona
 * @property string|null $nombre
 * @property string|null $apellido
 * @property string|null $numero
 * @property string|null $correo
 * 
 * @property Collection|Registro[] $registros
 * @property Collection|Usuario[] $usuarios
 *
 * @package App\Models
 */
class Persona extends Model
{
	protected $table = 'persona';
	protected $primaryKey = 'idPersona';
	public $timestamps = false;

	protected $fillable = [
		'nombre',
		'apellido',
		'numero',
		'correo'
	];

	public function registros()
	{
		return $this->hasMany(Registro::class, 'idPersona');
	}

	public function usuarios()
	{
		return $this->hasMany(Usuario::class, 'idPersona');
	}
}
