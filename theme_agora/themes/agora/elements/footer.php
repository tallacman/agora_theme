<?php
defined('C5_EXECUTE') or exit('Access Denied.');

use Concrete\Core\Area\Area;
use Concrete\Core\Support\Facade\Application;
use Concrete\Core\View\View;

$app = Application::getFacadeApplication();
$site = $app->make('site')->getSite();
?>


	<footer class="container full-width">
		<div class="col-12">
			<div class="container gutters-all border-top">
				<div class="col-12 col-sm-6">
					&copy; <?php echo h(date('Y')) ?> <?php echo h($site->getSiteName()) ?>
				</div>
				<div class="col-6 col-sm-3 text-right">
					<?php
                    $a = new Area('Login');
                    $a->display($c);
?>
				</div>
				<div id="ccm-account-menu-container" class="col-6 col-sm-3">
					<!--  this is new in c5 v8     -->
				</div>
			</div>
		</div>
	</footer>

</div>

</div> <!--  end ccm-page wrapper   -->


<!--  theme javascripts     -->
<script src="<?php echo h($view->getThemePath()) ?>/js/slicknav.js"></script>

<script>
(function ($) {
'use strict';

$('#menu').slicknav({
label: <?php echo json_encode(t('Menu')) ?>,
duration: 200,
easingOpen: 'swing',
easingClose: 'swing',
closedSymbol: '▼',
openedSymbol: '▲',
prependTo: '#slicknav',
appendTo: '',
parentTag: 'a',
closeOnClick: false,
allowParentLinks: true,
nestedParentLinks: true,
showChildren: false,
removeIds: true,
removeClasses: false,
removeStyles: false,
brand: ''
});
}(jQuery));
</script>



<?php View::element('footer_required'); ?>

</body>
</html>
