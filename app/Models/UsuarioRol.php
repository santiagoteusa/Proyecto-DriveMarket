<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UsuarioRol
 * 
 * @property int $idUsuario
 * @property int $idrol
 * 
 * @property Usuario $usuario
 * @property Rol $rol
 *
 * @package App\Models
 */
class UsuarioRol extends Model
{
	protected $table = 'usuario_rol';
	protected $primaryKey = 'idUsuario';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idUsuario' => 'int',
		'idrol' => 'int'
	];

	protected $fillable = [
		'idrol'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'idUsuario');
	}

	public function rol()
	{
		return $this->belongsTo(Rol::class, 'idrol');
	}
}
