<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Usuario
 * 
 * @property int $idUsuario
 * @property string $correo
 * @property string $contraseña
 * @property int $idPersona
 * 
 * @property Persona $persona
 * @property Rol|null $rol
 * @property Collection|Rol[] $rols
 *
 * @package App\Models
 */
class Usuario extends Model
{
	protected $table = 'usuario';
	protected $primaryKey = 'idUsuario';
	public $timestamps = false;

	protected $casts = [
		'idPersona' => 'int'
	];

	protected $fillable = [
		'correo',
		'contraseña',
		'idPersona'
	];

	public function persona()
	{
		return $this->belongsTo(Persona::class, 'idPersona');
	}

	public function rol()
	{
		return $this->hasOne(Rol::class, 'idrol');
	}

	public function rols()
	{
		return $this->belongsToMany(Rol::class, 'usuario_rol', 'idUsuario', 'idrol');
	}
}
