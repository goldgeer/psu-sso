<?php

namespace App\Core\v5\Util\Response;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseResponse implements Responsable
{
    protected array $meta = [
        'count' => 1,
        'current_page' => 1,
        'item_per_page' => 1,
        'last_page' => 1,
    ];

    protected array $headers = [];
    abstract protected function response();

    public function withHeader(string $key, $value)
    {
        $this->headers[$key] = $value;
        return $this;
    }
    public function withMeta(LengthAwarePaginator $lengthAwarePaginator)
    {
        $this->meta = [
            'count' => $lengthAwarePaginator->count(),
            'current_page' => $lengthAwarePaginator->currentPage(),
            'item_per_page' => $lengthAwarePaginator->perPage(),
            'last_page' => $lengthAwarePaginator->lastPage(),
            'from' => $lengthAwarePaginator->firstItem(),
            'to' => $lengthAwarePaginator->lastItem(),
            'total_items' => $lengthAwarePaginator->total(),
        ];

        return $this;
    }

    public function toResponse($request)
    {
        return response()->json(
            [
                "data" => $this->response(),
                "code" => 200,
                "status" => true,
                "meta" => $this->meta,
            ],
            200,
            $this->headers
        );
    }
}
