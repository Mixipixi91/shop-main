<?php

require_once('vendor/autoload.php');
require_once('UsersDatabase.php');
require_once('CartItem.php');

class Database
{
    public $pdo;

    private $UsersDatabase;

    function getUsersDatabase()
    {
        return $this->UsersDatabase;
    }

    function __construct()
    {
        $host = $_ENV['HOST'];
        $db = $_ENV['DB'];
        $user = $_ENV['USER'];
        $password = $_ENV['PASSWORD'];
        $port = $_ENV['PORT'];

        $dsn = "mysql:host=$host:$port;dbname=$db";
        $this->pdo = new PDO($dsn, $user, $password);
        $this->initDatabase();
        $this->UsersDatabase = new UsersDatabase($this->pdo);
        $this->UsersDatabase->setupUsers();
    }

    function initDatabase()
    {
        $this->pdo->query('CREATE TABLE IF NOT EXISTS Category (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50),
        description VARCHAR(255)           
        )');

        $this->pdo->query('CREATE TABLE IF NOT EXISTS Products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(50),
        price INT,
        stockLevel INT,
        description VARCHAR(600),
        gameVersion VARCHAR(50),
        popularityFactor INT DEFAULT 0,
        imageURL VARCHAR(200),
        categoryId INT,
        FOREIGN KEY (categoryId) REFERENCES Category(id) ON DELETE CASCADE
        )');

        $this->pdo->query('CREATE TABLE IF NOT EXISTS CartItem (
        id INT AUTO_INCREMENT PRIMARY KEY,
        productId INT,
        quantity INT,
        addedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        sessionId VARCHAR(50),
        userId INT NULL,
        FOREIGN KEY (productId) REFERENCES Products(id) ON DELETE CASCADE 
        )');
    }

    function getProduct($id)
    {
        $query = $this->pdo->prepare("SELECT * FROM Products WHERE id = :id");
        $query->execute(['id' => $id]);
        $query->setFetchMode(PDO::FETCH_CLASS, 'Product');
        return $query->fetch();
    }

    function getAllProducts($sortCol = "id", $sortOrder = "asc")
    {
        if (!in_array($sortCol, ["id", "title", "categoryId", "price", "stocklevel"])) {
            $sortCol = "id";
        }
        if (!in_array($sortOrder, ["asc", "desc"])) {
            $sortOrder = "asc";
        }

        $query = $this->pdo->query("SELECT * FROM Products ORDER BY $sortCol $sortOrder");
        return $query->fetchAll(PDO::FETCH_CLASS, "Product");
    }

    function getPopProducts()
    {
        $query = $this->pdo->query("SELECT * FROM Products ORDER BY popularityFactor DESC LIMIT 10");
        return $query->fetchAll(PDO::FETCH_CLASS, 'Product');
    }

    function getProducts($id)
    {
        if ($id == '') {
            $query = $this->pdo->query("SELECT * FROM  Products");
            return $query->fetchAll(PDO::FETCH_UNIQUE, 'Product');
        }
        $query = $this->pdo->prepare("SELECT * FROM Products WHERE id = :id");
        $query->execute(['id' => $id]);
        return $query->fetchAll(PDO::FETCH_UNIQUE, 'Product');
    }

    function getCategories($catName, $sortCol, $sortOrder)
    {
        if (!in_array($sortCol, ["id", "title", "price", "stocklevel"])) {
            $sortCol = "id";
        }
        if (!in_array($sortOrder, ["asc", "desc"])) {
            $sortOrder = "asc";
        }

        if ($sortCol == "id") {
            $sortCol = "Products.id";
        }


        if ($catName == '') {
            $query = $this->pdo->query("SELECT * FROM Products ORDER BY $sortCol $sortOrder");
            return $query->fetchAll(PDO::FETCH_CLASS, 'Product');
        }
        $query = $this->pdo->prepare("SELECT Products.* FROM Products JOIN Category ON Category.id = Products.categoryId WHERE name = :name ORDER BY $sortCol $sortOrder");
        $query->execute(['name' => $catName]);
        return $query->fetchAll(PDO::FETCH_CLASS, 'Product');
    }

