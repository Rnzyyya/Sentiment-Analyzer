<?php

namespace App;

/**
 * Database handler for storing sentiment analysis history
 */
class Database
{
    private $dbPath;
    private $pdo;

    public function __construct()
    {
        $this->dbPath = __DIR__ . '/../data/analyses.db';
        $this->initializeDatabase();
    }

    /**
     * Initialize SQLite database and create tables if needed
     */
    private function initializeDatabase()
    {
        // Create data directory if it doesn't exist
        $dataDir = dirname($this->dbPath);
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }

        try {
            $this->pdo = new \PDO('sqlite:' . $this->dbPath);
            $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            
            // Create analyses table if it doesn't exist
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS analyses (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    text TEXT NOT NULL,
                    sentiment TEXT NOT NULL,
                    confidence REAL DEFAULT 0.5,
                    method TEXT DEFAULT 'unknown',
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            // Create index for faster queries
            $this->pdo->exec("
                CREATE INDEX IF NOT EXISTS idx_sentiment ON analyses(sentiment);
                CREATE INDEX IF NOT EXISTS idx_created_at ON analyses(created_at);
            ");
        } catch (\PDOException $e) {
            error_log("Database initialization error: " . $e->getMessage());
            // Fallback: use file-based storage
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

