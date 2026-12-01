<?php

namespace App\Services;

/** Respuesta corta para webhooks (WhatsApp/Teams), siempre de solo lectura. */
class AiReplyService
{
    public function answer(string $mensaje): string
    {
        $m=mb_strtolower($mensaje,'UTF-8');
        $tools=app(AiToolsService::class);
        if(preg_match('/alerta|anomal|problema/u',$m)) return $this->render('get_alertas',$tools->execute('get_alertas'));
        if(preg_match('/solicitud|pedido/u',$m)) return $this->render('search_solicitudes',$tools->execute('search_solicitudes',['query'=>$mensaje]));
        if(preg_match('/contrato/u',$m)) return $this->render('search_contratos',$tools->execute('search_contratos',['query'=>$mensaje]));
        if(preg_match('/proveedor/u',$m)) return $this->render('search_proveedores',$tools->execute('search_proveedores',['query'=>$mensaje]));
        if(preg_match('/cliente/u',$m)) return $this->render('search_clientes',$tools->execute('search_clientes',['query'=>$mensaje]));
        if(preg_match('/b\/l|bill|aduana|contenedor/u',$m)) return $this->render('search_bl',$tools->execute('search_bl',['query'=>$mensaje]));
        if(preg_match('/manual|ayuda|c[uó]mo/u',$m)) return $this->render('search_manual',app(ManualRagService::class)->search($mensaje,2));
        return $this->render('get_kpis',$tools->execute('get_kpis'));
    }

    private function render(string $tool,array $data): string
    {
        if(isset($data['error'])) return 'No pude consultar el dato.';
        if($tool==='get_kpis') return sprintf('SCCI: %s solicitudes, %s contratos (%s USD), %s clientes, %s proveedores, %s B/L, %s contenedores. Alertas: %s.',
            number_format($data['solicitudes']??0,0,',','.'),number_format($data['contratos']??0,0,',','.'),
            number_format($data['valor_contratos_usd']??0,0,',','.'),number_format($data['clientes']??0,0,',','.'),
            number_format($data['proveedores']??0,0,',','.'),number_format($data['bl']??0,0,',','.'),
            number_format($data['contenedores']??0,0,',','.'),$data['alertas_abiertas']??0);
        if(!$data) return 'Sin resultados para esa consulta.';
        $lines=[];
        foreach(array_slice($data,0,5) as $r){
          if(is_array($r)){ $p=[];foreach($r as $k=>$v)$p[]=$k.': '.(is_scalar($v)?$v:'');$lines[]='• '.implode(' · ',$p); }
          else $lines[]='• '.$r;
        }
        return implode("\n",$lines);
    }
}
