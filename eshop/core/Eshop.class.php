<?php
class Eshop
{
    private static $db;

    public static function init($cfg)
    {
        $dsn = 'mysql:host=' . $cfg['HOST'] . ';dbname=' . $cfg['NAME'] . ';charset=utf8mb4';
        self::$db = new PDO($dsn, $cfg['USER'], $cfg['PASS']);
        self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    private static function call($sql, $params = [])
    {
        $stmt = self::$db->prepare($sql);
        $stmt->execute($params);
        $rows = [];
        if ($stmt->columnCount() > 0) {
            $rows = $stmt->fetchAll();
        }
        $stmt->closeCursor();
        return $rows;
    }

    private static function iterator($items)
    {
        return new IteratorIterator(new ArrayIterator($items));
    }

    public static function addItemToCatalog(Book $book)
    {
        try {
            self::call('CALL spAddItemToCatalog(?, ?, ?, ?)', [
                $book->title, $book->author, $book->price, $book->pubyear
            ]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function getItemsFromCatalog()
    {
        $books = [];
        $rows = self::call('CALL spGetCatalog()');
        foreach ($rows as $r) {
            $books[] = new Book($r['title'], $r['author'], $r['price'], $r['pubyear'], $r['id']);
        }
        return self::iterator($books);
    }

    public static function addItemToBasket($id)
    {
        Basket::add($id);
        Basket::save();
    }

    public static function removeItemFromBasket($id)
    {
        Basket::remove($id);
        Basket::save();
    }

    public static function countItemsInBasket()
    {
        return Basket::count();
    }

    public static function getItemsFromBasket()
    {
        $quantities = Basket::getItems();
        $books = [];
        if (count($quantities) > 0) {
            $ids = implode(',', array_keys($quantities));
            $rows = self::call('CALL spGetItemsForBasket(?)', [$ids]);
            foreach ($rows as $r) {
                $books[] = new Book($r['title'], $r['author'], $r['price'], $r['pubyear'], $r['id'], $quantities[$r['id']]);
            }
        }
        return self::iterator($books);
    }

    public static function saveOrder(Order $order)
    {
        $items = Basket::getItems();
        if (count($items) == 0) {
            return false;
        }
        $order->id = Basket::getOrderId();
        try {
            self::$db->beginTransaction();
            self::call('CALL spSaveOrder(?, ?, ?, ?, ?)', [
                $order->id, $order->customer, $order->email, $order->phone, $order->address
            ]);
            foreach ($items as $itemId => $quantity) {
                self::call('CALL spSaveOrderedItems(?, ?, ?)', [$order->id, $itemId, $quantity]);
            }
            self::$db->commit();
        } catch (PDOException $e) {
            if (self::$db->inTransaction()) {
                self::$db->rollBack();
            }
            return false;
        }
        Basket::create();
        return true;
    }

    public static function getOrders()
    {
        $orders = [];
        $rows = self::call('CALL spGetOrders()');
        foreach ($rows as $r) {
            $order = new Order($r['customer'], $r['email'], $r['phone'], $r['address'], $r['order_id'], $r['created']);
            $order->items = self::getOrderedItems($order->id);
            $orders[] = $order;
        }
        return self::iterator($orders);
    }

    private static function getOrderedItems($orderId)
    {
        $books = [];
        $rows = self::call('CALL spGetOrderedItems(?)', [$orderId]);
        foreach ($rows as $r) {
            $books[] = new Book($r['title'], $r['author'], $r['price'], $r['pubyear'], $r['id'], $r['quantity']);
        }
        return $books;
    }

    public static function createHash($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function userAdd(User $user)
    {
        if (self::userCheck($user)) {
            return false;
        }
        try {
            self::call('CALL spSaveAdmin(?, ?, ?)', [
                $user->login, self::createHash($user->password), $user->email
            ]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function userCheck(User $user)
    {
        $rows = self::call('CALL spGetAdmin(?)', [$user->login]);
        return count($rows) > 0;
    }

    public static function userGet(User $user)
    {
        $rows = self::call('CALL spGetAdmin(?)', [$user->login]);
        if (count($rows) == 0) {
            return null;
        }
        $r = $rows[0];
        return new User($r['login'], $r['password'], $r['email'], $r['id'], $r['created']);
    }

    public static function hasAdmins()
    {
        $count = self::$db->query('SELECT COUNT(*) FROM admins')->fetchColumn();
        return $count > 0;
    }

    public static function isAdmin()
    {
        return isset($_SESSION['admin']);
    }

    public static function logIn(User $user)
    {
        session_regenerate_id(true);
        $_SESSION['admin'] = $user->login;
    }

    public static function logOut()
    {
        unset($_SESSION['admin']);
        session_destroy();
    }
}
