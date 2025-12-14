<?php

namespace App;

/**
 * MySQL Database handler for storing sentiment analysis history
 * Alternative to SQLite - uses MySQL/MariaDB via phpMyAdmin
 */
class DatabaseMySQL
{
    private $pdo;
    private $host;
    private $dbname;
    private $username;
    private $password;

    public function __construct()
    {
        // Database configuration - update these values for your MySQL setup
        $this->host = 'localhost';
        $this->dbname = 'sentiment_analyzer'; // Database name
        $this->username = 'root'; // Default WAMP username
        $this->password = ''; // Default WAMP password (empty)
        
        $this->initializeDatabase();
    }

    /**
     * Initialize MySQL database connection and create tables if needed
     */
    private function initializeDatabase()
    {
        try {
            // Connect to MySQL server (without database first)
            $dsn = "mysql:host={$this->host};charset=utf8mb4";
            $this->pdo = new \PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            
            // Create database if it doesn't exist
            $this->pdo->exec("CREATE DATABASE IF NOT EXISTS `{$this->dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            // Now connect to the specific database
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $this->pdo = new \PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            
            // Create analyses table if it doesn't exist
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS analyses (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    text TEXT NOT NULL,
                    sentiment VARCHAR(50) NOT NULL,
                    confidence DECIMAL(5,4) DEFAULT 0.5000,
                    method VARCHAR(50) DEFAULT 'unknown',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_sentiment (sentiment),
                    INDEX idx_created_at (created_at)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            
        } catch (\PDOException $e) {
            error_log("MySQL Database initialization error: " . $e->getMessage());
            // Fallback: set to null so methods can handle gracefully
            $this->pdo = null;
        }
    }

    /**
     * Save analysis result to database
     */
    public function saveAnalysis(string $text, string $sentiment, float $confidence = 0.5, string $method = 'unknown'): bool
    {
        if (!$this->pdo) {
            return false;
        }

        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO analyses (text, sentiment, confidence, method)
                VALUES (:text, :sentiment, :confidence, :method)
            ");
            
            return $stmt->execute([
                ':text' => substr($text, 0, 1000), // Limit text length
                ':sentiment' => $sentiment,
                ':confidence' => $confidence,
                ':method' => $method
            ]);
        } catch (\PDOException $e) {
            error_log("Database save error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get statistics
     */
    public function getStatistics(): array
    {
        if (!$this->pdo) {
            return [
                'total' => 0,
                'positive' => 0,
                'negative' => 0,
                'neutral' => 0
            ];
        }

        try {
            $total = $this->pdo->query("SELECT COUNT(*) FROM analyses")->fetchColumn();
            
            $positive = $this->pdo->query(
                "SELECT COUNT(*) FROM analyses WHERE LOWER(sentiment) LIKE '%positive%'"
            )->fetchColumn();
            
            $negative = $this->pdo->query(
                "SELECT COUNT(*) FROM analyses WHERE LOWER(sentiment) LIKE '%negative%'"
            )->fetchColumn();
            
            $neutral = $this->pdo->query(
                "SELECT COUNT(*) FROM analyses WHERE LOWER(sentiment) LIKE '%neutral%'"
            )->fetchColumn();

            return [
                'total' => (int)$total,
                'positive' => (int)$positive,
                'negative' => (int)$negative,
                'neutral' => (int)$neutral
            ];
        } catch (\PDOException $e) {
            error_log("Database statistics error: " . $e->getMessage());
            return [
                'total' => 0,
                'positive' => 0,
                'negative' => 0,
                'neutral' => 0
            ];
        }
    }

    /**
     * Get recent analyses
     */
    public function getRecentAnalyses(int $limit = 10): array
    {
        if (!$this->pdo) {
            return [];
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM analyses
                ORDER BY created_at DESC
                LIMIT :limit
            ");
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Database fetch error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get average confidence by sentiment
     */
    public function getAverageConfidence(): array
    {
        if (!$this->pdo) {
            return [];
        }

        try {
            $stmt = $this->pdo->query("
                SELECT sentiment, AVG(confidence) as avg_confidence, COUNT(*) as count
                FROM analyses
                GROUP BY sentiment
            ");
            
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Database confidence error: " . $e->getMessage());
            return [];
        }
    }
}

