<?php

namespace App\View\Components\common;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Paginator extends Component
{
    /**
     * The total number of pages.
     */
    public int $totalPages;

    /**
     * The current page number.
     */
    public int $currentPage;

    /**
     * The base URL for the pagination links.
     */
    public string $baseUrl;

    /**
     * The query parameter name for the page number.
     */
    public string $pageArg;

    /**
     * Create a new component instance.
     */
    public function __construct($totalPages = 0, $currentPage = 1, $baseUrl = '', $pageArg = 'page')
    {
        //
        $this->totalPages = $totalPages ?? 0;
        $this->currentPage = $currentPage;
        $this->baseUrl = $baseUrl;
        $this->pageArg = $pageArg;
    }

    public function isFirstPage(): bool
    {
        return $this->currentPage <= 1;
    }

    public function isLastPage(): bool
    {
        return $this->currentPage >= $this->totalPages;
    }

    public function previousPage(): int
    {
        return max(1, $this->currentPage - 1);
    }

    public function nextPage(): int
    {
        return min($this->totalPages, $this->currentPage + 1);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.common.paginator', [
            'totalPages' => $this->totalPages,
            'currentPage' => $this->currentPage,
            'baseUrl' => $this->baseUrl,
        ]);
    }
}
