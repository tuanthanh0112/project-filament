<?php
    namespace App\Http\Repositories;

use App\Models\Post;

    class PostRepository
    {

        public function findById($id)
        {
            return Post::find($id);
        }

        public function getSuggestedPosts($categoryId, $currentPostId)
        {
            return Post::where('category_id', $categoryId)
                    ->where('id' , '!=', $currentPostId)
                    ->orderBy('view_count', 'DESC')
                    ->take(3)
                    ->get();
        }
    }
?>
