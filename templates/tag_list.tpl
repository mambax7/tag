<!-- phppp (D.J.): https://xoopsforge.com; https://xoops.org.cn -->

<div class="tag-page-title">
    <h3><{$tag_breadcrumb}></h3>
</div>

<div class="tag-jumpto" style="padding-top: 10px;">
    <form id="form-tag-jumpto" name="form-tag-jumpto" action="<{$xoops_url}>/modules/<{$xoops_dirname}>/view.tag.php"
          method="get">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <label for="term" style="margin-inline-end: 0.5rem;"><{$lang_jumpto}>: </label>
            <input type="text" id="term" name="term" value="" size="20">
            <input type="submit" name="submit" value="<{$smarty.const._SUBMIT}>">
        </div>
    </form>
</div>

<div class="tag-cloud" style="margin-top: 10px; padding: 10px; border: solid 2px #ddd; line-height: 150%;">
    <{if !empty($tags)}>
        <{foreach item=tag from=$tags}>
            <span class="tag-item tag-level-<{$tag.level}>" style="font-size: <{$tag.font}>%; margin-inline-end: 5px;">
                <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/view.tag.php<{$smarty.const.URL_DELIMITER}><{$tag.term}>"
                   title="<{$tag.title}>" rel="tag"><{$tag.title}></a>
            </span>
        <{/foreach}>
    <{else}>
        <{render_alert message=$smarty.const._NONE type="info"}>
    <{/if}>
</div>

<{if !empty($tag_pagination) && $tag_pagination.total > $tag_pagination.limit}>
<div id="pagenav" style="padding-top: 10px;">
    <{render_pagination total=$tag_pagination.total limit=$tag_pagination.limit start=$tag_pagination.start urlPattern=$tag_pagination.urlPattern ariaLabel=$smarty.const._MD_TAG_TAGS}>
</div>
<{elseif !empty($pagenav)}>
<div id="pagenav" style="padding-top: 10px;">
    <{$pagenav}>
</div>
<{/if}>
