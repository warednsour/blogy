<?php

namespace App\Models;

use App\Core\Database;

class Article
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT a.*, 
                       GROUP_CONCAT(c.id) as category_ids,
                       GROUP_CONCAT(c.name) as category_names
                FROM articles a
                LEFT JOIN article_categories ac ON a.id = ac.article_id
                LEFT JOIN categories c ON ac.category_id = c.id
                WHERE a.id = :id
                GROUP BY a.id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }

    public function getByCategory(int $categoryId, string $sortBy = 'created_at', string $sortOrder = 'DESC', int $limit = 10, int $offset = 0): array
    {
        $allowedSort = ['created_at', 'views_count', 'title'];
        $sortBy = in_array($sortBy, $allowedSort) ? $sortBy : 'created_at';
        $sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';

        // Note: sortBy and sortOrder are validated above, safe to use in query
        $sql = "SELECT a.* 
                FROM articles a
                INNER JOIN article_categories ac ON a.id = ac.article_id
                WHERE ac.category_id = :category_id
                ORDER BY a.{$sortBy} {$sortOrder}
                LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        
        return $this->db->fetchAll($sql, [
            'category_id' => $categoryId
        ]);
    }

    public function getByCategoryCount(int $categoryId): int
    {
        $sql = "SELECT COUNT(*) as count 
                FROM articles a
                INNER JOIN article_categories ac ON a.id = ac.article_id
                WHERE ac.category_id = :category_id";
        $result = $this->db->fetchOne($sql, ['category_id' => $categoryId]);
        return (int)($result['count'] ?? 0);
    }

    public function getLatest(int $limit = 10): array
    {
        $sql = "SELECT * FROM articles ORDER BY created_at DESC LIMIT " . (int)$limit;
        return $this->db->fetchAll($sql, []);
    }

    public function incrementViews(int $id): void
    {
        $sql = "UPDATE articles SET views_count = views_count + 1 WHERE id = :id";
        $this->db->query($sql, ['id' => $id]);
    }

    public function getSimilar(int $articleId, int $limit = 3): array
    {
        // Get current article
        $article = $this->getById($articleId);
        if (!$article) {
            return [];
        }

        // Extract keywords from title (first 3-4 words)
        $titleWords = explode(' ', $article['title']);
        $keywords = array_slice($titleWords, 0, 3);
        $keywords = array_filter($keywords, function($word) {
            return strlen($word) > 3; // Skip short words
        });

        if (empty($keywords)) {
            // Fallback: get articles from same categories
            return $this->getBySameCategories($articleId, $limit);
        }

        // Build LIKE conditions - use separate params for title and content
        $conditions = [];
        $params = ['exclude_id' => $articleId];
        
        foreach ($keywords as $index => $keyword) {
            $titleKey = "title_keyword_{$index}";
            $contentKey = "content_keyword_{$index}";
            $conditions[] = "(title LIKE :{$titleKey} OR content LIKE :{$contentKey})";
            $params[$titleKey] = "%{$keyword}%";
            $params[$contentKey] = "%{$keyword}%";
        }

        $whereClause = implode(' OR ', $conditions);
        
        $sql = "SELECT * FROM articles 
                WHERE id != :exclude_id 
                AND ({$whereClause})
                ORDER BY created_at DESC
                LIMIT " . (int)$limit;
        
        $similar = $this->db->fetchAll($sql, $params);
        
        // If not enough results, fill with same category articles
        if (count($similar) < $limit) {
            $remaining = $limit - count($similar);
            $excludeIds = array_column($similar, 'id');
            $excludeIds[] = $articleId;
            
            $additional = $this->getBySameCategories($articleId, $remaining, $excludeIds);
            $similar = array_merge($similar, $additional);
        }

        return array_slice($similar, 0, $limit);
    }

    private function getBySameCategories(int $articleId, int $limit, array $excludeIds = []): array
    {
        $excludeClause = '';
        $params = ['article_id' => $articleId];
        
        if (!empty($excludeIds)) {
            $placeholders = [];
            foreach ($excludeIds as $index => $id) {
                $key = "exclude_{$index}";
                $placeholders[] = ":{$key}";
                $params[$key] = $id;
            }
            $excludeClause = "AND a.id NOT IN (" . implode(',', $placeholders) . ")";
        }

        $sql = "SELECT DISTINCT a.* 
                FROM articles a
                INNER JOIN article_categories ac1 ON a.id = ac1.article_id
                INNER JOIN article_categories ac2 ON ac1.category_id = ac2.category_id
                WHERE ac2.article_id = :article_id
                {$excludeClause}
                ORDER BY a.created_at DESC
                LIMIT " . (int)$limit;
        
        return $this->db->fetchAll($sql, $params);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO articles (title, description, content, image) 
                VALUES (:title, :description, :content, :image)";
        $this->db->query($sql, [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'content' => $data['content'],
            'image' => $data['image'] ?? null
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function attachCategories(int $articleId, array $categoryIds): void
    {
        // Remove existing associations
        $sql = "DELETE FROM article_categories WHERE article_id = :article_id";
        $this->db->query($sql, ['article_id' => $articleId]);

        // Add new associations - simple one by one
        $sql = "INSERT INTO article_categories (article_id, category_id) VALUES (:article_id, :category_id)";
        foreach ($categoryIds as $categoryId) {
            $this->db->query($sql, [
                'article_id' => $articleId,
                'category_id' => (int)$categoryId
            ]);
        }
    }
}

