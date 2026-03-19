<?php
    namespace App\Http\Services;

use App\Http\Resources\Post as PostResource;
use App\Http\Repositories\PostRepository;

    class PostService
    {
        protected $repoPost;

       public function __construct(PostRepository $repoPost)
       {
            $this->repoPost = $repoPost;
       }


       public function getPostDetail($id)
       {
            $post = $this->repoPost->findById($id);

            $suggestedPosts = $this->repoPost->getSuggestedPosts($post->category_id, $post->id);

            $post->incrementView();

            return PostResource::make([
                'post' => $post,
                'suggestedPosts' => $suggestedPosts,
            ]);
       }
    }
?>
