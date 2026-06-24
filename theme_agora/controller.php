<?php

namespace Concrete\Package\ThemeAgora;

use Concrete\Core\Package\Package;
use Concrete\Core\Page\Template as PageTemplate;
use Concrete\Package\ThemeAgora\Src\Juiced;
use Concrete\Core\Page\Theme\Theme as PageTheme;

defined('C5_EXECUTE') or exit('Access Denied.');

class Controller extends Package
{
    protected $pkgHandle = 'theme_agora';

    protected $appVersionRequired = '9.3.0';

    protected $pkgVersion = '3.0.0';

    protected $pkgAutoloaderRegistries = [
        'src' => '\Concrete\Package\ThemeAgora\Src',
    ];

    public function getPackageName()
    {
        return t('Agora');
    }

    public function getPackageDescription()
    {
        return t('A simple, clean, responsive theme for Concrete CMS 9.');
    }

    public function on_start()
    {
        $manager = $this->app->make('manager/grid_framework');
        $manager->extend('Juiced', function () {
            return new Juiced();
        });
    }

    public function install()
    {
        $pkg = parent::install();

        if (! PageTemplate::getByHandle('wider_sidebar')) {
            PageTemplate::add('wider_sidebar', t('Wider Sidebar'), 'full.png', $pkg);
        }

        PageTheme::add('agora', $pkg);
    }
}
