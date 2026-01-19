{extends file="layouts/main.tpl"}

{block name="content"}
    {foreach $categories as $categoryData}
        <section class="category-section">
            <div class="category-section__header">
                <h2 class="category-section__title">{$categoryData.category.name|upper}</h2>
                <a href="{$base_url}/category/{$categoryData.category.id}" class="category-section__link">View All</a>
            </div>

            <div class="posts-grid">
                {foreach $categoryData.latest_posts as $post}
                    <a href="{$base_url}/post/{$post.id}" class="post-card">
                        <div class="post-card__image">
                            <img src="{$post.image}" alt="{$post.title|escape}" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'400\'%3E%3Crect fill=\'%23f5f5f5\' width=\'800\' height=\'400\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'20\' dy=\'10.5\' font-weight=\'bold\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\'%3EImage not available%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="post-card__content">
                            <h3 class="post-card__title">{$post.title|escape}</h3>
                            <time class="post-card__date" datetime="{$post.created_at}">
                                {$post.created_at|date_format:"%B %e, %Y"}
                            </time>
                            <p class="post-card__excerpt">{$post.description|escape}</p>
                        </div>
                    </a>
                {/foreach}
            </div>
        </section>
    {/foreach}
{/block}

