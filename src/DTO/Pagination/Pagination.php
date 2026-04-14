<?php

namespace App\DTO\Pagination;


use phpDocumentor\Reflection\Types\Self_;

final class Pagination
{

    /**
     * @var int ITEM_PER_PAGE
     */
    const ITEM_PER_PAGE = 25;

    /**
     * @var array $items
     */
    protected $items;

    /**
     * @var int $currentPage
     */
    protected $currentPage;

    /**
     * @var int $totalItems
     */
    protected $totalItems;

    /**
     * @var int|null
     */
    protected $itemPerPage;
    /**
     * @var string|null
     */
    protected $listPath;

    public function __construct(array $items, int $currentPage, int $totalItems, ?int $itemPerPage = self::ITEM_PER_PAGE, ?string $listPath = '')
    {
        $this->items = $items;
        $this->currentPage = $currentPage;
        $this->totalItems = $totalItems;
        $this->itemPerPage = $itemPerPage;
        $this->listPath = $listPath;
    }

    public static function create(array $items, int $currentPage, int $totalItems): self
    {
        return new self($items, $currentPage, $totalItems);
    }

    /**
     * @return array
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * @return int
     */
    public function getCurrentPage(): int
    {
        return $this->currentPage;
    }


    public function getNextPage(): int
    {
        return ($this->currentPage + 1);
    }

    public function getPreviousPage(): int
    {
        return ($this->currentPage - 1);
    }

    /**
     * @return int
     */
    public function getFirstPage(): int
    {
        return 1;
    }

    /**
     * @return int
     */
    public function getLastPage(): int
    {
        return $this->getTotalPages();
    }

        /**
     * @return int
     */
    public function getTotalItems(): int
    {
        return $this->totalItems;
    }

    /**
     * @return int
     */
    public function getTotalPages(): int
    {
        return ceil($this->totalItems / $this->getItemPerPage());
    }

    public function setItemPerPage(?int $itemPerPage): Pagination
    {
        $this->itemPerPage = $itemPerPage;
        return $this;
    }

    public function getItemPerPage(): ?int
    {
        return $this->itemPerPage;
    }

    public function getListPath(): ?string
    {
        return $this->listPath;
    }

    public function setListPath(?string $listPath): Pagination
    {
        $this->listPath = $listPath;
        return $this;
    }

}
