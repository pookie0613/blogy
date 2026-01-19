<?php
/* Smarty version 4.5.6, created on 2026-01-19 17:48:26
  from '/var/www/html/templates/pages/post.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_696e6e6a37a859_36462080',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8e396516de468f95ae784bf57ef3902c9410ae0b' => 
    array (
      0 => '/var/www/html/templates/pages/post.tpl',
      1 => 1768844564,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_696e6e6a37a859_36462080 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1511499167696e6e6a36bac8_17815128', "content");
?>


<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/main.tpl");
}
/* {block "content"} */
class Block_1511499167696e6e6a36bac8_17815128 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_1511499167696e6e6a36bac8_17815128',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>

    <article class="post-detail">
        <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/" class="back-button">← Back to Home</a>
        <div class="post-detail__header">
            <h1 class="post-detail__title"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['post']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</h1>
            <div class="post-detail__meta">
                <time datetime="<?php echo $_smarty_tpl->tpl_vars['post']->value['created_at'];?>
"><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['post']->value['created_at'],"%B %e, %Y");?>
</time>
                <span class="post-detail__views"><?php echo $_smarty_tpl->tpl_vars['post']->value['view_count'];?>
 views</span>
            </div>
            <?php if (!empty($_smarty_tpl->tpl_vars['post']->value['categories'])) {?>
                <div class="post-detail__categories">
                    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['post']->value['categories'], 'category');
$_smarty_tpl->tpl_vars['category']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['category']->value) {
$_smarty_tpl->tpl_vars['category']->do_else = false;
?>
                        <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/category/<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
" class="post-detail__category"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['category']->value['name'], ENT_QUOTES, 'UTF-8', true);?>
</a>
                    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </div>
            <?php }?>
        </div>

        <?php if ($_smarty_tpl->tpl_vars['post']->value['image']) {?>
            <div class="post-detail__image">
                <img src="<?php echo $_smarty_tpl->tpl_vars['post']->value['image'];?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['post']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'400\'%3E%3Crect fill=\'%23f5f5f5\' width=\'800\' height=\'400\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'20\' dy=\'10.5\' font-weight=\'bold\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\'%3EImage not available%3C/text%3E%3C/svg%3E';">
            </div>
        <?php }?>

        <div class="post-detail__content">
            <p class="post-detail__description"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['post']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
            <div class="post-detail__body">
                <?php echo nl2br((string) $_smarty_tpl->tpl_vars['post']->value['content'], (bool) 1);?>

            </div>
        </div>
    </article>

    <?php if (!empty($_smarty_tpl->tpl_vars['related_posts']->value)) {?>
        <section class="related-posts">
            <h2 class="related-posts__title">Related Posts</h2>
            <div class="posts-grid">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['related_posts']->value, 'relatedPost');
$_smarty_tpl->tpl_vars['relatedPost']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['relatedPost']->value) {
$_smarty_tpl->tpl_vars['relatedPost']->do_else = false;
?>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/post/<?php echo $_smarty_tpl->tpl_vars['relatedPost']->value['id'];?>
" class="post-card">
                        <div class="post-card__image">
                            <img src="<?php echo $_smarty_tpl->tpl_vars['relatedPost']->value['image'];?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['relatedPost']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'400\'%3E%3Crect fill=\'%23f5f5f5\' width=\'800\' height=\'400\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'20\' dy=\'10.5\' font-weight=\'bold\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\'%3EImage not available%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="post-card__content">
                            <h3 class="post-card__title"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['relatedPost']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</h3>
                            <time class="post-card__date" datetime="<?php echo $_smarty_tpl->tpl_vars['relatedPost']->value['created_at'];?>
">
                                <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['relatedPost']->value['created_at'],"%B %e, %Y");?>

                            </time>
                            <p class="post-card__excerpt"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['relatedPost']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
                        </div>
                    </a>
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
