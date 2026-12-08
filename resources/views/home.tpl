{extends file="layout.tpl"}
{block name="content"}
    <h1>Свежие публикации</h1>
    {foreach $sections as $section}
        <section>
            <div class="section-header">
                <h2>{$section.name}</h2>
                <a class="button" href="/categories/{$section.slug}" aria-label="Все статьи категории «{$section.name}»">Все статьи</a>
            </div>
            {include file="cards.tpl" articles=$section.articles}
        </section>
    {foreachelse}
        <p>Публикаций пока нет.</p>
    {/foreach}
{/block}
