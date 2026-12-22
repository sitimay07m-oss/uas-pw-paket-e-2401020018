<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_tamu_dialihkan_ke_login_saat_membuka_permintaan(): void
    {
        $this->get('/permintaan')->assertRedirect('/login');
    }
}
