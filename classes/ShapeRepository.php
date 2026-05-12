<?php

require_once __DIR__ . '/ShapeFactory.php';

class ShapeRepository
{
    private $filePath;

    public function __construct($filePath)
    {
        $this->filePath = $filePath;
    }

    /**
     * @return Shape[]
     */
    public function all()
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $raw = file_get_contents($this->filePath);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }

        $shapes = [];
        foreach ($decoded as $item) {
            if (is_array($item)) {
                $shapes[] = ShapeFactory::fromArray($item);
            }
        }

        return $shapes;
    }

    public function saveAll(array $shapes)
    {
        $asArray = array_map(
            static function ($shape) {
                return $shape->toArray();
            },
            $shapes
        );

        $json = json_encode($asArray, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->filePath, $json === false ? '[]' : $json);
    }
}
