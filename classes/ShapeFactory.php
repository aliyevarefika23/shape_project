<?php

require_once __DIR__ . '/Circle.php';
require_once __DIR__ . '/Square.php';

class ShapeFactory
{
    public static function fromArray(array $data)
    {
        $id = (string) ($data['id'] ?? uniqid('shape_', true));
        $type = strtolower((string) ($data['type'] ?? 'square'));
        $x = (float) ($data['x'] ?? 50);
        $y = (float) ($data['y'] ?? 50);
        $size = max(5, (float) ($data['size'] ?? 40));
        $color = (string) ($data['color'] ?? '#3b82f6');

        if ($type === 'circle') {
            return new Circle($id, $x, $y, $size, $color);
        }

        return new Square($id, $x, $y, $size, $color);
    }
}
