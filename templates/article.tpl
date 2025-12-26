{extends file="layouts/main.tpl"}

{block name="content"}
    <article class="article-detail">
        <h1 class="article-title-main">{$article.title|escape}</h1>
        
        <div class="article-meta-top">
            <span class="article-date">{$article.created_at|date_format:"%B %e, %Y"}</span>
            <span class="article-views">{$article.views_count} views</span>
            {if !empty($article.categories)}
                <div class="article-categories">
                    Categories: 
                    {foreach $article.categories as $cat name="catLoop"}
                        <a href="/category/{$cat.id}" class="category-tag">{$cat.name|escape}</a>{if !$smarty.foreach.catLoop.last}, {/if}
                    {/foreach}
                </div>
            {/if}
        </div>

        {if $article.image}
            <div class="article-image-main">
                <img src="{$article.image}" alt="{$article.title|escape}">
            </div>
        {/if}

        {if $article.description}
            <p class="article-description-main">{$article.description|escape}</p>
        {/if}

        <div class="article-content-main">
            {$article.content|nl2br}
        </div>
    </article>

    {if !empty($similarArticles)}
        <section class="similar-articles">
            <h2 class="section-title">Similar Articles</h2>
            <div class="articles-grid">
                {foreach $similarArticles as $similar}
                    <article class="article-card">
                        {if $similar.image}
                            <div class="article-image">
                                <img src="{$similar.image}" alt="{$similar.title|escape}">
                            </div>
                        {/if}
                        <h3 class="article-title">{$similar.title|escape}</h3>
                        <p class="article-date">{$similar.created_at|date_format:"%B %e, %Y"}</p>
                        <p class="article-description">{$similar.description|escape}</p>
                        <a href="/article/{$similar.id}" class="read-more">Continue Reading</a>
                    </article>
                {/foreach}
            </div>
        </section>
    {/if}
{/block}

