<?php

namespace Tests\Feature;

use App\Models\Banco;
use Database\Seeders\BancosSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BancosSeederTest extends TestCase
{
    use DatabaseTransactions;

    public function test_agrega_bancos_y_no_duplica(): void
    {
        $this->seed(BancosSeeder::class);
        $antes = Banco::count();

        $this->seed(BancosSeeder::class);

        $this->assertGreaterThan(0, $antes);
        $this->assertSame($antes, Banco::count());
    }
}
