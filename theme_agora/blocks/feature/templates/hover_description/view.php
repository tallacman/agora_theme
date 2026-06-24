<?php defined('C5_EXECUTE') or exit('Access Denied.'); ?>

<?php if ($linkURL) {
    ?>
    <a href="<?php echo h($linkURL) ?>">
<?php
} ?>
<div class="ccm-block-feature-item-hover-wrapper" title="<?php echo h(strip_tags($paragraph)) ?>">
    <div class="ccm-block-feature-item-hover">
        <div class="ccm-block-feature-item-hover-icon"><i class="fa fa-<?php echo h($icon) ?>"></i></div>
    </div>
    <div class="ccm-block-feature-item-hover-title"><?php echo h($title) ?></div>
</div>

<?php if ($linkURL) {
    ?>
    </a>
<?php
} ?>
