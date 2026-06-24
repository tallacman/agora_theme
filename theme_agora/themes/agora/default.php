<?php
defined('C5_EXECUTE') or exit('Access Denied.');

use Concrete\Core\Area\Area;
use Concrete\Core\Area\GlobalArea;

$this->inc('elements/header.php'); ?>

        <div class="container full-width content">
            <div class="col-12">
                <div class="container">
                    <div class="col-12 col-xs-4 col-sm-4 col-md-3 sidebar border-right">
                        <div class="container gutters-all">
                            <nav class="col-12">
                                <?php
                                $a = new GlobalArea('Header Navigation');
                                $a->setCustomTemplate('autonav', 'slicknav');
                                $a->display();
?>
                            </nav>
                        </div>
                        <div class="container gutters-all">
                            <div class="col-12">
                                <?php
                                $a = new Area('Sidebar');
                                $a->display($c);
?>
                            </div>
                        </div>
                        <div class="container gutters-all">
                            <div class="col-12">
                                <?php
                                $a = new GlobalArea('Global Sidebar');
                                $a->display();
?>
                            </div>
                        </div>
                    </div>
                    <main class="col-12 col-xs-12 col-sm-8 col-md-9">
                        <div class="container">
                            <div class="col-12">
                                <?php
                                $a = new Area('Gallery');
                                $a->display($c);
?>
                            </div>
                        </div>
                        <div class="container gutters">
                            <div class="col-12">
                                <?php
                                $a = new Area('Main');
                                $a->display($c);
?>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>

<?php $this->inc('elements/footer.php'); ?>
