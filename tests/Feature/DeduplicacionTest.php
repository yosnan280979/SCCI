<?php

namespace Tests\Feature;

use App\Models\AiDuplicado;
use App\Models\User;
use App\Support\AduanaCatalog;
use App\Services\DeduplicacionService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** @group legacy-db */
class DeduplicacionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_normaliza_nombres_para_comparar(): void
    {
        $this->assertSame('mipyme elite s r l', AduanaCatalog::norm('  MIPYME ÉLITE S.R.L.  '));
        $this->assertSame('osbarma s l', AduanaCatalog::norm('OSBARMA, S.L'));
    }

    public function test_detecta_clientes_duplicados(): void
    {
        $u = User::create(['Usuario'=>'duptest_'.uniqid(),'PWD'=>Hash::make('Clave123!'),'Nombre completo'=>'Dup Test','Activo'=>1]);
        $this->actingAs($u);
        $max = (int) DB::table('Nomenclador Clientes')->max('Id Cliente');
        $nombre = 'CLIENTE PRUEBA DUPLICADO '.uniqid();
        DB::table('Nomenclador Clientes')->insert([
            ['Id Cliente'=>$max+1,'Cliente'=>$nombre,'Bases Presentadas'=>0],
            ['Id Cliente'=>$max+2,'Cliente'=>strtolower($nombre),'Bases Presentadas'=>0],
        ]);
        $antes = AiDuplicado::where('tabla','Nomenclador Clientes')->count();
        app(DeduplicacionService::class)->analyze();
        $despues = AiDuplicado::where('tabla','Nomenclador Clientes')->count();
        $this->assertGreaterThan($antes, $despues);
    }
}
