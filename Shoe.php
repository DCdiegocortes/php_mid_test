<?php

class Shoe
{

    private $brand;
    private $sizeStock = [];
    private Type $type;
    private $material;
    private $price;

    public function __construct($brand, array $sizeStock, Type $type, $material, $price)
    {
        if (empty($brand)) {
            throw new InvalidArgumentException("Value brand: cannot be empty");
        }
        if (empty($material)) {
            throw new InvalidArgumentException("Value material: cannot be empty");
        }
        if (!is_numeric($price)) {
            throw new InvalidArgumentException("value price: must be numeric");
        }
        if ($price <= 0) {
            throw new InvalidArgumentException("Value price: cannot be negative or 0");
        }
        if (empty($sizeStock)) {
            throw new InvalidArgumentException("Value sizeStock: cannot be empty");
        }
        $this->brand = $brand;
        $this->sizeStock = $sizeStock;
        $this->type = $type;
        $this->material = $material;
        $this->price = $price;
    }

    public function getBrand()
    {
        return $this->brand;
    }

    public function getSizeStock()
    {
        return $this->sizeStock;
    }

    public function getType(): Type
    {
        return $this->type;
    }

    public function getMaterial()
    {
        return $this->material;
    }

    public function getPrice()
    {
        return $this->price;
    }

}