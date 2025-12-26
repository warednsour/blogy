<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Article;

class CategoryController extends BaseController
{
    public function show(int $id): void
    {
        $categoryModel = new Category();
        $articleModel = new Article();

        // Get category
        $category = $categoryModel->getById($id);
        
        if (!$category) {
            http_response_code(404);
            echo "Category not found";
            return;
        }

        // Get sorting parameters
        $sortBy = $_GET['sort'] ?? 'created_at';
        $sortOrder = $_GET['order'] ?? 'DESC';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Get articles
        $articles = $articleModel->getByCategory($id, $sortBy, $sortOrder, $perPage, $offset);
        
        // Get total count for pagination
        $totalArticles = $articleModel->getByCategoryCount($id);
        $totalPages = ceil($totalArticles / $perPage);

        $this->render('category.tpl', [
            'category' => $category,
            'articles' => $articles,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'baseUrl' => "/category/{$id}"
        ]);
    }
}

