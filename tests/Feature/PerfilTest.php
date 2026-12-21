<?php

namespace Tests\Feature;

use App\Models\Perfil;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PerfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_perfil_inicia_y_cierra_sesion_con_password_hash(): void
    {
        $perfil = Perfil::factory()->create();

        $this->assertFalse(Auth::attempt(['email' => $perfil->email, 'password' => 'incorrecta']));
        $this->assertTrue(Auth::attempt(['email' => $perfil->email, 'password' => 'password']));
        $this->assertSame($perfil->id_perfil, Auth::id());

        Auth::logout();

        $this->assertGuest();
    }
}
