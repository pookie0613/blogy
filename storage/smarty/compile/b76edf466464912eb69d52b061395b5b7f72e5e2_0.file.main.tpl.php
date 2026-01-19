<?php
/* Smarty version 4.5.6, created on 2026-01-19 17:31:39
  from '/var/www/html/templates/layouts/main.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_696e6a7bdd20a3_79760204',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b76edf466464912eb69d52b061395b5b7f72e5e2' => 
    array (
      0 => '/var/www/html/templates/layouts/main.tpl',
      1 => 1768843677,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_696e6a7bdd20a3_79760204 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $_smarty_tpl->tpl_vars['app_name']->value;?>
</title>
    <link rel="stylesheet" href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/assets/css/main.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header__content">
                <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/" class="header__logo"><?php echo $_smarty_tpl->tpl_vars['app_name']->value;?>
.</a>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1562188380696e6a7bdd13d3_41240067', "content");
?>

        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo smarty_modifier_date_format(time(),"%Y");?>
 <?php echo $_smarty_tpl->tpl_vars['app_name']->value;?>
. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

<?php }
/* {block "content"} */
class Block_1562188380696e6a7bdd13d3_41240067 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_1562188380696e6a7bdd13d3_41240067',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block "content"} */
}
