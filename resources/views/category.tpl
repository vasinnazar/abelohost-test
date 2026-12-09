{extends file="layout.tpl"}
{block name="content"}
    <h1>{$category.name}</h1>
    <p>{$category.description}</p>
    <form method="get" class="sort">
        <label for="sort">Sort by</label>
        <select id="sort" name="sort">
            <option value="date"{if $sort == 'date'} selected{/if}>Publication date</option>
            <option value="views"{if $sort == 'views'} selected{/if}>Views</option>
        </select>
        <button type="submit">Apply</button>
    </form>
    {if $articles}
        <section aria-labelledby="category-articles">
            <h2 id="category-articles">Articles</h2>
            {include file="cards.tpl"}
        </section>
    {else}
        <p>There are no articles in this category yet.</p>
    {/if}
    {if $lastPage > 1}
        <nav class="pagination" aria-label="Category pages">
            {if $page > 1}
                <a class="button" href="?sort={$sort}&amp;page={$page - 1}">Previous</a>
            {/if}
            <span>Page {$page} of {$lastPage}</span>
            {if $page < $lastPage}
                <a class="button" href="?sort={$sort}&amp;page={$page + 1}">Next</a>
            {/if}
        </nav>
    {/if}
{/block}
