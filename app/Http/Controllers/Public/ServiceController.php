<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ServiceProduct;
use App\Models\ServiceType;

final class ServiceController extends Controller
{
    public function index()
    {
        $types = ServiceType::where('is_active', true)->orderBy('name')->get();
        $services = ServiceProduct::where('status', 'active')
            ->with('serviceType')
            ->get()
            ->groupBy('service_type_id');

        return view('public.services.index', compact('types', 'services'));
    }

    public function show(ServiceProduct $service)
    {
        abort_unless($service->status === 'active', 404);
        $service->load(['serviceType', 'currency']);
        $related = ServiceProduct::where('service_type_id', $service->service_type_id)
            ->where('status', 'active')
            ->where('id', '!=', $service->id)
            ->limit(4)
            ->get();

        return view('public.services.show', compact('service', 'related'));
    }
}
