<?php
// database.php - Database configuration for FishGuard

// ============================================
// DATABASE CONFIGURATION
// ============================================

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'fishguard_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Enable error reporting for development (disable in production)
define('DB_DEBUG_MODE', true);

class Database {
    private static $instance = null;
    private $connection;
    private $connected = false;
    
    /**
     * Private constructor for singleton pattern
     */
    private function __construct() {
        $this->connect();
    }
    
    /**
     * Get database connection instance (Singleton)
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Establish database connection
     * @return bool
     */
    private function connect() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            $this->connected = true;
            
            if (DB_DEBUG_MODE) {
                error_log("Database connected successfully to " . DB_NAME);
            }
            return true;
            
        } catch (PDOException $e) {
            $this->connected = false;
            if (DB_DEBUG_MODE) {
                error_log("Database connection failed: " . $e->getMessage());
            }
            return false;
        }
    }
    
    /**
     * Get PDO connection
     * @return PDO|null
     */
    public function getConnection() {
        if (!$this->connected) {
            $this->connect();
        }
        return $this->connected ? $this->connection : null;
    }
    
    /**
     * Check if database is connected
     * @return bool
     */
    public function isConnected() {
        return $this->connected;
    }
    
    /**
     * Execute query with parameters
     * @param string $sql
     * @param array $params
     * @return PDOStatement|false
     */
    public function query($sql, $params = []) {
        if (!$this->connected) {
            return false;
        }
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            if (DB_DEBUG_MODE) {
                error_log("Query failed: " . $e->getMessage());
                error_log("SQL: " . $sql);
            }
            return false;
        }
    }
    
    /**
     * Get single row
     * @param string $sql
     * @param array $params
     * @return array|null
     */
    public function fetchOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->fetch() : null;
    }
    
    /**
     * Get all rows
     * @param string $sql
     * @param array $params
     * @return array
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->fetchAll() : [];
    }
    
    /**
     * Get single value
     * @param string $sql
     * @param array $params
     * @return mixed
     */
    public function fetchValue($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->fetchColumn() : null;
    }
    
    /**
     * Insert data into table
     * @param string $table
     * @param array $data
     * @return int|false Last insert ID or false
     */
    public function insert($table, $data) {
        if (!$this->connected || empty($data)) {
            return false;
        }
        
        $fields = array_keys($data);
        $placeholders = array_fill(0, count($fields), '?');
        
        $sql = "INSERT INTO `$table` (`" . implode('`, `', $fields) . "`) VALUES (" . implode(', ', $placeholders) . ")";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute(array_values($data));
            return (int)$this->connection->lastInsertId();
        } catch (PDOException $e) {
            if (DB_DEBUG_MODE) {
                error_log("Insert failed: " . $e->getMessage());
                error_log("SQL: " . $sql);
            }
            return false;
        }
    }
    
    /**
     * Update data in table
     * @param string $table
     * @param array $data
     * @param string $where
     * @param array $whereParams
     * @return int|false Number of affected rows or false
     */
    public function update($table, $data, $where, $whereParams = []) {
        if (!$this->connected || empty($data)) {
            return false;
        }
        
        $set = [];
        foreach (array_keys($data) as $field) {
            $set[] = "`$field` = ?";
        }
        
        $sql = "UPDATE `$table` SET " . implode(', ', $set) . " WHERE $where";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $params = array_merge(array_values($data), $whereParams);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            if (DB_DEBUG_MODE) {
                error_log("Update failed: " . $e->getMessage());
                error_log("SQL: " . $sql);
            }
            return false;
        }
    }
    
    /**
     * Delete data from table
     * @param string $table
     * @param string $where
     * @param array $params
     * @return int|false Number of affected rows or false
     */
    public function delete($table, $where, $params = []) {
        if (!$this->connected) {
            return false;
        }
        
        $sql = "DELETE FROM `$table` WHERE $where";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            if (DB_DEBUG_MODE) {
                error_log("Delete failed: " . $e->getMessage());
                error_log("SQL: " . $sql);
            }
            return false;
        }
    }
    
    /**
     * Get last insert ID
     * @return int
     */
    public function lastInsertId() {
        return $this->connection ? (int)$this->connection->lastInsertId() : 0;
    }
    
    /**
     * Begin transaction
     * @return bool
     */
    public function beginTransaction() {
        return $this->connection ? $this->connection->beginTransaction() : false;
    }
    
    /**
     * Commit transaction
     * @return bool
     */
    public function commit() {
        return $this->connection ? $this->connection->commit() : false;
    }
    
    /**
     * Rollback transaction
     * @return bool
     */
    public function rollback() {
        return $this->connection ? $this->connection->rollBack() : false;
    }
    
    /**
     * Escape string for safe use in queries
     * @param string $string
     * @return string
     */
    public function escape($string) {
        return $this->connection ? $this->connection->quote($string) : addslashes($string);
    }
    
    /**
     * Get table prefix or perform other setup
     * @return bool
     */
    public function ping() {
        try {
            $this->query("SELECT 1");
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}

// ============================================
// GLOBAL PDO CONNECTION FOR BACKWARD COMPATIBILITY
// ============================================

// Create global $pdo variable for existing code
$pdo = null;
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    if (DB_DEBUG_MODE) {
        // Silent success - don't output anything
    }
} catch (PDOException $e) {
    $pdo = null;
    if (DB_DEBUG_MODE) {
        error_log("Global PDO connection failed: " . $e->getMessage());
    }
}

