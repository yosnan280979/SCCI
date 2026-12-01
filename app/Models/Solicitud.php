<?php

namespace App\Models;


use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Solicitud extends Model
{

    use \App\Traits\Auditable;
    protected $table = 'Solicitudes';
    protected $primaryKey = 'Id Solicitud';
    public $timestamps = false;
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'No Solicitud', 'Fecha Solicitud', 'Id Cliente', 'Id Especialista',
        'Id Centro Balance', 'Observaciones', 'Decripción Solicitud',
        'Fecha rec sol', 'Fecha acep aduana', 'Fecha acep esp',
        'Asignado MCUC', 'Distribuido MCUC', 'Fecha Salida Mercado',
        'Fecha primera oferta', 'Id OSDE', 'Id Destino', 'Id Clasificacion',
        'Id Tipo Operacion', 'Id Linea Credito', 'Id Fuentefinan',
        'Id Tipo prodg', 'Dias Oferta', 'añosol', 'Observ Esp',
        'Devuelta', 'Fecha Dev', 'Cancelada', 'Fecha Can', 'añofinan',
        'Pendiente Contratar', 'Contratado real CUC', 'act', 'Fecha entact',
        'fecha salact', 'No correo', 'Añocorreo', 'pie', 'Fecha Sol pie',
        'Fecha aprob pie', 'Progexp', 'Ditec', 'Permiso esp',
        'Fecha ultimo Dictamen', 'Usuario', 'tipo_cliente', 'id_cliente_referencia',
    ];

    public function especialista()
    {
        return $this->belongsTo(Specialist::class, 'Id Especialista', 'Id especialista');
    }

    public function balanceCenter()
    {
        return $this->belongsTo(BalanceCenter::class, 'Id Centro Balance', 'Id Centro Balnce');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'Id Cliente', 'Id Cliente');
    }

    /**
     * Obtiene el modelo del cliente (sea de Nomenclador, Estatal o FGNE)
     * según los campos polimórficos o el Id Cliente tradicional.
     */
    public function getClienteModel()
    {
        if ($this->tipo_cliente && $this->id_cliente_referencia) {
            switch ($this->tipo_cliente) {
                case 'cliente': return Cliente::find($this->id_cliente_referencia);
                case 'estatal': return ClienteEstatal::find($this->id_cliente_referencia);
                case 'fgne':    return ClienteFgne::find($this->id_cliente_referencia);
                default: return null;
            }
        }
        if ($this->{'Id Cliente'}) {
            return Cliente::find($this->{'Id Cliente'});
        }
        return null;
    }

    /**
     * Obtiene el nombre del cliente unificado.
     */
    public function getNombreCliente()
    {
        $model = $this->getClienteModel();
        if ($model && method_exists($model, 'getNombre')) {
            return $model->getNombre();
        }
        return 'N/A';
    }

    // Accesor para usar en las vistas como $solicitud->nombre_cliente
    public function getNombreClienteAttribute()
    {
        return $this->getNombreCliente();
    }

    private function nombreDe(string $table, string $pk, string $col, $valor)
    {
        if ($valor === null || $valor === '' || $valor === 0 || $valor === '0') return '-';
        static $cache = [];
        $key = $table . '|' . $valor;
        if (!array_key_exists($key, $cache)) {
            $cache[$key] = DB::table($table)->where($pk, $valor)->value($col) ?: $valor;
        }
        return (string) $cache[$key];
    }

    public function getOsdeNombreAttribute()
    {
        return $this->nombreDe('Nomenclador OSDE', 'Id Osde', 'OSDE', $this->{'Id OSDE'});
    }

    public function getDestinoNombreAttribute()
    {
        return $this->nombreDe('Nomenclador Destinos', 'Id Destino', 'destino', $this->{'Id Destino'});
    }

    public function getClasificacionNombreAttribute()
    {
        return $this->nombreDe('Nomenclador Clasificacion', 'Id Clasificacion', 'Clasificacion', $this->{'Id Clasificacion'});
    }

    public function getTipoOperacionNombreAttribute()
    {
        return $this->nombreDe('Nomenclador Tipo Operacion', 'Id Tipo Operacion', 'Tipo Operacion', $this->{'Id Tipo Operacion'});
    }

    public function getLineaCreditoNombreAttribute()
    {
        return $this->nombreDe('Nomenclador Líneas Crédito', 'Id Lineacredito', 'Linea de Crédito', $this->{'Id Linea Credito'});
    }

    public function getFuenteFinanNombreAttribute()
    {
        return $this->nombreDe('Nomenclador Fuentes Financiamiento', 'Id Fuentefinan', 'Fuente Financiamiento', $this->{'Id Fuentefinan'});
    }

    public function getTipoProductoNombreAttribute()
    {
        return $this->nombreDe('Tipo Producto General', 'IdTipoprodg', 'Tipo Prod general', $this->{'Id Tipo prodg'});
    }
}