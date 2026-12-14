<?php

declare(strict_types=1);

/**
 * OpenDXP
 *
 * This source file is licensed under the GNU General Public License version 3 (GPLv3).
 *
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 * @copyright  Copyright (c) Pimcore GmbH (https://pimcore.com)
 * @copyright  Modification Copyright (c) OpenDXP (https://www.opendxp.io)
 * @license    https://www.gnu.org/licenses/gpl-3.0.html  GNU General Public License version 3 (GPLv3)
 */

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
