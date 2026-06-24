<?php
defined('C5_EXECUTE') or exit('Access Denied.');
use Concrete\Core\Page\Page;

$th = app('helper/text');
$dh = app('helper/date');
$c = Page::getCurrentPage();
?>

<div class="ccm-block-page-list-thumbnail-grid-wrapper container">

    <?php if ($pageListTitle) { ?>
        <div class="ccm-block-page-list-header">
            <h5><?php echo h($pageListTitle)?></h5>
        </div>
    <?php } ?>

    <?php foreach ($pages as $page) {

        $title = $page->getCollectionName();
        $url = $page->getCollectionPointerExternalLink() ?: $page->getCollectionLink();
        $target = ($page->getCollectionPointerExternalLink() != '' && $page->openCollectionPointerExternalLinkInNewWindow()) ? '_blank' : $page->getAttribute('nav_target');
        $target = empty($target) ? '_self' : $target;
        $target = in_array($target, ['_blank', '_parent', '_self', '_top'], true) ? $target : '_self';
        $thumbnail = $page->getAttribute('thumbnail');
        $hoverLinkText = $title;
        $description = $page->getCollectionDescription();
        $description = $controller->truncateSummaries ? $th->wordSafeShortText($description, $controller->truncateChars) : $description;
        $date = $dh->formatDateTime($page->getCollectionDatePublic(), true);
        if ($useButtonForLink) {
            $hoverLinkText = $buttonLinkText;
        }

        ?>

        <div class="ccm-block-page-list-page-entry-grid-item col-12 col-sm-6 col-lg-4">

        <?php if (is_object($thumbnail)) { ?>
            <div class="ccm-block-page-list-page-entry-grid-thumbnail">
                <a href="<?php echo h($url) ?>" target="<?php echo h($target) ?>"><?php
                $img = app('html/image', ['f' => $thumbnail]);
            $tag = $img->getTag();
            $tag->addClass('img-responsive');
            echo $tag;
            ?>
                    <div class="ccm-block-page-list-page-entry-grid-thumbnail-hover">
                        <div class="ccm-block-page-list-page-entry-grid-thumbnail-title-wrapper">
                        <div class="ccm-block-page-list-page-entry-grid-thumbnail-title">
                            <i class="ccm-block-page-list-page-entry-grid-thumbnail-icon"></i>
                            <?php echo h($hoverLinkText) ?>
                        </div>
                        </div>
                    </div>
                </a>

                <?php if ($useButtonForLink) { ?>
                <div class="ccm-block-page-list-title">
                    <?php echo h($title) ?>
                </div>
                <?php } ?>

                <?php if ($includeDate) { ?>
                    <div class="ccm-block-page-list-date"><?php echo h($date) ?></div>
                <?php } ?>

                <?php if ($includeDescription) { ?>
                    <div class="ccm-block-page-list-description">
                        <?php echo h($description) ?>
                    </div>
                <?php } ?>

            </div>
        <?php } ?>

        </div>

	<?php } ?>

    <?php if (count($pages) == 0) { ?>
        <div class="ccm-block-page-list-no-pages"><?php echo h($noResultsMessage)?></div>
    <?php }?>

</div>

<?php if ($showPagination) { ?>
    <?php echo $pagination; ?>
<?php } ?>

<?php if ($c->isEditMode() && $controller->isBlockEmpty()) { ?>
    <div class="ccm-edit-mode-disabled-item"><?php echo t('Empty Page List Block.')?></div>
<?php } ?>
