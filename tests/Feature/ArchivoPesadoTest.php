<?php

namespace Tests\Feature;

use Tests\TestCase;

/** Un envío más pesado de lo que PHP admite no debe mostrar la pantalla de error. */
class ArchivoPesadoTest extends TestCase
{
    public function test_vuelve_al_listado_con_un_aviso(): void
    {
        $this->call('POST', '/machotes', server: ['CONTENT_LENGTH' => 500 * 1024 * 1024])
            ->assertRedirect('/machotes?archivo_grande=1');

        $this->call('POST', '/bancos/1/documentos', server: ['CONTENT_LENGTH' => 500 * 1024 * 1024])
            ->assertRedirect('/bancos?archivo_grande=1');
    }
}
