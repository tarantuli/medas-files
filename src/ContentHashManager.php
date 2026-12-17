<?php

/*
 * Copyright (c) Patrick Morpey
 *
 * This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at https://mozilla.org/MPL/2.0/.
 */
declare(strict_types=1);

namespace Medas\Files;

use Medas\Core\{Attributes\Service, File};

#[Service]
readonly class ContentHashManager
{
    public function __construct(
        private \WeakMap $hashes = new \WeakMap(),
    )
    {
    }

    public function get(File $file): string
    {
        if (!$this->hashes->offsetExists($file)) {
            $this->hashes->offsetSet($file, sha1($file->content));
        }

        return $this->hashes->offsetGet($file);
    }
}
