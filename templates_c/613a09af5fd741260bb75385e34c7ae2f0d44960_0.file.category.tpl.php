<?php
/* Smarty version 4.5.6, created on 2025-12-26 00:13:38
  from '/var/www/html/templates/category.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_694dd332ada8c4_64068305',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '613a09af5fd741260bb75385e34c7ae2f0d44960' => 
    array (
      0 => '/var/www/html/templates/category.tpl',
      1 => 1766698439,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_694dd332ada8c4_64068305 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1823454150694dd33287e5a8_65857945', "content");
?>


<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/main.tpl");
}
/* {block "content"} */
class Block_1823454150694dd33287e5a8_65857945 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_1823454150694dd33287e5a8_65857945',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>

    <div class="category-page">
        <div class="category-info">
            <h1 class="page-title"><?php echo mb_strtoupper((string) $_smarty_tpl->tpl_vars['category']->value['name'] ?? '', 'UTF-8');?>
</h1>
            <?php if ($_smarty_tpl->tpl_vars['category']->value['description']) {?>
                <p class="category-description"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['category']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
            <?php }?>
        </div>

        <div class="sorting-controls">
            <form method="GET" action="<?php echo $_smarty_tpl->tpl_vars['baseUrl']->value;?>
" class="sort-form">
                <label for="sort">Sort by:</label>
                <select name="sort" id="sort">
                    <option value="created_at" <?php if ($_smarty_tpl->tpl_vars['sortBy']->value == 'created_at') {?>selected<?php }?>>Date</option>
                    <option value="views_count" <?php if ($_smarty_tpl->tpl_vars['sortBy']->value == 'views_count') {?>selected<?php }?>>Views</option>
                </select>
                
                <label for="order">Order:</label>
                <select name="order" id="order">
                    <option value="DESC" <?php if ($_smarty_tpl->tpl_vars['sortOrder']->value == 'DESC') {?>selected<?php }?>>Descending</option>
                    <option value="ASC" <?php if ($_smarty_tpl->tpl_vars['sortOrder']->value == 'ASC') {?>selected<?php }?>>Ascending</option>
                </select>
                
                <button type="submit">Apply</button>
            </form>
        </div>

        <div class="articles-list">
            <?php if (empty($_smarty_tpl->tpl_vars['articles']->value)) {?>
                <p class="no-articles">No articles found in this category.</p>
            <?php } else { ?>
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['articles']->value, 'article');
$_smarty_tpl->tpl_vars['article']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['article']->value) {
$_smarty_tpl->tpl_vars['article']->do_else = false;
?>
                    <article class="article-item">
                        <?php if ($_smarty_tpl->tpl_vars['article']->value['image']) {?>
                            <div class="article-image-small">
                                <img src="<?php echo $_smarty_tpl->tpl_vars['article']->value['image'];?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['article']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
">
                            </div>
                        <?php }?>
                        <div class="article-content">
                            <h3 class="article-title">
                                <a href="/article/<?php echo $_smarty_tpl->tpl_vars['article']->value['id'];?>
"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['article']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</a>
                            </h3>
                            <p class="article-date"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['article']->value['created_at'],"%B %e, %Y");?>
</p>
                            <p class="article-description"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['article']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
                            <div class="article-meta">
                                <span class="views-count"><?php echo $_smarty_tpl->tpl_vars['article']->value['views_count'];?>
 views</span>
                                <a href="/article/<?php echo $_smarty_tpl->tpl_vars['article']->value['id'];?>
" class="read-more">Read More</a>
                            </div>
                        </div>
                    </article>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            <?php }?>
        </div>

        <?php if ($_smarty_tpl->tpl_vars['totalPages']->value > 1) {?>
            <div class="pagination">
                <?php if ($_smarty_tpl->tpl_vars['currentPage']->value > 1) {?>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['baseUrl']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['currentPage']->value-1;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sortBy']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sortOrder']->value;?>
" class="pagination-link">Previous</a>
                <?php }?>
                
                <?php
$_smarty_tpl->tpl_vars['page'] = new Smarty_Variable(null, $_smarty_tpl->isRenderingCache);$_smarty_tpl->tpl_vars['page']->step = 1;$_smarty_tpl->tpl_vars['page']->total = (int) ceil(($_smarty_tpl->tpl_vars['page']->step > 0 ? $_smarty_tpl->tpl_vars['totalPages']->value+1 - (1) : 1-($_smarty_tpl->tpl_vars['totalPages']->value)+1)/abs($_smarty_tpl->tpl_vars['page']->step));
if ($_smarty_tpl->tpl_vars['page']->total > 0) {
for ($_smarty_tpl->tpl_vars['page']->value = 1, $_smarty_tpl->tpl_vars['page']->iteration = 1;$_smarty_tpl->tpl_vars['page']->iteration <= $_smarty_tpl->tpl_vars['page']->total;$_smarty_tpl->tpl_vars['page']->value += $_smarty_tpl->tpl_vars['page']->step, $_smarty_tpl->tpl_vars['page']->iteration++) {
$_smarty_tpl->tpl_vars['page']->first = $_smarty_tpl->tpl_vars['page']->iteration === 1;$_smarty_tpl->tpl_vars['page']->last = $_smarty_tpl->tpl_vars['page']->iteration === $_smarty_tpl->tpl_vars['page']->total;?>
                    <?php if ($_smarty_tpl->tpl_vars['page']->value == $_smarty_tpl->tpl_vars['currentPage']->value) {?>
                        <span class="pagination-current"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</span>
                    <?php } else { ?>
                        <a href="<?php echo $_smarty_tpl->tpl_vars['baseUrl']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['page']->value;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sortBy']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sortOrder']->value;?>
" class="pagination-link"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</a>
                    <?php }?>
                <?php }
}
?>
                
                <?php if ($_smarty_tpl->tpl_vars['currentPage']->value < $_smarty_tpl->tpl_vars['totalPages']->value) {?>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['baseUrl']->value;?>
?page=<?php echo $_smarty_tpl->tpl_vars['currentPage']->value+1;?>
&sort=<?php echo $_smarty_tpl->tpl_vars['sortBy']->value;?>
&order=<?php echo $_smarty_tpl->tpl_vars['sortOrder']->value;?>
" class="pagination-link">Next</a>
                <?php }?>
            </div>
        <?php }?>
    </div>
<?php
}
}
/* {/block "content"} */
}
