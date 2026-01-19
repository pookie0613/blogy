<?php
/* Smarty version 4.5.6, created on 2026-01-19 17:48:16
  from '/var/www/html/templates/pages/home.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_696e6e60dd6471_99136931',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '96d95b4b3352a0406a8352b29753c41e7382d412' => 
    array (
      0 => '/var/www/html/templates/pages/home.tpl',
      1 => 1768844564,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_696e6e60dd6471_99136931 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_853485596696e6e60dc4f46_96291060', "content");
?>


<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/main.tpl");
}
/* {block "content"} */
class Block_853485596696e6e60dc4f46_96291060 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_853485596696e6e60dc4f46_96291060',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>

    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['categories']->value, 'categoryData');
$_smarty_tpl->tpl_vars['categoryData']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['categoryData']->value) {
$_smarty_tpl->tpl_vars['categoryData']->do_else = false;
?>
        <section class="category-section">
            <div class="category-section__header">
                <h2 class="category-section__title"><?php echo mb_strtoupper((string) $_smarty_tpl->tpl_vars['categoryData']->value['category']['name'] ?? '', 'UTF-8');?>
</h2>
                <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/category/<?php echo $_smarty_tpl->tpl_vars['categoryData']->value['category']['id'];?>
" class="category-section__link">View All</a>
            </div>

            <div class="posts-grid">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['categoryData']->value['latest_posts'], 'post');
$_smarty_tpl->tpl_vars['post']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['post']->value) {
$_smarty_tpl->tpl_vars['post']->do_else = false;
?>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/post/<?php echo $_smarty_tpl->tpl_vars['post']->value['id'];?>
" class="post-card">
                        <div class="post-card__image">
                            <img src="<?php echo $_smarty_tpl->tpl_vars['post']->value['image'];?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['post']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'400\'%3E%3Crect fill=\'%23f5f5f5\' width=\'800\' height=\'400\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'20\' dy=\'10.5\' font-weight=\'bold\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\'%3EImage not available%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="post-card__content">
                            <h3 class="post-card__title"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['post']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</h3>
                            <time class="post-card__date" datetime="<?php echo $_smarty_tpl->tpl_vars['post']->value['created_at'];?>
">
                                <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['post']->value['created_at'],"%B %e, %Y");?>

                            </time>
                            <p class="post-card__excerpt"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['post']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
                        </div>
                    </a>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </div>
        </section>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);
}
}
/* {/block "content"} */
}
