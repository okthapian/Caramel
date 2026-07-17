<?php


route::get('/', ['homepage', 'web:index']);

// About page
route::get('/about', ['about', 'web:about']);

// Contact page
route::get('/contact', ['contact', 'contact:index']);
route::post('/contact', ['contact.store', 'contact:store']);

// Blog pages
route::get('/blog', ['blog', 'blog:index']);
route::get('/blog/{slug}', ['blog.show', 'blog:show']);

// Services page
route::get('/services', ['services', 'web:services']);