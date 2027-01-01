<div id="help-template" class="outer">
    <{include file=$smarty.const._MI_TAG_HELP_HEADER}>

    <h2 id="overview">Overview</h2>
    <p>Tag collects the keywords of articles, forum topics and other content in one place. Visitors choose a keyword and see everything about it, whichever module it comes from. Blocks show the most used keywords as a list or a cloud.</p>

    <h2 id="installation">Installation</h2>
    <p>Tag needs PHP 8.2 and XOOPS 2.7.8, or later versions of them.</p>
    <ol>
        <li>For an update, first back up the database, the folder <code>modules/tag</code> and the uploads.</li>
        <li>Copy the folder <code>tag</code> into the <code>modules</code> folder of your site.</li>
        <li>Open <strong>System</strong>, <strong>Modules</strong>. Install the module, or update it if it is installed already. Do not uninstall it for an update: that deletes all keywords and their links to content.</li>
    </ol>

    <h2 id="usage">Usage</h2>
    <h3>First steps for administrators</h3>
    <ol>
        <li>Install or update the modules whose content shall have tags, for example Publisher or NewBB. Those modules must support Tag.</li>
        <li>Enter tags in the form of an article or a topic, separated by commas.</li>
        <li>Open <strong>Tag Admin</strong> to see and manage all tags.</li>
        <li>Open the blocks of the module in <strong>System</strong>, <strong>Blocks</strong> and show the cloud or the list of tags.</li>
    </ol>
    <h3>Synchronize</h3>
    <p>Open <strong>Synchronize</strong> when the numbers beside the tags are wrong, for example after an import. It counts again how often each tag is used. On a large site, let it work in smaller portions.</p>
    <h3>For programmers</h3>
    <p>A module needs a small plugin to work with Tag. The page <strong>Plugin development</strong> of this help describes it.</p>
    <h3>Permissions</h3>
    <p>Everybody who may open the module sees the tags. Each module decides who may enter tags.</p>

    <h2 id="troubleshooting">Troubleshooting</h2>
    <h3>A module has no field for tags</h3>
    <p><strong>Why:</strong> The module does not support Tag, or tags are switched off in its preferences.</p>
    <p><strong>What to do:</strong> Look into the preferences of that module. Otherwise it needs a plugin.</p>
    <h3>The number beside a tag is wrong</h3>
    <p><strong>Why:</strong> Content was imported or deleted without telling Tag.</p>
    <p><strong>What to do:</strong> Run <strong>Synchronize</strong> for all modules.</p>
    <h3>The addresses of tags do not work</h3>
    <p><strong>Why:</strong> Rewriting of addresses is switched on, but the web server does not support it.</p>
    <p><strong>What to do:</strong> Switch off <strong>Enable URL rewrite</strong> in the preferences.</p>
</div>
