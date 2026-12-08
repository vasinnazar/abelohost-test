{extends file="layout.tpl"}
{block name="content"}
    <article class="post">
        <h1>{$article.title}</h1>
        <p class="meta"><time datetime="{$article.date}">{$article.published_at|date_format:'%d.%m.%Y'}</time> · Просмотры: {$article.views}</p>
        <ul class="tags" aria-label="Категории статьи">
            {foreach $categories as $category}
                <li><a href="/categories/{$category.slug}">{$category.name}</a></li>
            {/foreach}
        </ul>
        <p class="summary">{$article.description}</p>
        <img class="cover" src="{$article.image_path}" alt="" width="640" height="360">
        <div class="post-body">{$article.body}</div>
    </article>
    {if $related}
        <section aria-labelledby="related">
            <h2 id="related">Похожие статьи</h2>
            {include file="cards.tpl" articles=$related}
        </section>
    {/if}
{/block}
