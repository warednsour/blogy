{extends file="layouts/main.tpl"}

{block name="content"}
    <div class="seed-page">
        <h1>Database Seeding</h1>
        
        {if isset($success) && $success}
            <div class="success-message">
                <h2>Seeding completed successfully!</h2>
                <p>Categories created: {$categoriesCreated}</p>
                <p>Articles created: {$articlesCreated}</p>
                <a href="/" class="button">Go to Homepage</a>
            </div>
        {else}
            <div class="seed-info">
                <p>This will populate the database with sample categories and articles.</p>
                <form method="POST" action="/seed">
                    <button type="submit" class="button">Run Seeding</button>
                </form>
            </div>
        {/if}
    </div>
{/block}

