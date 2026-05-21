<?php
require_once 'config.php';

class Database {
    private $connection;
    private static $instance = null;
    
    // Singleton pattern - only one database connection
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    // Private constructor - establishes database connection
    private function __construct() {
        $this->connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if (!$this->connection) {
            die("Connection failed: " . mysqli_connect_error());
        }
        
        // Set charset to UTF-8
        mysqli_set_charset($this->connection, "utf8mb4");
    }
    
    // Get the database connection
    public function getConnection() {
        return $this->connection;
    }
    
    // Execute query and return result
    public function query($sql) {
        return mysqli_query($this->connection, $sql);
    }
    
    // Get last inserted ID
    public function lastInsertId() {
        return mysqli_insert_id($this->connection);
    }
    
    // Escape string to prevent SQL injection
    public function escape($string) {
        return mysqli_real_escape_string($this->connection, $string);
    }
    
    // Close connection when object is destroyed
    public function __destruct() {
        if ($this->connection) {
            mysqli_close($this->connection);
        }
    }
}

// Helper function to get database instance
function getDB() {
    return Database::getInstance()->getConnection();
}
?>