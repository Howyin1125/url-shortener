- Push your full project (frontend + backend) to GitHub.- Push your full project (frontend + backend) to GitHub.<?php
require_once 'database.php';

class URLShortener {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Generate a random short code
     */
    private function generateShortCode($length = 6) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        $max = strlen($characters) - 1;
        
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[random_int(0, $max)];
        }
        
        return $code;
    }

    /**
     * Check if short code already exists
     */
    private function codeExists($code) {
        $stmt = $this->conn->prepare("SELECT id FROM urls WHERE short_code = ?");
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    /**
     * Validate URL format
     */
    private function isValidURL($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Create a short URL
     */
    public function createShortURL($originalUrl) {
        // Validate URL
        if (empty($originalUrl)) {
            return ['error' => 'URL cannot be empty'];
        }

        if (!$this->isValidURL($originalUrl)) {
            return ['error' => 'Invalid URL format'];
        }

        // Check if URL already exists
        $stmt = $this->conn->prepare("SELECT short_code FROM urls WHERE original_url = ?");
        $stmt->bind_param("s", $originalUrl);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stmt->close();
            return [
                'success' => true,
                'short_code' => $row['short_code'],
                'short_url' => BASE_URL . '/' . $row['short_code'],
                'original_url' => $originalUrl,
                'message' => 'URL already shortened'
            ];
        }
        $stmt->close();

        // Generate unique short code
        $attempts = 0;
        $maxAttempts = 10;
        
        do {
            $shortCode = $this->generateShortCode(6);
            $attempts++;
            
            if ($attempts >= $maxAttempts) {
                return ['error' => 'Failed to generate unique short code'];
            }
        } while ($this->codeExists($shortCode));

        // Insert into database
        $stmt = $this->conn->prepare("INSERT INTO urls (short_code, original_url) VALUES (?, ?)");
        $stmt->bind_param("ss", $shortCode, $originalUrl);
        
        if ($stmt->execute()) {
            $stmt->close();
            return [
                'success' => true,
                'short_code' => $shortCode,
                'short_url' => BASE_URL . '/' . $shortCode,
                'original_url' => $originalUrl
            ];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['error' => 'Failed to save URL: ' . $error];
        }
    }

    /**
     * Get original URL by short code
     */
    public function getOriginalURL($shortCode) {
        $stmt = $this->conn->prepare("SELECT original_url FROM urls WHERE short_code = ?");
        $stmt->bind_param("s", $shortCode);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            // Update visit count
            $updateStmt = $this->conn->prepare("UPDATE urls SET visits = visits + 1 WHERE short_code = ?");
            $updateStmt->bind_param("s", $shortCode);
            $updateStmt->execute();
            $updateStmt->close();
            
            $stmt->close();
            return [
                'success' => true,
                'original_url' => $row['original_url']
            ];
        }
        
        $stmt->close();
        return ['error' => 'Short code not found'];
    }
}
