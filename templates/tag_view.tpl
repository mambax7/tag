<div class="tag-page-title">
    <h3><{$tag_breadcrumb}></h3>
</div>

<div class="tag-item-list" style="padding-top: 10px;">
    <{if !empty($tag_articles)}>
        <{foreach item=article from=$tag_articles}>
            <div class="tag-item-title" style="padding-top: 10px;">
                <a href="<{$xoops_url}>/modules/<{$article.dirname}>/" title="<{$article.module}>"><{$article.module}></a>:
                <a href="<{$xoops_url}>/modules/<{$article.dirname}>/<{$article.link}>"
                   title="<{$article.title}>"><{$article.title}></a>
            </div>
            <div class="tag-item-meta" style="padding-inline-start: 10px;">
                <a href="<{$xoops_url}>/userinfo.php?uid=<{$article.uid}>"
                   title="<{$article.uname}>"><{$article.uname}></a> <{$article.time}><br>
                <{assign var=tagbar value=$article.tags}>
                <{include file="db:tag_bar.tpl"}>
            </div>
            <div class="tag-item-content">
                <{$article.content}>
            </div>
        <{/foreach}>
    <{else}>
        <{render_alert message=$smarty.const._NONE type="info"}>
    <{/if}>
</div>

<{if !empty($tag_addon.addons)}>
    <div class="tag-item-meta" style="padding-top: 10px;">
        <{$tag_addon.title}>:
        <{foreach item=addon from=$tag_addon.addons}>
            <{$addon}>
        <{/foreach}>
    </div>
<{/if}>

<{if !empty($tag_pagination) && $tag_pagination.total > $tag_pagination.limit}>
<div id="pagenav" style="padding-top: 10px;">
    <{render_pagination total=$tag_pagination.total limit=$tag_pagination.limit start=$tag_pagination.start urlPattern=$tag_pagination.urlPattern ariaLabel=$tag_title}>
</div>
<{elseif !empty($pagenav)}>
<div id="pagenav" style="padding-top: 10px;">
    <{$pagenav}>
</div>
<{/if}>
