<?php defined('C5_EXECUTE') or exit('Access Denied.'); ?>

<div class="ccm-block-testimonial-wrapper agora-normal">

    <div class="ccm-block-testimonial container justify-space-between">
        <?php if ($image) { ?>
            <div class="ccm-block-testimonial-image col-1"><?php echo $image?></div>
        <?php } ?>

        <div class="ccm-block-testimonial-text col-10">

            <div class="ccm-block-testimonial-name">
                <?php echo h($name)?>
            </div>

        <?php if ($position && $company && $companyURL) { ?>
            <div class="ccm-block-testimonial-position">
                <?php echo t('%s, <a href="%s">%s</a>', h($position), h($companyURL), h($company)) ?>
            </div>
        <?php } ?>

        <?php if ($position && ! $company && $companyURL) { ?>
            <div class="ccm-block-testimonial-position">
                <?php echo t('<a href="%s">%s</a>', h($companyURL), h($position)) ?>
            </div>
        <?php } ?>

        <?php if ($position && $company && ! $companyURL) { ?>
            <div class="ccm-block-testimonial-position">
                <?php echo t('%s, %s', h($position), h($company))?>
            </div>
        <?php } ?>

        <?php if ($position && ! $company && ! $companyURL) { ?>
            <div class="ccm-block-testimonial-position">
                <?php echo h($position)?>
            </div>
        <?php } ?>

        <?php if ($paragraph) { ?>
            <div class="ccm-block-testimonial-paragraph"><?php echo h($paragraph)?></div>
        <?php } ?>

        </div>

    </div>

</div>
