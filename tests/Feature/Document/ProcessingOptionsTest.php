<?php

declare(strict_types=1);

namespace OpenDxp\Bundle\WebToPrintBundle\Tests\Feature\Document;

use __PHP_Incomplete_Class;
use OpenDxp\Bundle\WebToPrintBundle\Service\ProcessingOptionsStore;
use OpenDxp\TestFoundation\Container;
use stdClass;

it('unserializes no object from the stored processing options of a document', function () {
    $store = Container::get(ProcessingOptionsStore::class);

    $store->save(1, ['cssFile' => new stdClass()]);

    expect($store->load(1)['cssFile'])->toBeInstanceOf(__PHP_Incomplete_Class::class);
});
