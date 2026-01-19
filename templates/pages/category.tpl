{extends file="layouts/main.tpl"}

{block name="content"}
    <section class="category-page">
        <a href="{$base_url}/" class="back-button">← Back to Home</a>
        <div class="category-page__header">
            <h1 class="category-page__title">{$category.name|upper}</h1>
            <p class="category-page__description">{$category.description|escape}</p>
        </div>

        <div class="category-page__controls">
            <form method="GET" action="{$base_url}/category/{$category.id}" class="sort-form">
                <label for="sort">Sort by:</label>
                <select name="sort" id="sort" onchange="this.form.submit()">
                    <option value="created_at" {if ($smarty.get.sort|default:'created_at') == 'created_at'}selected{/if}>Date</option>
                    <option value="view_count" {if ($smarty.get.sort|default:'created_at') == 'view_count'}selected{/if}>Views</option>
                </select>
                <select name="order" id="order" onchange="this.form.submit()">
                    <option value="DESC" {if ($smarty.get.order|default:'DESC') == 'DESC'}selected{/if}>Descending</option>
                    <option value="ASC" {if ($smarty.get.order|default:'DESC') == 'ASC'}selected{/if}>Ascending</option>
                </select>
            </form>
        </div>

        <div class="posts-list">
            {foreach $posts as $post}
                <article class="post-item">
                    <div class="post-item__image">
                        <img src="{$post.image}" alt="{$post.title|escape}" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'400\'%3E%3Crect fill=\'%23f5f5f5\' width=\'800\' height=\'400\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'20\' dy=\'10.5\' font-weight=\'bold\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\'%3EImage not available%3C/text%3E%3C/svg%3E';">
                    </div>
                    <div class="post-item__content">
                        <h2 class="post-item__title">
                            <a href="{$base_url}/post/{$post.id}">{$post.title|escape}</a>
                        </h2>
                        <time class="post-item__date" datetime="{$post.created_at}">
                            {$post.created_at|date_format:"%B %e, %Y"}
                        </time>
                        <p class="post-item__description">{$post.description|escape}</p>
                        <div class="post-item__meta">
                            <span class="post-item__views">{$post.view_count} views</span>
                        </div>
                    </div>
                </article>
            {foreachelse}
                <p class="no-posts">No posts found in this category.</p>
            {/foreach}
        </div>

        {if $pagination.total_pages > 1}
            <div class="pagination">
                {if $pagination.current_page > 1}
                    <a href="{$base_url}/category/{$category.id}?page={$pagination.current_page - 1}&sort={$smarty.get.sort|default:'created_at'}&order={$smarty.get.order|default:'DESC'}" class="pagination__link">Previous</a>
                {/if}

                {for $page = 1 to $pagination.total_pages}
                    {if $page == $pagination.current_page}
                        <span class="pagination__current">{$page}</span>
                    {else}
                        <a href="{$base_url}/category/{$category.id}?page={$page}&sort={$smarty.get.sort|default:'created_at'}&order={$smarty.get.order|default:'DESC'}" class="pagination__link">{$page}</a>
                    {/if}
                {/for}

                {if $pagination.current_page < $pagination.total_pages}
                    <a href="{$base_url}/category/{$category.id}?page={$pagination.current_page + 1}&sort={$smarty.get.sort|default:'created_at'}&order={$smarty.get.order|default:'DESC'}" class="pagination__link">Next</a>
                {/if}
            </div>
        {/if}
    </section>
{/block}

