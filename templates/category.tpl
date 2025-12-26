{extends file="layouts/main.tpl"}

{block name="content"}
    <div class="category-page">
        <div class="category-info">
            <h1 class="page-title">{$category.name|upper}</h1>
            {if $category.description}
                <p class="category-description">{$category.description|escape}</p>
            {/if}
        </div>

        <div class="sorting-controls">
            <form method="GET" action="{$baseUrl}" class="sort-form">
                <label for="sort">Sort by:</label>
                <select name="sort" id="sort">
                    <option value="created_at" {if $sortBy == 'created_at'}selected{/if}>Date</option>
                    <option value="views_count" {if $sortBy == 'views_count'}selected{/if}>Views</option>
                </select>
                
                <label for="order">Order:</label>
                <select name="order" id="order">
                    <option value="DESC" {if $sortOrder == 'DESC'}selected{/if}>Descending</option>
                    <option value="ASC" {if $sortOrder == 'ASC'}selected{/if}>Ascending</option>
                </select>
                
                <button type="submit">Apply</button>
            </form>
        </div>

        <div class="articles-list">
            {if empty($articles)}
                <p class="no-articles">No articles found in this category.</p>
            {else}
                {foreach $articles as $article}
                    <article class="article-item">
                        {if $article.image}
                            <div class="article-image-small">
                                <img src="{$article.image}" alt="{$article.title|escape}">
                            </div>
                        {/if}
                        <div class="article-content">
                            <h3 class="article-title">
                                <a href="/article/{$article.id}">{$article.title|escape}</a>
                            </h3>
                            <p class="article-date">{$article.created_at|date_format:"%B %e, %Y"}</p>
                            <p class="article-description">{$article.description|escape}</p>
                            <div class="article-meta">
                                <span class="views-count">{$article.views_count} views</span>
                                <a href="/article/{$article.id}" class="read-more">Read More</a>
                            </div>
                        </div>
                    </article>
                {/foreach}
            {/if}
        </div>

        {if $totalPages > 1}
            <div class="pagination">
                {if $currentPage > 1}
                    <a href="{$baseUrl}?page={$currentPage - 1}&sort={$sortBy}&order={$sortOrder}" class="pagination-link">Previous</a>
                {/if}
                
                {for $page = 1 to $totalPages}
                    {if $page == $currentPage}
                        <span class="pagination-current">{$page}</span>
                    {else}
                        <a href="{$baseUrl}?page={$page}&sort={$sortBy}&order={$sortOrder}" class="pagination-link">{$page}</a>
                    {/if}
                {/for}
                
                {if $currentPage < $totalPages}
                    <a href="{$baseUrl}?page={$currentPage + 1}&sort={$sortBy}&order={$sortOrder}" class="pagination-link">Next</a>
                {/if}
            </div>
        {/if}
    </div>
{/block}

