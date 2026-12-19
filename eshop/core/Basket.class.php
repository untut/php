<?php
class Basket
{
    private static $basket = [];

    public static function init()
    {
        if (isset($_COOKIE['eshop'])) {
            self::read();
        } else {
            self::create();
        }
    }

    public static function create()
    {
        self::$basket = ['order-id' => uniqid()];
        self::save();
    }

    public static function read()
    {
        $data = json_decode($_COOKIE['eshop'], true);
        if (!is_array($data) || !isset($data['order-id'])) {
            self::create();
            return;
        }
        self::$basket = ['order-id' => $data['order-id']];
        foreach ($data as $id => $quantity) {
            if ($id != 'order-id' && (int)$id > 0 && (int)$quantity > 0) {
                self::$basket[(int)$id] = (int)$quantity;
            }
        }
    }

    public static function add($id)
    {
        if (isset(self::$basket[$id])) {
            self::$basket[$id] = self::$basket[$id] + 1;
        } else {
            self::$basket[$id] = 1;
        }
    }

    public static function remove($id)
    {
        unset(self::$basket[$id]);
    }

    public static function save()
    {
        $value = json_encode(self::$basket);
        setcookie('eshop', $value, time() + 60 * 60 * 24 * 30, '/');
        $_COOKIE['eshop'] = $value;
    }

    public static function getOrderId()
    {
        return self::$basket['order-id'];
    }

    public static function getItems()
    {
        $items = self::$basket;
        unset($items['order-id']);
        return $items;
    }

    public static function count()
    {
        return array_sum(self::getItems());
    }
}
