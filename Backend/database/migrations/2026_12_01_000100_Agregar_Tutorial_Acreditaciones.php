<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Recuadro de video tutorial en "Mis acreditaciones" (ej. cómo crear la wallet de MetaMask). Se edita en CMS → Configuración. */
return new class extends Migration
{
    private const Ajustes = [
        ['tutorial_acreditaciones_titulo', 'Acreditaciones · título del video tutorial', 'Cree su wallet de MetaMask'],
        ['tutorial_acreditaciones_texto', 'Acreditaciones · texto del video tutorial', 'Siga este video paso a paso para crear su wallet y recibir sus acreditaciones sin inconvenientes.'],
        ['tutorial_acreditaciones_video', 'Acreditaciones · enlace del video tutorial (Drive, YouTube o Vimeo; vacío = no se muestra)', null],
    ];

    public function up(): void
    {
        foreach (self::Ajustes as [$Clave, $Etiqueta, $Valor]) {
            DB::table('configuraciones')->insertOrIgnore(['clave' => $Clave, 'etiqueta' => $Etiqueta, 'valor' => $Valor, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        DB::table('configuraciones')->whereIn('clave', array_column(self::Ajustes, 0))->delete();
    }
};
