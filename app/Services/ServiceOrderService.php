<?php

namespace App\Services;

use App\Validators\ServiceOrderValidator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ServiceOrderService
{
    public function __construct(private ServiceOrderValidator $validator)
    {
    }

    public function create(array $data): object
    {
        $this->validator->validate($data);

        $id = DB::table('service_orders')->insertGetId($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('service_orders')->find($id);
    }

    public function last(int $limit = 10): Collection
    {
        return DB::table('service_orders')->orderByDesc('id')->limit($limit)->get();
    }
}