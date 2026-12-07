<?php

/*
 * TLDers Domain Prices for Flarum.
 *
 * @license GPL-2.0-only
 */

use Flarum\Extend;
use s9e\TextFormatter\Configurator;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js'),

    // [tlders]com[/tlders], optional limit (1-10), theme (light|dark|auto), show (register,renew,transfer).
    // Only a placeholder is rendered; js/dist/forum.js loads https://www.tlders.com/embed.js to turn it into the widget.
    (new Extend\Formatter())
        ->configure(function (Configurator $configurator) {
            if (isset($configurator->BBCodes['tlders'])) {
                return;
            }

            $configurator->BBCodes->addCustom(
                '[tlders limit={RANGE=1,10;optional} theme={CHOICE=light,dark,auto;optional} show={SIMPLETEXT1;optional}]{SIMPLETEXT2}[/tlders]',
                '<div class="tlders-widget" data-tlders="" data-tld="{SIMPLETEXT2}" data-limit="{@limit}" data-theme="{@theme}" data-show="{@show}"></div>'
            );
        }),
];
