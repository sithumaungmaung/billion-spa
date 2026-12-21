<?php

namespace App\Service;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CustomPaginator
{



    public static function paginate(Collection $records, int $perPage = 20, ?int $page = null): LengthAwarePaginator
    {
        $page = $page ?? LengthAwarePaginator::resolveCurrentPage();

         return new LengthAwarePaginator(
            $records->forPage($page, $perPage)->values(),
            $records->count(),
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
    }

}