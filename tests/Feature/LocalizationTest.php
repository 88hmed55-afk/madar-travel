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
        $this->from('/ar')->post('/language/en')->assertRedirect('/en');

        $this->assertSame('en', session('locale'));

        $this->from('/en')->post('/language/ar')->assertRedirect('/ar');

        $this->assertSame('ar', session('locale'));
    }

    public function test_language_switch_redirects_to_the_new_locale_prefix(): void
    {
        $this->from('/ar')->post('/language/en')->assertRedirect('/en');
        $this->from('/ar/destinations')->post('/language/en')->assertRedirect('/en/destinations');
        $this->from('/en/packages')->post('/language/ar')->assertRedirect('/ar/packages');
    }

    public function test_following_the_language_switch_renders_the_new_locale(): void
    {
        $this->from('/ar')
            ->followingRedirects()
            ->post('/language/en')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false);

        $this->from('/en')
            ->followingRedirects()
            ->post('/language/ar')
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false);
    }

    public function test_english_pages_do_not_render_hardcoded_arabic_copy(): void
    {
        $paths = [
            '/', '/contact', '/booking', '/flights', '/hotels', '/faq',
            '/packages', '/destinations', '/services', '/offers', '/track', '/legal/terms',
        ];

        foreach ($paths as $path) {
            $html = $this->get('/en'.$path)->assertOk()->getContent();

            $this->assertSame(
                0,
                preg_match('/[\x{0600}-\x{06FF}]/u', $html),
                "Arabic copy leaked into the English version of {$path}."
            );
        }
    }

    public function test_external_referer_cannot_control_the_redirect(): void
    {
        $this->from('https://evil.example/ar')
            ->post('/language/en')
            ->assertRedirect('/en');
    }

    public function test_unsupported_locales_are_rejected(): void
    {
        $this->from('/ar')->post('/language/fr')->assertNotFound();
        $this->get('/fr')->assertNotFound();

        $this->assertNotSame('fr', session('locale'));
    }
}
