<?php

namespace App\Models;

use App\Core\Database;

class Category
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->db->fetchAll($sql);
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM categories WHERE id = :id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }

    public function getWithArticles(): array
    {
        $sql = "SELECT c.* 
                FROM categories c
                INNER JOIN article_categories ac ON c.id = ac.category_id
                GROUP BY c.id
                ORDER BY c.name ASC";
        return $this->db->fetchAll($sql);
    }

    public function getLatestArticles(int $categoryId, int $limit = 3): array
    {
        $sql = "SELECT a.* 
                FROM articles a
                INNER JOIN article_categories ac ON a.id = ac.article_id
                WHERE ac.category_id = :category_id
                ORDER BY a.created_at DESC
                LIMIT " . (int)$limit;
        return $this->db->fetchAll($sql, [
            'category_id' => $categoryId
        ]);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO categories (name, description) VALUES (:name, :description)";
        $this->db->query($sql, [
            'name' => $data['name'],
            'description' => $data['description'] ?? null
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function getArticlesCount(int $categoryId): int
    {
        $sql = "SELECT COUNT(*) as count 
                FROM article_categories 
                WHERE category_id = :category_id";
        $result = $this->db->fetchOne($sql, ['category_id' => $categoryId]);
        return (int)($result['count'] ?? 0);
    }
}

