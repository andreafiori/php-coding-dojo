<?php

namespace design_patterns\structural\bridge\book;

abstract class BridgeBookImp {

    /**
     * @param $author
     * @return mixed
     */
    abstract function showAuthor($author);

    /**
     * @param $title
     * @return mixed
     */
    abstract function showTitle($title);
}
