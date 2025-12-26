{extends file="layouts/main.tpl"}

{block name="content"}
    {if !$hasData}
        <div class="no-data-message">
            <h2>No articles found</h2>
            <p>The database is empty. Please seed the database with sample data.</p>
            <a href="/seed" class="seed-button">Go to Seeding Page</a>
        </div>
    {else}
    {foreach $categories as $categoryData}
        <section class="category-section">
            <div class="category-header">
                <h2 class="category-title">{$categoryData.category.name|upper}</h2>
                <a href="/category/{$categoryData.category.id}" class="view-all-link">View All</a>
            </div>
            
            <div class="articles-grid">
                {foreach $categoryData.articles as $article}
                    <article class="article-card">
                        {if $article.image}
                            <div class="article-image">
                                <img src="{$article.image}" alt="{$article.title|escape}">
                            </div>
                        {/if}
                        <h3 class="article-title">{$article.title|escape}</h3>
                        <p class="article-date">{$article.created_at|date_format:"%B %e, %Y"}</p>
                        <p class="article-description">{$article.description|escape}</p>
                        <a href="/article/{$article.id}" class="read-more">Continue Reading</a>
                    </article>
                {/foreach}
            </div>
        </section>
    {/foreach}
    {/if}
{/block}

