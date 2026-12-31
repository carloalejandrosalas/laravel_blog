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
     * Create a new component instance.
     */
    public function __construct(
        $totalPages = 0,
        /**
         * The current page number.
         */
        public int $currentPage = 1,
        /**
         * The base URL for the pagination links.
         */
        public string $baseUrl = '',
        /**
         * The query parameter name for the page number.
         */
        public string $pageArg = 'page',

        /**
         * The message to display when there are no pages.
         */
        public string $emptyMessage = 'No pages available',
    ) {
        $this->totalPages = $totalPages ?? 0;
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
            'pageArg' => $this->pageArg,
            'emptyMessage' => $this->emptyMessage,
        ]);
    }
}
