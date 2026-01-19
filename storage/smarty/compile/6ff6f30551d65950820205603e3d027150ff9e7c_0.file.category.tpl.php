<?php
/* Smarty version 4.5.6, created on 2026-01-19 17:31:39
  from '/var/www/html/templates/pages/category.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_696e6a7bdc5fb6_09115865',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6ff6f30551d65950820205603e3d027150ff9e7c' => 
    array (
      0 => '/var/www/html/templates/pages/category.tpl',
      1 => 1768843677,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_696e6a7bdc5fb6_09115865 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_367821971696e6a7bdaf0d8_44357180', "content");
?>


<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, "layouts/main.tpl");
}
/* {block "content"} */
class Block_367821971696e6a7bdaf0d8_44357180 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_367821971696e6a7bdaf0d8_44357180',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>

    <section class="category-page">
        <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/" class="back-button">← Back to Home</a>
        <div class="category-page__header">
            <h1 class="category-page__title"><?php echo mb_strtoupper((string) $_smarty_tpl->tpl_vars['category']->value['name'] ?? '', 'UTF-8');?>
</h1>
            <p class="category-page__description"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['category']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
        </div>

        <div class="category-page__controls">
            <form method="GET" action="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/category/<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
" class="sort-form">
                <label for="sort">Sort by:</label>
                <select name="sort" id="sort" onchange="this.form.submit()">
                    <option value="created_at" <?php if (((($tmp = $_GET['sort'] ?? null)===null||$tmp==='' ? 'created_at' ?? null : $tmp)) == 'created_at') {?>selected<?php }?>>Date</option>
                    <option value="view_count" <?php if (((($tmp = $_GET['sort'] ?? null)===null||$tmp==='' ? 'created_at' ?? null : $tmp)) == 'view_count') {?>selected<?php }?>>Views</option>
                </select>
                <select name="order" id="order" onchange="this.form.submit()">
                    <option value="DESC" <?php if (((($tmp = $_GET['order'] ?? null)===null||$tmp==='' ? 'DESC' ?? null : $tmp)) == 'DESC') {?>selected<?php }?>>Descending</option>
                    <option value="ASC" <?php if (((($tmp = $_GET['order'] ?? null)===null||$tmp==='' ? 'DESC' ?? null : $tmp)) == 'ASC') {?>selected<?php }?>>Ascending</option>
                </select>
            </form>
        </div>

        <div class="posts-list">
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['posts']->value, 'post');
$_smarty_tpl->tpl_vars['post']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['post']->value) {
$_smarty_tpl->tpl_vars['post']->do_else = false;
?>
                <article class="post-item">
                    <div class="post-item__image">
                        <img src="<?php echo $_smarty_tpl->tpl_vars['post']->value['image'];?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['post']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
" onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'400\'%3E%3Crect fill=\'%23f5f5f5\' width=\'800\' height=\'400\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'20\' dy=\'10.5\' font-weight=\'bold\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\'%3EImage not available%3C/text%3E%3C/svg%3E';">
                    </div>
                    <div class="post-item__content">
                        <h2 class="post-item__title">
                            <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/post/<?php echo $_smarty_tpl->tpl_vars['post']->value['id'];?>
"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['post']->value['title'], ENT_QUOTES, 'UTF-8', true);?>
</a>
                        </h2>
                        <time class="post-item__date" datetime="<?php echo $_smarty_tpl->tpl_vars['post']->value['created_at'];?>
">
                            <?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['post']->value['created_at'],"%B %e, %Y");?>

                        </time>
                        <p class="post-item__description"><?php echo htmlspecialchars((string)$_smarty_tpl->tpl_vars['post']->value['description'], ENT_QUOTES, 'UTF-8', true);?>
