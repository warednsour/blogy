<?php
/* Smarty version 4.5.6, created on 2025-12-26 00:14:24
  from '/var/www/html/templates/article.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_694dd360a094d5_06298631',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a7ce982e87a0751ddfd330495858f5b00ae2a65a' => 
    array (
      0 => '/var/www/html/templates/article.tpl',
      1 => 1766698439,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_694dd360a094d5_06298631 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_421044747694dd36073ac28_41180008', "content");
?>


<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/main.tpl");
}
/* {block "content"} */
class Block_421044747694dd36073ac28_41180008 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_421044747694dd36073ac28_41180008',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>

    <article class="article-detail">
        <h1 class="article-title-main"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['article']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</h1>
        
        <div class="article-meta-top">
            <span class="article-date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['article']->value['created_at'],"%B %e, %Y");?>
</span>
            <span class="article-views"><?php echo $_smarty_tpl->tpl_vars['article']->value['views_count'];?>
 views</span>
            <?php if (!empty($_smarty_tpl->tpl_vars['article']->value['categories'])) {?>
                <div class="article-categories">
                    Categories: 
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['article']->value['categories'], 'cat', false, NULL, 'catLoop', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$_smarty_tpl->tpl_vars['cat']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['cat']->value) {
$_smarty_tpl->tpl_vars['cat']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_catLoop']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_catLoop']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_catLoop']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_catLoop']->value['total'];
?>
                        <a href="/category/<?php echo $_smarty_tpl->tpl_vars['cat']->value['id'];?>
" class="category-tag"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['cat']->value['name'], ENT_QUOTES, 'UTF-8', true);?>
</a><?php if (!(isset($_smarty_tpl->tpl_vars['__smarty_foreach_catLoop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_catLoop']->value['last'] : null)) {?>, <?php }?>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </div>
            <?php }?>
        </div>

        <?php if ($_smarty_tpl->tpl_vars['article']->value['image']) {?>
            <div class="article-image-main">
                <img src="<?php echo $_smarty_tpl->tpl_vars['article']->value['image'];?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['article']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
">
            </div>
        <?php }?>

        <?php if ($_smarty_tpl->tpl_vars['article']->value['description']) {?>
            <p class="article-description-main"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['article']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
        <?php }?>

        <div class="article-content-main">
            <?php echo nl2br((string) $_smarty_tpl->tpl_vars['article']->value['content'], (bool) 1);?>

        </div>
    </article>

    <?php if (!empty($_smarty_tpl->tpl_vars['similarArticles']->value)) {?>
        <section class="similar-articles">
            <h2 class="section-title">Similar Articles</h2>
            <div class="articles-grid">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['similarArticles']->value, 'similar');
$_smarty_tpl->tpl_vars['similar']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['similar']->value) {
$_smarty_tpl->tpl_vars['similar']->do_else = false;
?>
                    <article class="article-card">
                        <?php if ($_smarty_tpl->tpl_vars['similar']->value['image']) {?>
                            <div class="article-image">
                                <img src="<?php echo $_smarty_tpl->tpl_vars['similar']->value['image'];?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['similar']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
">
                            </div>
                        <?php }?>
                        <h3 class="article-title"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['similar']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</h3>
                        <p class="article-date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['similar']->value['created_at'],"%B %e, %Y");?>
</p>
                        <p class="article-description"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['similar']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
                        <a href="/article/<?php echo $_smarty_tpl->tpl_vars['similar']->value['id'];?>
" class="read-more">Continue Reading</a>
                    </article>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </div>
        </section>
    <?php }
}
}
/* {/block "content"} */
}
