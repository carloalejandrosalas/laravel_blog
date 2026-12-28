<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Pagination service to calculate pagination details.
 */
class PaginationService
{
    /**
     * Items per page for pagination.
     */
    protected int $perPage = 15;

    /**
     * Current page number for pagination.
     */
    protected int $currentPage;

    /**
     * Total number of items for pagination.
     */
    protected int $totalItems;

    /**
     * Total number of pages for pagination.
     */
    protected int $totalPages;

    /**
     * Create a new class instance.
     */
    public function __construct(int $currentPage = 1, int $totalItems = 0, int $perPage = 15)
    {
        $this->currentPage = $currentPage;
        $this->totalItems = $totalItems;
        $this->perPage = $perPage;
        $this->totalPages = (int) ceil($totalItems / $this->perPage);
    }

    public function getPerPage(): int
    {
        return $this->perPage;
    }

    public function getCurrentPage(): int
    {
        return $this->currentPage;
    }

    public function getTotalItems(): int
    {
        return $this->totalItems;
    }

    public function getTotalPages(): int
    {
        return $this->totalPages;
    }

    public function getOffset(): int
    {
        return $this->currentPage > 1 ? ($this->currentPage - 1) * $this->perPage : 0;
    }
}
