    <?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $products = [
        [
            'id' => 1,
            'name' => 'Bouquet Mawar Merah',
            'price' => 250000,
            'image' => 'assets/img/products/product-1.jpg',
        ],
        [
            'id' => 2,
            'name' => 'Bouquet Bunga Campur',
            'price' => 200000,
            'image' => 'assets/img/products/product-2.jpg',
        ],
        [
            'id' => 3,
            'name' => 'Bouquet Tulip Putih',
            'price' => 300000,
            'image' => 'assets/img/products/product-3.jpg',
        ],
    ];

    public function index()
    {
        $products = $this->products;
        return view('pages.home', compact('products'));
    }

    public function shop()
    {
        $products = $this->products;
        return view('pages.shop', compact('products'));
    }
}
