<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Article;

class HomeController extends BaseController
{
    public function index(): void
    {
        $categoryModel = new Category();
        $articleModel = new Article();

        // Get all categories that have articles
        $categories = $categoryModel->getWithArticles();

        // Get latest 3 articles for each category
        $categoriesWithArticles = [];
        foreach ($categories as $category) {
            $articles = $categoryModel->getLatestArticles($category['id'], 3);
            if (!empty($articles)) {
                $categoriesWithArticles[] = [
                    'category' => $category,
                    'articles' => $articles
                ];
            }
        }

        $this->render('index.tpl', [
            'categories' => $categoriesWithArticles,
            'hasData' => !empty($categoriesWithArticles)
        ]);
    }
}

