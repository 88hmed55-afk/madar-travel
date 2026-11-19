<?php

namespace Tests\Feature;

use Tests\TestCase;

final class LocalizationTest extends TestCase
{
    public function test_arabic_home_page_renders_right_to_left_direction(): void
    {
        $this->get('/ar')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('lang="ar"', false);
    }

    public function test_english_home_page_renders_left_to_right_direction(): void
    {
        $this->get('/en')
            ->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('lang="en"', false);
    }

    public function test_language_switch_post_updates_the_session_locale(): void
    {
        $this->from('/ar')->post('/language/en')->assertRedirect('/ar');

        $this->assertSame('en', session('locale'));

        $this->from('/en')->post('/language/ar')->assertRedirect('/en');

        $this->assertSame('ar', session('locale'));
    }

    public function test_unsupported_locales_are_rejected(): void
    {
        $this->from('/ar')->post('/language/fr')->assertNotFound();
        $this->get('/fr')->assertNotFound();

        $this->assertNotSame('fr', session('locale'));
    }
}
