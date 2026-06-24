<?php
defined('C5_EXECUTE') or exit('Access Denied.');

use Concrete\Core\Area\GlobalArea;
use Concrete\Core\Localization\Localization;
use Concrete\Core\Support\Facade\Application;
use Concrete\Core\View\View;

$app = Application::getFacadeApplication();
$html = $app->make('helper/html');
?>

<!doctype html>
<html lang="<?php echo h(Localization::activeLanguage()) ?>">
<head>
    <?php View::element('header_required'); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo $html->css($view->getStylesheet('main.less')) ?>
    <link rel="stylesheet" href="<?php echo h($view->getThemePath()) ?>/css/styles.css">
</head>

<body>
    <div class="<?php echo h($c->getPageWrapperClass()) ?>">
        <div class="full-height">

        <div id="slicknav">
<!--  slicknav gets attached here     -->
        </div>

        <header class="container full-width">
            <div class="col-12">
                <div class="container gutters-all border-bottom">
                    <div class="col-12 sitename">
                        <?php
                        $a = new GlobalArea('Header Site Title');
                        $a->display();
?>
                    </div>
                </div>
            </div>
        </header>
