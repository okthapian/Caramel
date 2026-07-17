@template('client')

@recipe('content')

<article>
    <h1>Blog Post Title</h1>
    <p class="meta">Published on <time>July 17, 2026</time></p>
    <div class="content">
        <p>This is the full blog post content. In a real application, the content would be loaded dynamically from the database based on the slug parameter.</p>
    </div>
    <a href="/blog">&larr; Back to Blog</a>
</article>

@endrecipe