// ============================================
// HELPER FUNCTIONS (Backward Compatibility)
// ============================================

/**
 * Get database connection using singleton
 * @return PDO|null
 */
function getDBConnection() {
    $db = Database::getInstance();
    return $db->getConnection();
}

/**
 * Execute query with parameters (backward compatible)
 * @param string $sql
 * @param array $params
 * @return PDOStatement|false
 */
function dbQuery($sql, $params = []) {
    return Database::getInstance()->query($sql, $params);
}

/**
 * Fetch single row
 * @param string $sql
 * @param array $params
 * @return array|null
 */
function dbFetchOne($sql, $params = []) {
    return Database::getInstance()->fetchOne($sql, $params);
}

/**
 * Fetch all rows
 * @param string $sql
 * @param array $params
 * @return array
 */
function dbFetchAll($sql, $params = []) {
    return Database::getInstance()->fetchAll($sql, $params);
}

/**
 * Fetch single value
 * @param string $sql
 * @param array $params
 * @return mixed
 */
function dbFetchValue($sql, $params = []) {
    return Database::getInstance()->fetchValue($sql, $params);
}

/**
 * Insert data into table
 * @param string $table
 * @param array $data
 * @return int|false
 */
function dbInsert($table, $data) {
    return Database::getInstance()->insert($table, $data);
}

/**
 * Update data in table
 * @param string $table
 * @param array $data
 * @param string $where
 * @param array $whereParams
 * @return int|false
 */
function dbUpdate($table, $data, $where, $whereParams = []) {
    return Database::getInstance()->update($table, $data, $where, $whereParams);
}

/**
 * Delete data from table
 * @param string $table
 * @param string $where
 * @param array $params
 * @return int|false
 */
function dbDelete($table, $where, $params = []) {
    return Database::getInstance()->delete($table, $where, $params);
}

/**
 * Get last insert ID
 * @return int
 */
function dbLastInsertId() {
    return Database::getInstance()->lastInsertId();
}

/**
 * Begin transaction
 * @return bool
 */
function dbBeginTransaction() {
    return Database::getInstance()->beginTransaction();
}

/**
 * Commit transaction
 * @return bool
 */
function dbCommit() {
    return Database::getInstance()->commit();
}

/**
 * Rollback transaction
 * @return bool
 */
function dbRollback() {
    return Database::getInstance()->rollback();
}

// ============================================
// SIMPLIFIED TABLE STRUCTURE (Working Version)
// ============================================

/**
 * Function to create all required tables
 * Call this function to initialize database tables
 */
