{extends file="layouts/main.tpl"}

{block name="content"}
    <article class="post-detail">
        <a href="{$base_url}/" class="back-button">← Back to Home</a>
        <div class="post-detail__header">
            <h1 class="post-detail__title">{$post.title|escape}</h1>
            <div class="post-detail__meta">
                <time datetime="{$post.created_at}">{$post.created_at|date_format:"%B %e, %Y"}</time>
                <span class="post-detail__views">{$post.view_count} views</span>
            </div>
            {if !empty($post.categories)}
                <div class="post-detail__categories">
                    {foreach $post.categories as $category}
                        <a href="{$base_url}/category/{$category.id}" class="post-detail__category">{$category.name|escape}</a>
                    {/foreach}
                </div>
            {/if}
        </div>

        {if $post.image}
            <div class="post-detail__image">
                <img src="{$post.image}" alt="{$post.title|escape}" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'400\'%3E%3Crect fill=\'%23f5f5f5\' width=\'800\' height=\'400\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'20\' dy=\'10.5\' font-weight=\'bold\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\'%3EImage not available%3C/text%3E%3C/svg%3E';">
            </div>
        {/if}

        <div class="post-detail__content">
            <p class="post-detail__description">{$post.description|escape}</p>
            <div class="post-detail__body">
                {$post.content|nl2br}
            </div>
        </div>
    </article>

    {if !empty($related_posts)}
        <section class="related-posts">
            <h2 class="related-posts__title">Related Posts</h2>
            <div class="posts-grid">
                {foreach $related_posts as $relatedPost}
                    <a href="{$base_url}/post/{$relatedPost.id}" class="post-card">
                        <div class="post-card__image">
                            <img src="{$relatedPost.image}" alt="{$relatedPost.title|escape}" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'400\'%3E%3Crect fill=\'%23f5f5f5\' width=\'800\' height=\'400\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'20\' dy=\'10.5\' font-weight=\'bold\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\'%3EImage not available%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="post-card__content">
                            <h3 class="post-card__title">{$relatedPost.title|escape}</h3>
                            <time class="post-card__date" datetime="{$relatedPost.created_at}">
                                {$relatedPost.created_at|date_format:"%B %e, %Y"}
                            </time>
                            <p class="post-card__excerpt">{$relatedPost.description|escape}</p>
                        </div>
                    </a>
                {/foreach}
            </div>
        </section>
    {/if}
{/block}

