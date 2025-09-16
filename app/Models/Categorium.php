<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Categorium
 * 
 * @property int $idCategoria
 * @property string $modelo
 * @property string $estado
 * 
 * @property Collection|Vehiculo[] $vehiculos
 *
 * @package App\Models
 */
class Categorium extends Model
{
	protected $table = 'categoria';
	protected $primaryKey = 'idCategoria';
	public $timestamps = false;

	protected $fillable = [
		'modelo',
		'estado'
	];

	public function vehiculos()
	{
		return $this->hasMany(Vehiculo::class, 'categoria_idCategoria');
	}
}