function createDatabaseTables() {
    global $pdo;
    
    if (!$pdo) {
        if (DB_DEBUG_MODE) {
            echo "Database connection not available. Please check your database credentials.";
        }
        return false;
    }
    
    $sqlQueries = [
        // Users table
        "CREATE TABLE IF NOT EXISTS `users` (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `email` VARCHAR(100) NOT NULL UNIQUE,
            `phone` VARCHAR(20) DEFAULT NULL,
            `password` VARCHAR(255) NOT NULL,
            `role` ENUM('user', 'gov', 'admin') DEFAULT 'user',
            `is_active` TINYINT(1) DEFAULT 1,
            `email_verified` TINYINT(1) DEFAULT 0,
            `verification_token` VARCHAR(255) DEFAULT NULL,
            `reset_token` VARCHAR(255) DEFAULT NULL,
            `reset_expires` DATETIME DEFAULT NULL,
            `profile_image` VARCHAR(255) DEFAULT NULL,
            `address` TEXT DEFAULT NULL,
            `last_login` DATETIME DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_role (role),
            INDEX idx_status (is_active)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Reports table
        "CREATE TABLE IF NOT EXISTS `reports` (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `title` VARCHAR(255) NOT NULL,
            `description` TEXT NOT NULL,
            `location` VARCHAR(255) NOT NULL,
            `latitude` DECIMAL(10, 8) DEFAULT NULL,
            `longitude` DECIMAL(11, 8) DEFAULT NULL,
            `incident_date` DATE NOT NULL,
            `incident_time` TIME DEFAULT NULL,
            `vessel_name` VARCHAR(255) DEFAULT NULL,
            `vessel_type` VARCHAR(100) DEFAULT NULL,
            `violation_type` VARCHAR(100) NOT NULL,
            `evidence_image` VARCHAR(255) DEFAULT NULL,
            `evidence_video` VARCHAR(255) DEFAULT NULL,
            `additional_evidence` TEXT DEFAULT NULL,
            `status` ENUM('pending', 'investigating', 'resolved', 'rejected') DEFAULT 'pending',
            `admin_notes` TEXT DEFAULT NULL,
            `resolved_at` DATETIME DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            INDEX idx_user (user_id),
            INDEX idx_status (status),
            INDEX idx_date (incident_date),
            INDEX idx_location (location)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Report comments table
        "CREATE TABLE IF NOT EXISTS `report_comments` (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `report_id` INT NOT NULL,
            `user_id` INT NOT NULL,
            `comment` TEXT NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`report_id`) REFERENCES `reports`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            INDEX idx_report (report_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Report status history table
        "CREATE TABLE IF NOT EXISTS `report_status_history` (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `report_id` INT NOT NULL,
            `old_status` VARCHAR(50) DEFAULT NULL,
            `new_status` VARCHAR(50) NOT NULL,
            `changed_by` INT NOT NULL,
            `notes` TEXT DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`report_id`) REFERENCES `reports`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`changed_by`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            INDEX idx_report (report_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Contact messages table
        "CREATE TABLE IF NOT EXISTS `contact_messages` (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `email` VARCHAR(100) NOT NULL,
            `subject` VARCHAR(255) NOT NULL,
            `message` TEXT NOT NULL,
            `status` ENUM('unread', 'read', 'replied') DEFAULT 'unread',
            `admin_reply` TEXT DEFAULT NULL,
            `replied_at` DATETIME DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Activity logs table
        "CREATE TABLE IF NOT EXISTS `activity_logs` (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT DEFAULT NULL,
            `action` VARCHAR(255) NOT NULL,
            `ip_address` VARCHAR(45) DEFAULT NULL,
            `user_agent` TEXT DEFAULT NULL,
            `details` TEXT DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user (user_id),
            INDEX idx_action (action),
            INDEX idx_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Notifications table
        "CREATE TABLE IF NOT EXISTS `notifications` (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `user_id` INT NOT NULL,
            `type` VARCHAR(50) NOT NULL,
            `title` VARCHAR(255) NOT NULL,
            `message` TEXT NOT NULL,
            `is_read` TINYINT(1) DEFAULT 0,
            `link` VARCHAR(255) DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            INDEX idx_user (user_id),
            INDEX idx_read (is_read)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // Violation types table
        "CREATE TABLE IF NOT EXISTS `violation_types` (
            `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `description` TEXT DEFAULT NULL,
            `penalty` TEXT DEFAULT NULL,
            `is_active` TINYINT(1) DEFAULT 1,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_name (name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
    
    $success = true;
    foreach ($sqlQueries as $sql) {
        try {
            $pdo->exec($sql);
        } catch (PDOException $e) {
            if (DB_DEBUG_MODE) {
                error_log("Table creation error: " . $e->getMessage());
            }
            $success = false;
        }
    }
    
    if ($success && DB_DEBUG_MODE) {
        error_log("All database tables created successfully");
    }
    
    return $success;
}

/**
 * Function to insert sample/demo data
 */
function insertSampleData() {
    global $pdo;
    
    if (!$pdo) {
        return false;
    }
    
    // Check if users already exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    
    if ($userCount == 0) {
        $sampleData = [
            "INSERT INTO `users` (`name`, `email`, `phone`, `password`, `role`, `email_verified`, `is_active`) VALUES
            ('Admin User', 'admin@fishguard.org', '+1234567890', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'admin', 1, 1),
            ('Marine Authority', 'gov@fishguard.org', '+1234567891', '" . password_hash('gov123', PASSWORD_DEFAULT) . "', 'gov', 1, 1),
            ('John Citizen', 'user@example.com', '+1234567892', '" . password_hash('user123', PASSWORD_DEFAULT) . "', 'user', 1, 1)",
            
            "INSERT INTO `violation_types` (`name`, `description`, `penalty`) VALUES
            ('Illegal Net Fishing', 'Use of banned fishing nets or illegal mesh sizes', 'Fine up to $50,000 and vessel seizure'),
            ('Fishing Without License', 'Operating without valid fishing permit', 'Fine up to $10,000'),
            ('Protected Species Catch', 'Catching endangered or protected marine species', 'Fine up to $100,000 and imprisonment'),
            ('Fishing in Restricted Zone', 'Fishing in marine protected areas or closed seasons', 'Fine up to $25,000')"
        ];
        
        foreach ($sampleData as $sql) {
            try {
                $pdo->exec($sql);
            } catch (PDOException $e) {
                if (DB_DEBUG_MODE) {
                    error_log("Sample data insertion error: " . $e->getMessage());
                }
            }
        }
    }
    
    return true;
}

// ============================================
// AUTO-INITIALIZATION (Uncomment to enable)
// ============================================
/*
if ($pdo) {
    createDatabaseTables();
    insertSampleData();
}
*/

// ============================================
// TEST CONNECTION (Uncomment for testing)
// ============================================
/*
if ($pdo) {
    echo "✅ Database connected successfully to " . DB_NAME . "<br>";
    echo "📊 Database is ready to use";
} else {
    echo "❌ Database connection failed!<br>";
    echo "Please check your database credentials in config/database.php";
}
*/
?>