@extends('layouts.app')
@section('title','Escanear B/L')
@section('page_title','Escanear B/L')

@section('content')
<div class="container-fluid px-0">
  <div class="card" style="max-width:720px;margin:auto">
    <div class="card-header"><h3 class="mb-0"><i class="fas fa-qrcode me-2"></i>Escanear código del contenedor / B/L</h3></div>
    <div class="card-body text-center">
      <video id="cam" style="width:100%;max-height:420px;background:#000;border-radius:10px" autoplay playsinline></video>
      <div id="estado" class="mt-3 text-muted">Activando cámara...</div>
      <a href="{{ route('logistica.bl.create') }}" class="btn btn-outline-secondary mt-3">Entrar manualmente</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(async function(){
  const video=document.getElementById('cam'), estado=document.getElementById('estado');
  try{
    const stream=await navigator.mediaDevices.getUserMedia({video:{facingMode:'environment'}});
    video.srcObject=stream; await video.play(); estado.textContent='Apunte la cámara al código...';
    if('BarcodeDetector' in window){
      const det=new BarcodeDetector({formats:['qr_code','code_128','code_39','ean_13']});
      const loop=async()=>{
        try{
          const codes=await det.detect(video);
          if(codes.length){
            estado.textContent={{ json_encode(session('scci_locale')==='en' ? 'Detected: ' : 'Detectado: ') }}+codes[0].rawValue;
            stream.getTracks().forEach(t=>t.stop());
            location.href='{{ route("logistica.bl.create") }}?numero='+encodeURIComponent(codes[0].rawValue);
            return;
          }
        }catch(e){}
        requestAnimationFrame(loop);
      };loop();
    }else{ estado.textContent={{ json_encode(session('scci_locale')==='en' ? 'This browser does not support BarcodeDetector; use manual entry.' : 'Este navegador no admite BarcodeDetector; use la entrada manual.') }}; }
  }catch(e){ estado.textContent={{ json_encode(session('scci_locale')==='en' ? 'Could not access the camera: ' : 'No se pudo activar la cámara: ') }}+e.message; }
})();
</script>
@endpush
