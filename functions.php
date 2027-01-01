<?php
require_once 'security.php';
require_once 'db.php';

// Shared by every class below
abstract class Model {
    protected $conn;

    public function __construct() {
        $this->conn = (new Database())->connect();
    }

    protected function run($query, $params = []) {
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt;
    }

    // Runs a delete. Returns false when other records still use the row.
    protected function tryDelete($query, $id) {
        try {
            return $this->run($query, [$id])->rowCount() > 0;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }
}

class User extends Model {
    // New accounts are always customers. An admin can change the role later.
    public function register($name, $email, $password) {
        try {
            $this->run(
                "INSERT INTO users (Name, Email, Password, Role) VALUES (?, ?, ?, 'Customer')",
                [$name, $email, password_hash($password, PASSWORD_DEFAULT)]
            );
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false; // email already used
            }
            throw $e;
        }
    }

    public function login($email, $password) {
        $user = $this->run("SELECT * FROM users WHERE Email = ?", [$email])->fetch();
        return $user && password_verify($password, $user['Password']) ? $user : false;
    }

    public function getAllUsers() {
        return $this->run("SELECT UserID, Name, Email, Role FROM users ORDER BY UserID")->fetchAll();
    }

    public function setRole($userID, $role) {
        $this->run("UPDATE users SET Role = ? WHERE UserID = ?", [$role, $userID]);
    }

    public function delete($userID) {
        return $this->tryDelete("DELETE FROM users WHERE UserID = ?", $userID);
    }
}

class Category extends Model {
    public function getAll() {
        return $this->run("SELECT * FROM categories ORDER BY CategoryName")->fetchAll();
    }

    public function add($name) {
        $this->run("INSERT INTO categories (CategoryName) VALUES (?)", [$name]);
    }

    public function rename($categoryID, $name) {
        $this->run("UPDATE categories SET CategoryName = ? WHERE CategoryID = ?", [$name, $categoryID]);
    }

    public function delete($categoryID) {
        return $this->tryDelete("DELETE FROM categories WHERE CategoryID = ?", $categoryID);
    }
}

class Product extends Model {
    public function getAllProducts() {
        return $this->run(
            "SELECT p.ProductID, p.Name, p.Description, p.Price, p.Stock, p.CategoryID, c.CategoryName
             FROM products p LEFT JOIN categories c ON p.CategoryID = c.CategoryID
             ORDER BY p.Name"
        )->fetchAll();
    }

    public function getProductById($productID) {
        return $this->run("SELECT * FROM products WHERE ProductID = ?", [$productID])->fetch();
    }

    public function add($name, $description, $price, $stock, $categoryID) {
        $this->run(
            "INSERT INTO products (Name, Description, Price, Stock, CategoryID) VALUES (?, ?, ?, ?, ?)",
            [$name, $description, $price, $stock, $categoryID]
        );
    }

    public function update($productID, $name, $description, $price, $stock, $categoryID) {
        $this->run(
            "UPDATE products SET Name = ?, Description = ?, Price = ?, Stock = ?, CategoryID = ? WHERE ProductID = ?",
            [$name, $description, $price, $stock, $categoryID, $productID]
        );
    }

    public function delete($productID) {
        return $this->tryDelete("DELETE FROM products WHERE ProductID = ?", $productID);
    }

    // Turns the cart (product ID => quantity) into rows with current prices
    public function getCartRows($cart) {
        $rows = [];
        foreach ($cart as $productID => $quantity) {
            $product = $this->getProductById($productID);
            if ($product) {
                $product['Quantity'] = $quantity;
                $product['Subtotal'] = $product['Price'] * $quantity;
                $rows[] = $product;
            }
        }
        return $rows;
    }
}

class Order extends Model {
    // Saves the order and its items, and reduces stock. Either all of it happens or none of it.
    // Returns an error message, or null when the order was placed.
    public function place($userID, $cart) {
        ksort($cart); // always lock products in the same order
        $this->conn->beginTransaction();
        try {
            $items = [];
            $total = 0;
            foreach ($cart as $productID => $quantity) {
                $product = $this->run("SELECT * FROM products WHERE ProductID = ? FOR UPDATE", [$productID])->fetch();
                if (!$product || $product['Stock'] < $quantity) {
                    $this->conn->rollBack();
                    return $product
                        ? "Only {$product['Stock']} of {$product['Name']} left in stock."
                        : 'A product in your cart is no longer available.';
                }
                $items[] = [$productID, $quantity, $product['Price']];
                $total += $product['Price'] * $quantity;
            }
            $this->run("INSERT INTO orders (UserID, TotalAmount) VALUES (?, ?)", [$userID, $total]);
            $orderID = $this->conn->lastInsertId();
            foreach ($items as [$productID, $quantity, $price]) {
                $this->run(
                    "INSERT INTO orderitems (OrderID, ProductID, Quantity, Price) VALUES (?, ?, ?, ?)",
                    [$orderID, $productID, $quantity, $price]
                );
                $this->run("UPDATE products SET Stock = Stock - ? WHERE ProductID = ?", [$quantity, $productID]);
            }
            $this->conn->commit();
            return null;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    public function getAllOrders() {
        return $this->run(
            "SELECT o.OrderID, u.Name AS Customer, o.TotalAmount, o.Status, o.OrderDate
             FROM orders o JOIN users u ON o.UserID = u.UserID
             ORDER BY o.OrderID DESC"
        )->fetchAll();
    }

    public function getUserOrders($userID) {
        return $this->run("SELECT * FROM orders WHERE UserID = ? ORDER BY OrderID DESC", [$userID])->fetchAll();
    }

    public function getOrderItems($orderID) {
        return $this->run(
            "SELECT p.Name, oi.Quantity, oi.Price
             FROM orderitems oi JOIN products p ON oi.ProductID = p.ProductID
             WHERE oi.OrderID = ?",
            [$orderID]
        )->fetchAll();
    }

    public function setStatus($orderID, $status) {
        $this->run("UPDATE orders SET Status = ? WHERE OrderID = ?", [$status, $orderID]);
    }
}

class Prescription extends Model {
    const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];

    // Checks the real file type and saves it under a new random name.
    // Returns an error message, or null when it was saved.
    public function upload($userID, $file) {
        if (!is_array($file) || ($file['error'] ?? null) !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
            return 'Please choose a file under 2 MB.';
        }
        $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::TYPES[$type])) {
            return 'Only JPG, PNG and PDF files are accepted.';
        }
        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[$type];
        if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
            return 'The file could not be saved. Please try again.';
        }
        $this->run("INSERT INTO prescriptions (UserID, FilePath) VALUES (?, ?)", [$userID, $name]);
        return null;
    }

    public function getById($prescriptionID) {
        return $this->run("SELECT * FROM prescriptions WHERE PrescriptionID = ?", [$prescriptionID])->fetch();
    }

    public function getUserPrescriptions($userID) {
        return $this->run("SELECT * FROM prescriptions WHERE UserID = ? ORDER BY PrescriptionID DESC", [$userID])->fetchAll();
    }

    public function getAll() {
        return $this->run(
            "SELECT p.*, u.Name AS Customer
             FROM prescriptions p JOIN users u ON p.UserID = u.UserID
             ORDER BY p.PrescriptionID DESC"
        )->fetchAll();
    }

    public function setStatus($prescriptionID, $status) {
        $this->run("UPDATE prescriptions SET Status = ? WHERE PrescriptionID = ?", [$status, $prescriptionID]);
    }
}
