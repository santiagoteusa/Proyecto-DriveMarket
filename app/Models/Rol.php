<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Rol
 * 
 * @property int $idrol
 * @property string $tipoRol
 * 
 * @property Usuario $usuario
 * @property Collection|Usuario[] $usuarios
 *
 * @package App\Models
 */
class Rol extends Model
{
	protected $table = 'rol';
	protected $primaryKey = 'idrol';
	public $timestamps = false;

	protected $fillable = [
		'tipoRol'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'idrol');
	}

	public function usuarios()
	{
		return $this->belongsToMany(Usuario::class, 'usuario_rol', 'idrol', 'idUsuario');
	}
}
