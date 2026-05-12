<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Category;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ArticleRepository $articleRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'articles' => $articleRepository->findPublishedOrderedByDate(),
        ]);
    }

    #[Route('/article/{id}', name: 'app_article')]
    public function article(Article $article): Response
    {
        return $this->render('home/article.html.twig', [
            'article' => $article,
        ]);
    }

    #[Route('/category/{slug}', name: 'app_category')]
    public function category(Category $category): Response
    {
        return $this->render('home/category.html.twig', [
            'category' => $category,
        ]);
    }

    #[Route('/categories', name: 'app_categories')]
    public function categories(CategoryRepository $categoryRepository): Response
    {
        return $this->render('home/categories.html.twig', [
            'categories' => $categoryRepository->findAll(),
        ]);
    }
}
