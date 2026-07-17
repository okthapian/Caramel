<?php

class BlogController
{
    public function index()
    {
        return View::render('blog');
    }

    public function show($slug)
    {
        // Fetch blog post by slug
        // Example: $post = Blog::where('slug', $slug)->first();

        return View::render('blog-show');
    }
}