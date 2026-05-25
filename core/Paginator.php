<?php


class Paginator {
    
    public $limit;
    public $page;
    public $total_records;
    public $total_pages;
    public $offset;

    public function __construct($total_records, $limit = 10, $page = 1) {
        $this->total_records = $total_records;
        $this->limit = $limit;
        $this->page = $page > 0 ? $page : 1;
        
        $this->total_pages = ceil($this->total_records / $this->limit);
        if ($this->page > $this->total_pages && $this->total_pages > 0) {
            $this->page = $this->total_pages;
        }
        
        $this->offset = ($this->page - 1) * $this->limit;
    }

    public function getOffset() {
        return $this->offset;
    }

    public function getLimit() {
        return $this->limit;
    }

    public function links($base_url) {
        $html = '<ul class="pagination">';
        for ($i = 1; $i <= $this->total_pages; $i++) {
            $active = ($i == $this->page) ? 'active' : '';
            $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $base_url . '&p=' . $i . '">' . $i . '</a></li>';
        }
        $html .= '</ul>';
        return $html;
    }
}