    function getCategoryById($id)
    {
        $query = $this->pdo->prepare("SELECT * FROM Category WHERE id = :id");
        $query->execute(['id' => $id]);
        $query->setFetchMode(PDO::FETCH_CLASS, 'Category');
        return $query->fetch();
    }

    function getAllCategories()
    {
        $data = $this->pdo->query('SELECT DISTINCT name FROM Category')->fetchAll(PDO::FETCH_COLUMN); // Behövde vara FETCH_COLUMN och inte CLASS för att hämta som string
        return $data;
    }

    function searchProducts($q, $sortCol, $sortOrder, $pageNo, $pageSize = 9)
    {
        if (!in_array($sortCol, ["title", "price"])) {
            $sortCol = "title";
        }
        if (!in_array($sortOrder, ["asc", "desc"])) {
            $sortOrder = "asc";
        }
        $pageNo = max(1, (int) $pageNo); // Tvingar till heltal och minst 1
        $sqlProducts = "SELECT * FROM Products WHERE title LIKE :q OR categoryName LIKE :q or description LIKE :q ORDER BY $sortCol $sortOrder";
        $sqlCount = str_replace("SELECT * FROM", "SELECT CEIL (COUNT(*)/$pageSize FROM", $sqlProducts);

        $offset = ($pageNo - 1) * $pageSize; // Start positionen

        $sqlProducts .= " LIMIT $offset, $pageSize"; // LIMIT 0, 9

        $query = $this->pdo->prepare($sqlProducts);
        $query->execute(['q' => "%$q%"]);
        $data = $query->fetchAll(PDO::FETCH_CLASS, 'Product');


        $query = $this->pdo->prepare($sqlCount);
        $query->execute(['q' => "%$q%"]);
        $num_pages = $query->fetchColumn();

        return ["data" => $data, "num_pages" => $num_pages];
    }

    function incrementPopularity($prodId)
    {
        $this->pdo->exec("UPDATE Products SET PopularityFactor = PopularityFactor + 1 WHERE Id = $prodId");
    }

    function getCartItems($userId, $sessionId)
    {
        $query = $this->pdo->prepare("SELECT CartItem.Id as id, CartItem.productId, CartItem.quantity, Products.title as productName, Products.price as productPrice, Products.price * CartItem.quantity as rowPrice FROM CartItem JOIN Products ON Products.id=CartItem.productId  WHERE userId=:userId or sessionId = :sessionId");
        $query->execute(['sessionId' => $sessionId, 'userId' => $userId]);

        return $query->fetchAll(PDO::FETCH_CLASS, 'CartItem');
    }

    function updateCartItem($userId, $sessionId, $productId, $quantity)
    {
        if ($quantity <= 0) {
            $query = $this->pdo->prepare("DELETE FROM CartItem WHERE (userId=:userId or sessionId=:sessionId) AND productId = :productId");
            $query->execute(['userId' => $userId, 'sessionId' => $sessionId, 'productId' => $productId]);
            return;
        }
        $query = $this->pdo->prepare("SELECT * FROM CartItem  WHERE (userId=:userId or sessionId=:sessionId) AND productId = :productId");
        $query->execute(['userId' => $userId, 'sessionId' => $sessionId, 'productId' => $productId]);
        if ($query->rowCount() == 0) {
            $query = $this->pdo->prepare("INSERT INTO CartItem (productId, quantity, sessionId, userId) VALUES (:productId, :quantity, :sessionId, :userId)");
            $query->execute(['userId' => $userId, 'sessionId' => $sessionId, 'productId' => $productId, 'quantity' => $quantity]);
        } else {
            $query = $this->pdo->prepare("UPDATE CartItem SET quantity = :quantity WHERE (userId=:userId or sessionId=:sessionId) AND productId = :productId");
            $query->execute(['userId' => $userId, 'sessionId' => $sessionId, 'productId' => $productId, 'quantity' => $quantity]);
        }
    }

    function clearCartForUser($userId, $session_id)
    {
        if ($userId) {
            $query = $this->pdo->prepare("DELETE FROM CartItem WHERE userId = :userId");
            $query->execute(['userId' => $userId]);
        } else {
            $query = $this->pdo->prepare("DELETE FROM CartItem WHERE sessionId = :sessionId");
            $query->execute(['sessionId' => $session_id]);
        }
    }

}
?>