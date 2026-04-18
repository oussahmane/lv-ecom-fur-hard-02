<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;

echo "--- Starting Database Cleanup ---\n";

// 1. Remove Product Images with Unsplash URLs
$removedImages = 0;
foreach (ProductImage::all() as $img) {
    if (str_contains($img->image_path, 'unsplash')) {
        $img->delete();
        $removedImages++;
    }
}
echo "Removed $removedImages Unsplash image records.\n";

// 2. Clear Category Unsplash images
$clearedCategories = 0;
foreach (Category::all() as $cat) {
    if ($cat->image && str_contains($cat->image, 'unsplash')) {
        $cat->update(['image' => null]);
        $clearedCategories++;
    }
}
echo "Cleared $clearedCategories Category image URLs.\n";

// 3. Remove Products with invalid categories or prices (User Request)
$removedProducts = 0;
$validCategoryIds = Category::pluck('id')->toArray();
foreach (Product::all() as $prod) {
    if (!in_array($prod->category_id, $validCategoryIds) || !is_numeric($prod->price) || $prod->price < 0) {
        $prod->delete(); // This will cascade to OrderItems if configured, but let's be safe
        $removedProducts++;
    }
}
echo "Removed $removedProducts problematic product records.\n";

// 4. Force calculate Order Totals to avoid NaN in Dashboard
$fixedOrders = 0;
foreach (Order::all() as $order) {
    $total = OrderItem::where('order_id', $order->id)->sum(DB::raw('price * quantity'));
    $order->update(['total_price' => $total]);
    $fixedOrders++;
}
echo "Recalculated $fixedOrders Order totals.\n";

echo "--- Cleanup Complete ---\n";
