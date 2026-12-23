<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home/index', [
            'categories'  => Category::active(),
            'bestSellers' => Product::bestSellers(4),
            'newest'      => Product::newest(4),
        ]);
    }
}
