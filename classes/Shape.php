<?php

abstract class Shape
{
    protected $id;
    protected $type;
    protected $x;
    protected $y;
    protected $size;
    protected $color;

    public function __construct(
        $id,
        $type,
        $x,
        $y,
        $size,
        $color
    ) {
        $this->id = $id;
        $this->type = $type;
        $this->x = $x;
        $this->y = $y;
        $this->size = $size;
        $this->color = $color;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getType()
    {
        return $this->type;
    }

    public function getX()
    {
        return $this->x;
    }

    public function getY()
    {
        return $this->y;
    }

    public function getSize()
    {
        return $this->size;
    }

    public function getColor()
    {
        return $this->color;
    }

    public function setX($x)
    {
        $this->x = $x;
    }

    public function setY($y)
    {
        $this->y = $y;
    }

    public function setSize($size)
    {
        $this->size = max(5, $size);
    }

    public function setColor($color)
    {
        $this->color = $color;
    }

    public function move($dx, $dy)
    {
        $this->x += $dx;
        $this->y += $dy;
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'x' => $this->x,
            'y' => $this->y,
            'size' => $this->size,
            'color' => $this->color,
        ];
    }
}
