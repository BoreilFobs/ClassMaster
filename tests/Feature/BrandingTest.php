<?php

namespace Tests\Feature;

use Tests\TestCase;

class BrandingTest extends TestCase
{
    public function test_login_page_uses_the_classmaster_brand_assets(): void
    {
        config()->set('app.name', 'ClassMaster');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('ClassMaster')
            ->assertSee(asset('images/branding/classmaster-lockup.png'), false)
            ->assertSee(asset('site.webmanifest'), false)
            ->assertDontSee('password:');

        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertFileExists(public_path('apple-touch-icon.png'));
        $this->assertFileExists(public_path('images/branding/classmaster-mark.png'));
        $this->assertFileExists(public_path('images/branding/classmaster-lockup.png'));
    }
}
