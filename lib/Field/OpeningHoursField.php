<?php

namespace GearsDigital\WeAreOpen\Field;

use GearsDigital\WeAreOpen\Support\Api;
use GearsDigital\WeAreOpen\Support\SiteYamlKeys;
use GearsDigital\WeAreOpen\Support\SiteYamlReader;
use Kirby\Form\Field\DisplayField;

/**
 * The `openinghours` blueprint field — lets We Are Open be dropped into any
 * blueprint (site.yml, a page, ...) instead of only living in its own view.
 *
 * Replaces the Kirby 5 section of the same name (Kirby 6 dropped custom
 * sections). It holds no form value: edits are saved through the plugin's
 * own `we-are-open/save` API route, exactly like the standalone view.
 */
class OpeningHoursField extends DisplayField
{
    public function label(): string
    {
        if ($this->label === null || $this->label === []) {
            return t('we-are-open.title');
        }

        return parent::label();
    }

    public function props(): array
    {
        $isPro = class_exists('GearsDigital\\WeAreOpenPro\\Support\\Api');
        $hours = SiteYamlReader::get(SiteYamlKeys::OPENHOURS);

        return [
            ...parent::props(),
            'isPro' => $isPro,
            'openHours' => $isPro ? $hours : Api::normalizeOpenHours($hours),
            'defaultStartTime' => option('gearsdigital.we-are-open.defaultStartTime', '08:00:00'),
            'defaultEndTime' => option('gearsdigital.we-are-open.defaultEndTime', '17:00:00'),
        ];
    }
}
