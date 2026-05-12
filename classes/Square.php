<?php

require_once __DIR__ . '/Shape.php';

class Square extends Shape
{
    public function __construct(
        $id,
        $x,
        $y,
        $size,
        $color
    ) {
        parent::__construct($id, 'square', $x, $y, $size, $color);
    }
}
