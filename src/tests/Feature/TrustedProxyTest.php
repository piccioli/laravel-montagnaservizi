<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    public function test_admin_forms_use_https_behind_the_tls_proxy(): void
    {
        $response = $this->get('http://www.montagnaservizi.com/admin/login', [
            'X-Forwarded-Proto' => 'https',
        ]);

        $response->assertOk();
        $response->assertSee('action="https://www.montagnaservizi.com/admin/login"', false);
    }

    public function test_forwarded_host_is_not_trusted(): void
    {
        $response = $this->get('http://www.montagnaservizi.com/admin/login', [
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host'  => 'evil.example',
        ]);

        $response->assertDontSee('evil.example', false);
    }
}
