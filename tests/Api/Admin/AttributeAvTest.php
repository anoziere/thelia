<?php

namespace Thelia\Tests\Api\Admin;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Thelia\Tests\Api\CustomApiTestCase;
use Thelia\Tests\Api\FactoryModelTest;

class AttributeAvTest extends CustomApiTestCase
{
    public function testPostAttributeAv(): void
    {
        $client = $this->createAuthenticatedClient(self::getAdminUser());

        $attributeAvData = [
            'position' => 1,
            'i18ns' => [
                'en_US' => [
                    'title' => 'en_US title',
                    'description' => 'en_US description',
                    'chapo' => 'en_US chapo',
                    'postscriptum' => 'en_US postscriptum'
                ],
                'fr_FR' => [
                    'title' => 'fr_FR title',
                    'description' => 'fr_FR description',
                    'chapo' => 'fr_FR chapo',
                    'postscriptum' => 'fr_FR postscriptum'
                ]
            ]
        ];

        $client->request(Request::METHOD_POST, '/api/admin/attribute_avs', [
            'json' => $attributeAvData
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);
    }

    public function testGetAttributeAv(): void
    {
        $attributeAv = FactoryModelTest::createAttributeAv();
        $client = static::createClient();
        $client->request(Request::METHOD_GET, '/api/admin/attribute_avs/' . $attributeAv->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testUpdateAttributeAv(): void
    {
        $attributeAv = FactoryModelTest::createAttributeAv();
        $client = $this->createAuthenticatedClient(self::getAdminUser());

        $updatedData = [
            'position' => 1,
            'i18ns' => [
                'en_US' => [
                    'title' => 'en_US title',
                    'description' => 'en_US description',
                    'chapo' => 'en_US chapo',
                    'postscriptum' => 'en_US postscriptum'
                ],
                'fr_FR' => [
                    'title' => 'fr_FR title',
                    'description' => 'fr_FR description',
                    'chapo' => 'fr_FR chapo',
                    'postscriptum' => 'fr_FR postscriptum'
                ]
            ]
        ];

        $client->request(Request::METHOD_PUT, '/api/admin/attribute_avs/' . $attributeAv->getId(), [
            'json' => $updatedData
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_OK);

        $response = $client->request(Request::METHOD_PUT, '/api/admin/attribute_avs/' . $attributeAv->getId(), [
            'json' => $updatedData
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_OK);

        $responseData = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);
        foreach ($updatedData as $key => $value) {
            self::assertEquals($value, $responseData[$key]);
        }
    }

    public function testDeleteAttributeAv(): void
    {
        $attributeAv = FactoryModelTest::createAttributeAv();
        $client = $this->createAuthenticatedClient(self::getAdminUser());

        $client->request(Request::METHOD_DELETE, '/api/admin/attribute_avs/' . $attributeAv->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_NO_CONTENT);
    }
}
