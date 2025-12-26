<?php
/* Smarty version 4.5.6, created on 2025-12-26 00:06:29
  from '/var/www/html/templates/seed.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_694dd1851b8d85_99058528',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0793d34732dcebf13079641c8b89088b85734d28' => 
    array (
      0 => '/var/www/html/templates/seed.tpl',
      1 => 1766698439,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_694dd1851b8d85_99058528 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_550836113694dd18517ed38_26890663', "content");
?>


<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/main.tpl");
}
/* {block "content"} */
class Block_550836113694dd18517ed38_26890663 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_550836113694dd18517ed38_26890663',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <div class="seed-page">
        <h1>Database Seeding</h1>
        
        <?php if ((isset($_smarty_tpl->tpl_vars['success']->value)) && $_smarty_tpl->tpl_vars['success']->value) {?>
            <div class="success-message">
                <h2>Seeding completed successfully!</h2>
                <p>Categories created: <?php echo $_smarty_tpl->tpl_vars['categoriesCreated']->value;?>
</p>
                <p>Articles created: <?php echo $_smarty_tpl->tpl_vars['articlesCreated']->value;?>
</p>
                <a href="/" class="button">Go to Homepage</a>
            </div>
        <?php } else { ?>
            <div class="seed-info">
                <p>This will populate the database with sample categories and articles.</p>
                <form method="POST" action="/seed">
                    <button type="submit" class="button">Run Seeding</button>
                </form>
            </div>
        <?php }?>
    </div>
<?php
}
}
/* {/block "content"} */
}