</p>
                        <div class="post-item__meta">
                            <span class="post-item__views"><?php echo $_smarty_tpl->tpl_vars['post']->value['view_count'];?>
 views</span>
                        </div>
                    </div>
                </article>
            <?php
}
if ($_smarty_tpl->tpl_vars['post']->do_else) {
?>
                <p class="no-posts">No posts found in this category.</p>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </div>

        <?php if ($_smarty_tpl->tpl_vars['pagination']->value['total_pages'] > 1) {?>
            <div class="pagination">
                <?php if ($_smarty_tpl->tpl_vars['pagination']->value['current_page'] > 1) {?>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/category/<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
?page=<?php echo $_smarty_tpl->tpl_vars['pagination']->value['current_page']-1;?>
&sort=<?php echo (($tmp = $_GET['sort'] ?? null)===null||$tmp==='' ? 'created_at' ?? null : $tmp);?>
&order=<?php echo (($tmp = $_GET['order'] ?? null)===null||$tmp==='' ? 'DESC' ?? null : $tmp);?>
" class="pagination__link">Previous</a>
                <?php }?>

                <?php
$_smarty_tpl->tpl_vars['page'] = new Smarty_Variable(null, $_smarty_tpl->isRenderingCache);$_smarty_tpl->tpl_vars['page']->step = 1;$_smarty_tpl->tpl_vars['page']->total = (int) ceil(($_smarty_tpl->tpl_vars['page']->step > 0 ? $_smarty_tpl->tpl_vars['pagination']->value['total_pages']+1 - (1) : 1-($_smarty_tpl->tpl_vars['pagination']->value['total_pages'])+1)/abs($_smarty_tpl->tpl_vars['page']->step));
if ($_smarty_tpl->tpl_vars['page']->total > 0) {
for ($_smarty_tpl->tpl_vars['page']->value = 1, $_smarty_tpl->tpl_vars['page']->iteration = 1;$_smarty_tpl->tpl_vars['page']->iteration <= $_smarty_tpl->tpl_vars['page']->total;$_smarty_tpl->tpl_vars['page']->value += $_smarty_tpl->tpl_vars['page']->step, $_smarty_tpl->tpl_vars['page']->iteration++) {
$_smarty_tpl->tpl_vars['page']->first = $_smarty_tpl->tpl_vars['page']->iteration === 1;$_smarty_tpl->tpl_vars['page']->last = $_smarty_tpl->tpl_vars['page']->iteration === $_smarty_tpl->tpl_vars['page']->total;?>
                    <?php if ($_smarty_tpl->tpl_vars['page']->value == $_smarty_tpl->tpl_vars['pagination']->value['current_page']) {?>
                        <span class="pagination__current"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</span>
                    <?php } else { ?>
                        <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/category/<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
?page=<?php echo $_smarty_tpl->tpl_vars['page']->value;?>
&sort=<?php echo (($tmp = $_GET['sort'] ?? null)===null||$tmp==='' ? 'created_at' ?? null : $tmp);?>
&order=<?php echo (($tmp = $_GET['order'] ?? null)===null||$tmp==='' ? 'DESC' ?? null : $tmp);?>
" class="pagination__link"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</a>
                    <?php }?>
                <?php }
}
?>

                <?php if ($_smarty_tpl->tpl_vars['pagination']->value['current_page'] < $_smarty_tpl->tpl_vars['pagination']->value['total_pages']) {?>
                    <a href="<?php echo $_smarty_tpl->tpl_vars['base_url']->value;?>
/category/<?php echo $_smarty_tpl->tpl_vars['category']->value['id'];?>
?page=<?php echo $_smarty_tpl->tpl_vars['pagination']->value['current_page']+1;?>
&sort=<?php echo (($tmp = $_GET['sort'] ?? null)===null||$tmp==='' ? 'created_at' ?? null : $tmp);?>
&order=<?php echo (($tmp = $_GET['order'] ?? null)===null||$tmp==='' ? 'DESC' ?? null : $tmp);?>
" class="pagination__link">Next</a>
                <?php }?>
            </div>
        <?php }?>
    </section>
<?php
}
}
/* {/block "content"} */
}
