
<?php

use App\Models\Category;

if (!function_exists('getCategory')) {
    function getCategory()
    {
         static $categories = null;

    if ($categories === null) {
        $categories = Category::with('subCategories')
            ->where('status', 1)
            ->where('showOnHome', 'Yes')
            ->orderBy('id', 'DESC')
            ->get();
    }

    return $categories;
}
}
?>