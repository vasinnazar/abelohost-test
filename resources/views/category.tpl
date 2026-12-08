{extends file="layout.tpl"}
{block name="content"}
    <h1>{$category.name}</h1>
    <p>{$category.description}</p>
    <form method="get" class="sort">
        <label for="sort">Сортировка</label>
        <select id="sort" name="sort">
            <option value="date"{if $sort == 'date'} selected{/if}>По дате публикации</option>
            <option value="views"{if $sort == 'views'} selected{/if}>По просмотрам</option>
        </select>
        <button type="submit">Применить</button>
    </form>
    {if $articles}
        <section aria-labelledby="category-articles">
            <h2 id="category-articles">Статьи</h2>
            {include file="cards.tpl"}
        </section>
    {else}
        <p>В этой категории пока нет статей.</p>
    {/if}
    {if $lastPage > 1}
        <nav class="pagination" aria-label="Страницы категории">
            {if $page > 1}
                <a class="button" href="?sort={$sort}&amp;page={$page - 1}">Назад</a>
            {/if}
            <span>Страница {$page} из {$lastPage}</span>
            {if $page < $lastPage}
                <a class="button" href="?sort={$sort}&amp;page={$page + 1}">Далее</a>
            {/if}
        </nav>
    {/if}
{/block}
