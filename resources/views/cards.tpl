<div class="cards">
    {foreach $articles as $item}
        <article class="card">
            <img src="{$item.image_path}" alt="" loading="lazy" width="640" height="360">
            <div class="card-content">
                <h3><a href="/articles/{$item.slug}">{$item.title}</a></h3>
                <p>{$item.description}</p>
                <p class="meta">{$item.published_at|date_format:'%d.%m.%Y'} · Просмотры: {$item.views}</p>
            </div>
        </article>
    {/foreach}
</div>
