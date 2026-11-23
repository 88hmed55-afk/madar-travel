<?php

namespace Tests\Feature;

use App\Models\Currency;
use App\Models\DeparturePrice;
use Tests\TestCase;

final class CurrencyTest extends TestCase
{
    public function test_currency_switch_updates_the_session_and_returns_to_the_same_page(): void
    {
        $this->from('/ar/packages')->post('/currency/USD')->assertRedirect('/ar/packages');

        $this->assertSame('USD', session('currency'));
    }

    public function test_currency_switch_rejects_unknown_currencies(): void
    {
        $this->from('/ar')->post('/currency/XYZ')->assertNotFound();
    }

    public function test_display_currency_falls_back_to_the_base_currency_when_session_value_is_invalid(): void
    {
        session()->put('currency', 'XYZ');
        request()->attributes->remove('madar_display_currency');

        $this->assertSame('YER', madar_currency());
    }

    public function test_catalogue_prices_are_converted_with_configured_exchange_rates(): void
    {
        session()->put('currency', 'YER');
        request()->attributes->remove('madar_display_currency');

        $this->assertSame(
            ['amount' => '25000.00', 'currency' => 'YER'],
            madar_convert_for_display('100.00', 'USD')
        );

        session()->put('currency', 'SAR');
        request()->attributes->remove('madar_display_currency');

        $this->assertSame(
            ['amount' => '375.00', 'currency' => 'SAR'],
            madar_convert_for_display('100.00', 'USD')
        );
    }

    public function test_public_package_page_renders_the_selected_currency(): void
    {
        $departure = $this->makeDeparture();

        DeparturePrice::create([
            'departure_id' => $departure->id,
            'currency_id' => Currency::where('code', 'USD')->value('id'),
            'passenger_type' => 'adult',
            'price' => '100.00',
            'is_active' => true,
            'valid_from' => now()->subDay(),
        ]);

        $response = $this->withSession(['currency' => 'YER'])
            ->get('/en/packages/'.$departure->package->code)
            ->assertOk();

        $response->assertSee(madar_money('25000.00', 'YER', 'en'), false);
        $response->assertDontSee(madar_money('100.00', 'USD', 'en'), false);
    }

    public function test_home_globe_prices_follow_the_selected_currency(): void
    {
        $response = $this->withSession(['currency' => 'YER'])
            ->get('/en')
            ->assertOk();

        $response->assertSee(madar_money('462500.00', 'YER', 'en'), false);
        $response->assertSee(madar_money('600000.00', 'YER', 'en'), false);
        $response->assertDontSee('$1,850', false);
    }

    public function test_hotel_privilege_credit_follows_the_selected_currency_in_both_locales(): void
    {
        foreach (['en', 'ar'] as $locale) {
            $amount = madar_money('25000.00', 'YER', $locale);
            $title = __(
                'hardcoded_search.hotels.privilege.credit.title',
                ['amount' => $amount],
                $locale
            );

            $this->withSession(['currency' => 'YER'])
                ->get('/'.$locale.'/hotels')
                ->assertOk()
                ->assertSee($title, false)
                ->assertDontSee('$100 hotel credit', false)
                ->assertDontSee('100$', false);
        }
    }
}
