<?php
/* Smarty version 4.5.6, created on 2025-12-26 00:33:20
  from '/var/www/html/templates/layouts/main.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_694dd7d05bd4f7_50929815',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b76edf466464912eb69d52b061395b5b7f72e5e2' => 
    array (
      0 => '/var/www/html/templates/layouts/main.tpl',
      1 => 1766709197,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_694dd7d05bd4f7_50929815 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php if ((isset($_smarty_tpl->tpl_vars['title']->value))) {
echo $_smarty_tpl->tpl_vars['title']->value;?>
 - <?php }?>Blogy</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo"><a href="/">Blogy.</a></h1>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_142574894694dd7d05bc920_01064271', "content");
?>

        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>Copyright @2025. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>

<?php }
/* {block "content"} */
class Block_142574894694dd7d05bc920_01064271 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_142574894694dd7d05bc920_01064271',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "content"} */
}
