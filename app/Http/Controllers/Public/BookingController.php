<?php

namespace App\Http\Controllers\Public;

use App\Actions\Bookings\CreateBookingRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Departure;
use App\Models\FlightOffer;
use App\Models\HotelOffer;
use App\Models\PaymentMethod;
use App\Models\ServiceProduct;
use App\Models\TravelPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class BookingController extends Controller
{
    public function __construct(private readonly CreateBookingRequest $createRequest) {}

    public function create(Request $request)
    {
        $serviceType = in_array($request->string('service_type')->toString(), ['package', 'flight', 'hotel', 'service'], true)
            ? $request->string('service_type')->toString()
            : 'package';

        $service = $this->resolveService($serviceType, $request->integer('service_ref_id'));
        $step = max(1, min(4, $request->integer('step', 1)));

        $departures = $service instanceof TravelPackage
            ? Departure::query()
                ->with(['inventory', 'prices.currency'])
                ->where('package_id', $service->id)
                ->where('sale_open', true)
                ->where('status', 'scheduled')
                ->orderBy('starts_at')
                ->get()
            : collect();

        if (! $request->session()->has('madar.idempotency_key')) {
            $request->session()->put('madar.idempotency_key', Str::uuid()->toString());
        }

        return view('public.booking.wizard', [
            'step' => $step,
            'serviceType' => $serviceType,
            'service' => $service,
            'departures' => $departures,
            'packages' => TravelPackage::published()->with(['translations', 'departures'])->latest()->take(6)->get(),
            'hotelOffers' => HotelOffer::with('currency')->latest()->take(4)->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->get(),
            'old' => old(),
            'requestRef' => 'bk-'.Str::lower(Str::random(12)),
        ]);
    }

    public function store(StoreBookingRequest $request)
    {
        $data = $request->validated();

        if (empty($data['idempotency_key'])) {
            $data['idempotency_key'] = $request->session()->get('madar.idempotency_key', Str::uuid()->toString());
        }

        $result = $this->createRequest->handle($data);
        $bookingRequest = $result['result'];
        $request->session()->forget('madar.idempotency_key');

        return redirect()->route('booking.confirmation', [
            'locale' => app()->getLocale(),
            'reference' => $bookingRequest->public_reference,
        ])
            ->with('success', __('messages.request_received'));
    }

    public function confirmation(string $localeOrReference, ?string $reference = null)
    {
        // Routes may be linked with or without the optional locale prefix.
        $reference ??= $localeOrReference;

        $bookingRequest = \App\Models\BookingRequest::with(['customer', 'booking'])
            ->where('public_reference', $reference)
            ->firstOrFail();

        return view('public.booking.confirmation', ['request' => $bookingRequest]);
    }

    private function resolveService(string $type, int $id): mixed
    {
        if (! $id) {
            return null;
        }

        return match ($type) {
            'package' => TravelPackage::published()->with('translations')->find($id),
            'flight' => (fn () => ($offer = FlightOffer::with('currency')->find($id)) && ! madar_is_demo_offer($offer) ? $offer : null)(),
            'hotel' => HotelOffer::with('currency')->find($id),
            'service' => ServiceProduct::where('status', 'active')->find($id),
            default => null,
        };
    }
}
