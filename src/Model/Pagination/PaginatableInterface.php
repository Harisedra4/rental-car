<?php

namespace App\Model\Pagination;

use App\DTO\Pagination\Pagination;

interface PaginatableInterface
{

    public function paginateCollection(Criteria $criteria, int $page, int $itemPerPage, string $listPath): Pagination;

}