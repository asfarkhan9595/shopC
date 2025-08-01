
<?php

use App\Models\Category;

if (!function_exists('getCategory')) {
    function getCategory()
    {
        return Category::with('subCategories')
            ->where('status', 1)
            ->where('showOnHome', 'Yes')
            ->orderBy('id', 'DESC')
            ->get();
    }
}
?>