<?php

declare(strict_types=1);

use a9f\FractorXml\XmlFileProcessor;
use PLUS\GrumPHPConfig\FractorSettings;

return FractorSettings::apply()
    ->withSkip([
        XmlFileProcessor::class,
    ]);
