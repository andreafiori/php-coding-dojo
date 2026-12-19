<?php

namespace design_patterns\behavioral\state\book;

interface BookTitleStateInterface
{
    /**
     * Show title
     *
     * @param BookContext $context
     * @return mixed
     */
    public function showTitle(BookContext $context);
}