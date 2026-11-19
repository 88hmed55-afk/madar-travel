<?php

namespace Tests\Concerns;

use App\Models\Booking;
use App\Models\Branch;
use App\Models\City;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Departure;
use App\Models\DepartureInventory;
use App\Models\Destination;
use App\Models\PaymentMethod;
use App\Models\TravelPackage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

trait CreatesMadarFixtures
{
    /**
     * Spatie teams are enabled with branch_id as the foreign key. Direct
     * action tests must set the team id explicitly; HTTP tests get it from
     * ScopePermissionsToBranch middleware.
     */
    protected function scopePermissionsToBranch(?int $branchId = null): void
    {
        $branchId ??= Branch::where('code', 'MAIN')->value('id');
        app(PermissionRegistrar::class)->setPermissionsTeamId($branchId);
    }

    protected function makeUser(array $attributes = [], array $roles = []): User
    {
        $user = User::create(array_merge([
            'name' => 'Test User '.Str::upper(Str::random(5)),
            'email' => 'user-'.Str::lower(Str::random(10)).'@example.test',
            'password' => Hash::make(static::TEST_PASSWORD),
            'status' => 'active',
            'preferred_locale' => 'ar',
            'timezone' => 'Asia/Aden',
            'email_verified_at' => now(),
            'branch_id' => Branch::where('code', 'MAIN')->value('id'),
        ], $attributes));

        if ($roles !== []) {
            $this->scopePermissionsToBranch($user->branch_id);
            $user->assignRole($roles);
        }

        return $user;
    }

    protected function makeCustomer(?User $user = null, array $attributes = []): Customer
    {
        return Customer::create(array_merge([
            'user_id' => $user?->id,
            'branch_id' => Branch::where('code', 'MAIN')->value('id'),
            'customer_no' => madar_unique_reference('customers', 'customer_no', 'CUS', 9),
            'name' => $user?->name ?? 'Walk-in Customer',
            'email' => $user?->email ?? 'walkin-'.Str::lower(Str::random(10)).'@example.test',
            'phone' => '+9677'.random_int(1_000_000, 9_999_999),
            'preferred_locale' => 'ar',
            'consents' => ['privacy' => true],
        ], $attributes));
    }

    protected function makeBooking(?Customer $customer = null, array $attributes = []): Booking
    {
        $currency = Currency::where('code', 'YER')->firstOrFail();

        return Booking::create(array_merge([
            'booking_no' => madar_unique_reference('bookings', 'booking_no', 'MDR', 10),
            'customer_id' => $customer?->id,
            'branch_id' => Branch::where('code', 'MAIN')->value('id'),
            'currency_id' => $currency->id,
            'status' => 'awaiting_payment',
            'payment_status' => 'initiated',
            'supplier_status' => 'not_required',
            'subtotal' => '1000.0000',
            'fees' => '0.0000',
            'tax' => '0.0000',
            'discount' => '0.0000',
            'total' => '1000.0000',
            'base_total' => '1000.0000',
            'fx_snapshot' => \App\Support\Money::fxSnapshot('YER', 'YER', '1', 'test_fixture'),
        ], $attributes));
    }

    protected function makeDeparture(int $capacity = 10): Departure
    {
        $country = Country::firstOrCreate(['iso2' => 'YE'], [
            'iso3' => 'YEM',
            'name' => 'Yemen',
            'name_ar' => 'اليمن',
        ]);
        $city = City::firstOrCreate(['country_id' => $country->id, 'name' => 'Sanaa'], [
            'name_ar' => 'صنعاء',
            'timezone' => 'Asia/Aden',
        ]);
        $destination = Destination::create([
            'city_id' => $city->id,
            'slug' => 'sanaa-'.Str::lower(Str::random(8)),
            'status' => 'published',
        ]);
        $package = TravelPackage::create([
            'code' => 'PKG-'.Str::upper(Str::random(8)),
            'destination_id' => $destination->id,
            'status' => 'published',
        ]);
        $departure = Departure::create([
            'package_id' => $package->id,
            'branch_id' => Branch::where('code', 'MAIN')->value('id'),
            'code' => 'DEP-'.Str::upper(Str::random(8)),
            'starts_at' => now()->addDays(30),
            'status' => 'scheduled',
            'sale_open' => true,
        ]);

        DepartureInventory::create([
            'departure_id' => $departure->id,
            'inventory_key' => 'default',
            'total_capacity' => $capacity,
            'held_count' => 0,
            'confirmed_count' => 0,
            'version' => 0,
        ]);

        return $departure;
    }

    protected function paymentMethod(): PaymentMethod
    {
        return PaymentMethod::where('code', 'bank_transfer')->firstOrFail();
    }

    protected function evidenceFile(string $name = 'transfer-receipt.png'): UploadedFile
    {
        return UploadedFile::fake()->image($name, 40, 40);
    }
}
