<?php
defined('C5_EXECUTE') or exit('Access Denied.');

use Concrete\Core\Page\Page;

$navItems = $controller->getNavItems();
$page = Page::getCurrentPage();

foreach ($navItems as $navItem) {
    $classes = [];

    if ($navItem->isCurrent) {
        $classes[] = 'nav-selected';
    }

    if ($navItem->inPath) {
        $classes[] = 'nav-path-selected';
    }

    if ($navItem->hasSubmenu) {
        $classes[] = 'nav-has-submenu';
    }

    $navItem->classes = implode(' ', $classes);
}

if (count($navItems) > 0) {
    echo '<ul id="menu" class="slicknav-one">';

    foreach ($navItems as $navItem) {
        $classes = h($navItem->classes);
        $target = in_array($navItem->target, ['_blank', '_parent', '_self', '_top'], true)
            ? $navItem->target
            : '_self';

        echo '<li class="' . $classes . '">';
        $submenuAttributes = $navItem->hasSubmenu ? ' aria-haspopup="true"' : '';
        echo '<a href="' . h($navItem->url) . '" target="' . h($target) . '" class="' . $classes . '"' . $submenuAttributes . '>' . $navItem->name . '</a>';

        if ($navItem->hasSubmenu) {
            echo '<ul>';
        } else {
            echo '</li>';
            echo str_repeat('</ul></li>', (int) $navItem->subDepth);
        }
    }

    echo '</ul>';
} elseif (is_object($page) && $page->isEditMode()) {
    ?>
    <div class="ccm-edit-mode-disabled-item"><?php echo t('Empty Auto-Nav Block.') ?></div>
    <?php
}
