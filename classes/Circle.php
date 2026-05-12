<?php

require_once __DIR__ . '/Shape.php';

class Circle extends Shape
{
    public function __construct(
        $id,
        $x,
        $y,
        $size,
        $color
    ) {
        parent::__construct($id, 'circle', $x, $y, $size, $color);
    }
}
