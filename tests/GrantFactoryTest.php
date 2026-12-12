<?php
/*
 * PSX is an open source PHP framework to develop RESTful APIs.
 * For the current version and information visit <https://phpsx.org>
 *
 * Copyright (c) Christoph Kappestein
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace PSX\OAuth2\Tests;

use PHPUnit\Framework\TestCase;
use PSX\OAuth2\Grant\AuthorizationCode;
use PSX\OAuth2\GrantFactory;

/**
 * GrantFactoryTest
 *
 * @author  Christoph Kappestein
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class GrantFactoryTest extends TestCase
{
    public function testAuthorizationCodeWithCodeVerifier(): void
    {
        $grant = GrantFactory::factory([
            'grant_type'    => 'authorization_code',
            'code'          => 'SplxlOBeZQQYbYS6WxSbIA',
            'client_id'     => 's6BhdRkqt3',
            'code_verifier' => 'dBjftJeZ4CVP-mB92K27uhbUJU1p1r_wW1gFWFOEjXk',
        ]);

        $this->assertInstanceOf(AuthorizationCode::class, $grant);
        $this->assertSame('s6BhdRkqt3', $grant->getClientId());
        $this->assertNull($grant->getClientSecret());
        $this->assertSame('dBjftJeZ4CVP-mB92K27uhbUJU1p1r_wW1gFWFOEjXk', $grant->getCodeVerifier());
        $this->assertSame('dBjftJeZ4CVP-mB92K27uhbUJU1p1r_wW1gFWFOEjXk', $grant->toArray()['code_verifier'] ?? null);
    }

    public function testAuthorizationCodeWithoutCodeVerifier(): void
    {
        $grant = GrantFactory::factory([
            'grant_type' => 'authorization_code',
            'code'       => 'SplxlOBeZQQYbYS6WxSbIA',
        ]);

        $this->assertInstanceOf(AuthorizationCode::class, $grant);
        $this->assertNull($grant->getCodeVerifier());
        $this->assertArrayNotHasKey('code_verifier', $grant->toArray());
    }
}
