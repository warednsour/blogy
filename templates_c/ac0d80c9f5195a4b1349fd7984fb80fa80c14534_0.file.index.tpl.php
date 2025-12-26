<?php
/* Smarty version 4.5.6, created on 2025-12-26 00:25:32
  from '/var/www/html/templates/index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_694dd5fca7ac10_45561874',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ac0d80c9f5195a4b1349fd7984fb80fa80c14534' => 
    array (
      0 => '/var/www/html/templates/index.tpl',
      1 => 1766708716,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_694dd5fca7ac10_45561874 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_524859714694dd5fc9afcb7_37282325', "content");
?>


<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/main.tpl");
}
/* {block "content"} */
class Block_524859714694dd5fc9afcb7_37282325 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_524859714694dd5fc9afcb7_37282325',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>

    <?php if (!$_smarty_tpl->tpl_vars['hasData']->value) {?>
        <div class="no-data-message">
            <h2>No articles found</h2>
            <p>The database is empty. Please seed the database with sample data.</p>
            <a href="/seed" class="seed-button">Go to Seeding Page</a>
        </div>
    <?php } else { ?>
    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['categories']->value, 'categoryData');
$_smarty_tpl->tpl_vars['categoryData']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['categoryData']->value) {
$_smarty_tpl->tpl_vars['categoryData']->do_else = false;
?>
        <section class="category-section">
            <div class="category-header">
                <h2 class="category-title"><?php echo mb_strtoupper((string) $_smarty_tpl->tpl_vars['categoryData']->value['category']['name'] ?? '', 'UTF-8');?>
</h2>
                <a href="/category/<?php echo $_smarty_tpl->tpl_vars['categoryData']->value['category']['id'];?>
" class="view-all-link">View All</a>
            </div>
            
            <div class="articles-grid">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['categoryData']->value['articles'], 'article');
$_smarty_tpl->tpl_vars['article']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['article']->value) {
$_smarty_tpl->tpl_vars['article']->do_else = false;
?>
                    <article class="article-card">
                        <?php if ($_smarty_tpl->tpl_vars['article']->value['image']) {?>
                            <div class="article-image">
                                <img src="<?php echo $_smarty_tpl->tpl_vars['article']->value['image'];?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['article']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
">
                            </div>
                        <?php }?>
                        <h3 class="article-title"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['article']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</h3>
                        <p class="article-date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['article']->value['created_at'],"%B %e, %Y");?>
</p>
                        <p class="article-description"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['article']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
                        <a href="/article/<?php echo $_smarty_tpl->tpl_vars['article']->value['id'];?>
" class="read-more">Continue Reading</a>
                    </article>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </div>
        </section>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    <?php }
}
}
/* {/block "content"} */
}
