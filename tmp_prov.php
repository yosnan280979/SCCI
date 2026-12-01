<?php
require __DIR__.'/vendor/autoload.php';
$app=require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo "cols:\n";
foreach(Schema::getColumnListing('Nomenclador Proveedores') as $c) echo $c."\n";
echo "---sample---\n";
$r=DB::table('Nomenclador Proveedores')->where('Id Proveedor',4)->first();
echo json_encode($r, JSON_UNESCAPED_UNICODE)."\n";
echo "---email-like---\n";
$rows=DB::table('Nomenclador Proveedores')->limit(10)->get();
foreach($rows as $r){ foreach($r as $k=>$v){ if(is_string($v) && str_contains($v,'@')) echo $r->{'Id Proveedor'}." $k=$v\n"; } }
