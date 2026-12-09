{extends file="layout.tpl"}
{block name="content"}
    <h1>Latest articles</h1>
    {foreach $sections as $section}
        <section>
            <div class="section-header">
                <h2>{$section.name}</h2>
                <a class="button" href="/categories/{$section.slug}" aria-label="All articles in {$section.name}">All articles</a>
            </div>
            {include file="cards.tpl" articles=$section.articles}
        </section>
    {foreachelse}
        <p>No articles yet.</p>
    {/foreach}
{/block}
