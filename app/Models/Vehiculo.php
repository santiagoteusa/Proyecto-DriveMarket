<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Vehiculo
 * 
 * @property int $idVehiculo
 * @property string $placaVehiculo
 * @property string $modeloVehiculo
 * @property string $marcaVehiculo
 * @property string $precioVehiculo
 * @property string $estadoVehiculo
 * @property int $categoria_idCategoria
 * 
 * @property Categorium $categorium
 *
 * @package App\Models
 */
class Vehiculo extends Model
{
	protected $table = 'vehiculo';
	protected $primaryKey = 'idVehiculo';
	public $timestamps = false;

	protected $casts = [
		'categoria_idCategoria' => 'int'
	];

	protected $fillable = [
		'placaVehiculo',
		'modeloVehiculo',
		'marcaVehiculo',
		'precioVehiculo',
		'estadoVehiculo',
		'categoria_idCategoria'
	];

	public function categorium()
	{
		return $this->belongsTo(Categorium::class, 'categoria_idCategoria');
	}
}
