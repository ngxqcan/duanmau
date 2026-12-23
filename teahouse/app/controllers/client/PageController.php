<?php
class PageController extends Controller
{
    public function promotions(): void
    {
        $this->render('pages/promotions', ['title' => 'Khuyến mãi', 'vouchers' => Voucher::available()]);
    }

    public function about(): void
    {
        $this->render('pages/about', [
            'title'      => 'Giới thiệu',
            'categories' => Category::active(),
            'rating'     => Review::averageAll(),
        ]);
    }

    public function contact(): void
    {
        $this->render('pages/contact', ['title' => 'Liên hệ']);
    }
}
