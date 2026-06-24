<?php

namespace Concrete\Package\ThemeAgora\Theme\Agora;

use Concrete\Core\Page\Theme\Theme;

class PageTheme extends Theme
{
    // theme does not use bootstrap3

    protected $pThemeGridFrameworkHandle = 'Juiced';

    public function registerAssets()
    {
        $this->requireAsset('javascript', 'jquery');
    }

    public function getThemeName()
    {
        return t('Agora');
    }

    public function getThemeDescription()
    {
        return t('A simple, clean, responsive theme for Concrete CMS 9.');
    }

    public function getThemeBlockClasses()
    {
        return [
            'social_links' => ['round'],
        ];
    }

    public function getThemeResponsiveImageMap()
    {
        return [
            'xlarge' => '1100px',
            'large' => '992px',
            'medium' => '768px',
            'small' => '0',
        ];
    }
}
