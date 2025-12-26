<?php

namespace App\Controllers;

use App\Models\Article;

class ArticleController extends BaseController
{
    public function show(int $id): void
    {
        $articleModel = new Article();

        // Get article
        $article = $articleModel->getById($id);
        
        if (!$article) {
            http_response_code(404);
            echo "Article not found";
            return;
        }

        // Increment views
        $articleModel->incrementViews($id);
        $article['views_count']++;

        // Get similar articles
        $similarArticles = $articleModel->getSimilar($id, 3);

        // Parse category data
        $categoryIds = !empty($article['category_ids']) ? explode(',', $article['category_ids']) : [];
        $categoryNames = !empty($article['category_names']) ? explode(',', $article['category_names']) : [];
        
        $categories = [];
        foreach ($categoryIds as $index => $categoryId) {
            $categories[] = [
                'id' => $categoryId,
                'name' => $categoryNames[$index] ?? ''
            ];
        }
        $article['categories'] = $categories;

        $this->render('article.tpl', [
            'article' => $article,
            'similarArticles' => $similarArticles
        ]);
    }
}

