<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceOrderRequest;
use App\Services\ServiceOrderService;

class ServiceOrderController extends Controller
{
    public function __invoke(StoreServiceOrderRequest $request, ServiceOrderService $service)
    {
        $created = $request->isMethod('post')
            ? $service->create($request->validated())
            : null;

        return view('sto', [
            'created' => $created,
            'orders'  => $service->last(10),
        ]);
    }
}