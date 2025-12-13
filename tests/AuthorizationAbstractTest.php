<?php
/*
 * PSX is an open source PHP framework to develop RESTful APIs.
 * For the current version and information visit <https://phpsx.org>
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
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

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PSX\OAuth2\AuthorizationAbstract;
use PSX\OAuth2\Exception;
use RuntimeException;

/**
 * AuthorizationAbstractTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class AuthorizationAbstractTest extends TestCase
{
    #[DataProvider('errorProvider')]
    public function testNormalErrorException($error, $class)
    {
        try {
            AuthorizationAbstract::throwErrorException(array(
                'error' => $error,
                'error_description' => 'Foobar',
                'error_uri' => 'http://foo.bar'
            ));
        } catch (Exception\ErrorExceptionAbstract $e) {
            $this->assertInstanceOf($class, $e);
            $this->assertEquals($error, $e->getType());
        }
    }

    public static function errorProvider(): array
    {
        return [
            ['access_denied', Exception\AccessDeniedException::class],
            ['invalid_client', Exception\InvalidClientException::class],
            ['invalid_grant', Exception\InvalidGrantException::class],
            ['invalid_request', Exception\InvalidRequestException::class],
            ['invalid_scope', Exception\InvalidScopeException::class],
            ['server_error', Exception\ServerErrorException::class],
            ['temporarily_unavailable', Exception\TemporarilyUnavailableException::class],
            ['unauthorized_client', Exception\UnauthorizedClientException::class],
            ['unsupported_grant_type', Exception\UnsupportedGrantTypeException::class],
            ['unsupported_response_type', Exception\UnsupportedResponseTypeException::class],
        ];
    }

    public function testEmptyErrorException()
    {
        $this->expectException(Exception\MissingParameterException::class);

        AuthorizationAbstract::throwErrorException([]);
    }

    public function testUnknownErrorException()
    {
        $this->expectException(RuntimeException::class);

        AuthorizationAbstract::throwErrorException(array(
            'error' => 'foobar',
        ));
    }
}
