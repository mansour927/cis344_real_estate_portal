<?php
require_once __DIR__ . '/Database.php';

class RealEstateDatabase {
    private PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function addUser(string $userName, string $contactInfo, string $passwordHash, string $userType): bool {
        $sql = "INSERT INTO Users (userName, contactInfo, passwordHash, userType) VALUES (:userName, :contactInfo, :passwordHash, :userType)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':userName' => $userName, ':contactInfo' => $contactInfo, ':passwordHash' => $passwordHash, ':userType' => $userType]);
    }

    public function getUserByUsername(string $userName) {
        $sql = "SELECT * FROM Users WHERE userName = :userName LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':userName' => $userName]);
        return $stmt->fetch();
    }

    public function getUserDetails(int $userId) {
        $stmt = $this->conn->prepare("SELECT * FROM Users WHERE userId = :userId");
        $stmt->execute([':userId' => $userId]);
        $user = $stmt->fetch();
        if (!$user) return false;

        $stmt = $this->conn->prepare("SELECT i.*, p.title AS propertyTitle FROM Inquiries i JOIN Properties p ON i.propertyId = p.propertyId WHERE i.userId = :userId ORDER BY i.inquiryDate DESC");
        $stmt->execute([':userId' => $userId]);
        $user['inquiries'] = $stmt->fetchAll();

        $stmt = $this->conn->prepare("SELECT f.*, p.title AS propertyTitle, p.city, p.price, p.status FROM Favorites f JOIN Properties p ON f.propertyId = p.propertyId WHERE f.userId = :userId ORDER BY f.savedDate DESC");
        $stmt->execute([':userId' => $userId]);
        $user['favorites'] = $stmt->fetchAll();

        $stmt = $this->conn->prepare("SELECT t.*, p.title AS propertyTitle FROM Transactions t JOIN Properties p ON t.propertyId = p.propertyId WHERE t.userId = :userId ORDER BY t.transactionDate DESC");
        $stmt->execute([':userId' => $userId]);
        $user['transactions'] = $stmt->fetchAll();

        return $user;
    }

    public function usernameExists(string $userName): bool {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM Users WHERE userName = :userName");
        $stmt->execute([':userName' => $userName]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function addOrUpdateUser(?int $userId, string $userName, string $contactInfo, string $passwordHash, string $userType): void {
        $stmt = $this->conn->prepare("CALL AddOrUpdateUser(:userId, :userName, :contactInfo, :passwordHash, :userType)");
        $stmt->execute([':userId' => $userId, ':userName' => $userName, ':contactInfo' => $contactInfo, ':passwordHash' => $passwordHash, ':userType' => $userType]);
    }

    public function addProperty(string $title, string $propertyType, string $address, string $city, float $price, string $status, int $agentId, string $image = ''): bool {
        $sql = "INSERT INTO Properties (title, propertyType, address, city, price, status, agentId) VALUES (:title, :propertyType, :address, :city, :price, :status, :agentId)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':title' => $title, ':propertyType' => $propertyType, ':address' => $address, ':city' => $city, ':price' => $price, ':status' => $status, ':agentId' => $agentId]);
    }

    public function updateProperty(int $propertyId, string $title, string $propertyType, string $address, string $city, float $price, string $status): bool {
        $sql = "UPDATE Properties SET title=:title, propertyType=:propertyType, address=:address, city=:city, price=:price, status=:status WHERE propertyId=:propertyId";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':title' => $title, ':propertyType' => $propertyType, ':address' => $address, ':city' => $city, ':price' => $price, ':status' => $status, ':propertyId' => $propertyId]);
    }

    public function deleteProperty(int $propertyId): bool {
        $this->conn->prepare("DELETE FROM Favorites    WHERE propertyId = :id")->execute([':id' => $propertyId]);
        $this->conn->prepare("DELETE FROM Inquiries    WHERE propertyId = :id")->execute([':id' => $propertyId]);
        $this->conn->prepare("DELETE FROM Transactions WHERE propertyId = :id")->execute([':id' => $propertyId]);
        $stmt = $this->conn->prepare("DELETE FROM Properties WHERE propertyId = :id");
        return $stmt->execute([':id' => $propertyId]);
    }

    public function getAllProperties(): array {
        $stmt = $this->conn->query("SELECT * FROM PropertyListingView ORDER BY propertyId DESC");
        return $stmt->fetchAll();
    }

    public function getPropertyById(int $propertyId) {
        $sql = "SELECT * FROM PropertyListingView WHERE propertyId = :propertyId";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':propertyId' => $propertyId]);
        return $stmt->fetch();
    }

    public function getPropertiesByCity(string $city): array {
        $sql = "SELECT * FROM PropertyListingView WHERE city = :city ORDER BY propertyId DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':city' => $city]);
        return $stmt->fetchAll();
    }

    public function getPropertiesByAgent(int $agentId): array {
        $sql = "SELECT * FROM PropertyListingView WHERE agentId = :agentId ORDER BY propertyId DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':agentId' => $agentId]);
        return $stmt->fetchAll();
    }

    public function searchProperties(string $city = '', string $minPrice = '', string $maxPrice = ''): array {
        $sql = "SELECT * FROM PropertyListingView WHERE 1=1";
        $params = [];
        if ($city !== '') { $sql .= " AND city = :city"; $params[':city'] = $city; }
        if ($minPrice !== '') { $sql .= " AND price >= :minPrice"; $params[':minPrice'] = (float)$minPrice; }
        if ($maxPrice !== '') { $sql .= " AND price <= :maxPrice"; $params[':maxPrice'] = (float)$maxPrice; }
        $sql .= " ORDER BY propertyId DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAllCities(): array {
        $stmt = $this->conn->query("SELECT DISTINCT city FROM Properties ORDER BY city ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function addInquiry(int $userId, int $propertyId, string $message): bool {
        $sql = "INSERT INTO Inquiries (userId, propertyId, message, inquiryDate) VALUES (:userId, :propertyId, :message, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':userId' => $userId, ':propertyId' => $propertyId, ':message' => $message]);
    }

    public function getInquiriesByProperty(int $propertyId): array {
        $sql = "SELECT i.*, u.userName FROM Inquiries i JOIN Users u ON i.userId = u.userId WHERE i.propertyId = :propertyId ORDER BY i.inquiryDate DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':propertyId' => $propertyId]);
        return $stmt->fetchAll();
    }

    public function addFavorite(int $userId, int $propertyId): bool {
        $check = $this->conn->prepare("SELECT COUNT(*) FROM Favorites WHERE userId = :userId AND propertyId = :propertyId");
        $check->execute([':userId' => $userId, ':propertyId' => $propertyId]);
        if ((int)$check->fetchColumn() > 0) return false;
        $stmt = $this->conn->prepare("INSERT INTO Favorites (userId, propertyId, savedDate) VALUES (:userId, :propertyId, NOW())");
        return $stmt->execute([':userId' => $userId, ':propertyId' => $propertyId]);
    }

    public function removeFavorite(int $userId, int $propertyId): bool {
        $stmt = $this->conn->prepare("DELETE FROM Favorites WHERE userId = :userId AND propertyId = :propertyId");
        return $stmt->execute([':userId' => $userId, ':propertyId' => $propertyId]);
    }

    public function processTransaction(int $propertyId, int $userId, string $transactionType, float $amount): void {
        $stmt = $this->conn->prepare("CALL ProcessTransaction(:propertyId, :userId, :transactionType, :amount)");
        $stmt->execute([':propertyId' => $propertyId, ':userId' => $userId, ':transactionType' => $transactionType, ':amount' => $amount]);
    }
}
