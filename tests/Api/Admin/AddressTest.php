<?php

namespace Thelia\Tests\Api\Admin;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Thelia\Tests\Api\CustomApiTestCase;
use Thelia\Tests\Api\FactoryModelTest;

class AddressTest extends CustomApiTestCase
{
    public function testGetAddressCollection(): void
    {
        $client = static::createClient();
        $client->request(Request::METHOD_GET, '/api/admin/addresses');

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testPostAddress(): void
    {
        $client = $this->createAuthenticatedClient(self::getAdminUser());

        $addressData = [
            'label' => __METHOD__,
            'firstname' => 'John',
            'lastname' => 'Doe',
            'address1' => '123 Main Street',
            'address2' => 'Apt 4',
            'address3' => 'Building B',
            'zipcode' => '12345',
            'company' => 'Company Inc',
            'cellphone' => '1234567890',
            'phone' => '0987654321',
            'city' => 'Anytown',
            'isDefault' => true,
            'country' => '/api/countries/1',
            'state' => '/api/states/1',
            'customer' => '/api/customers/1',
            'customerTitle' => '/api/customer_titles/1'
        ];

        $client->request(Request::METHOD_POST, '/api/admin/addresses', [
            'json' => $addressData
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);
    }

    public function testGetAddress(): void
    {
        $address = FactoryModelTest::createAddress();
        $client = static::createClient();
        $client->request(Request::METHOD_GET, '/api/admin/addresses/' . $address->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testUpdateAddress(): void
    {
        $address = FactoryModelTest::createAddress();
        $client = $this->createAuthenticatedClient(self::getAdminUser());

        $updatedData = [
            'label' => __METHOD__,
            'firstname' => 'John',
            'lastname' => 'Doe',
            'address1' => '123 Main Street',
            'address2' => 'Apt 4',
            'address3' => 'Building B',
            'zipcode' => '12345',
            'company' => 'Company Inc',
            'cellphone' => '1234567890',
            'phone' => '0987654321',
            'city' => 'Anytown',
            'isDefault' => true
        ];

        $response = $client->request(Request::METHOD_PUT, '/api/admin/addresses/' . $address->getId(), [
            'json' => $updatedData
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_OK);

        $responseData = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);
        foreach ($updatedData as $key => $value) {
            self::assertEquals($value, $responseData[$key]);
        }
    }

    public function testDeleteAddress(): void
    {
        $address = FactoryModelTest::createAddress();
        $client = $this->createAuthenticatedClient(self::getAdminUser());

        $client->request(Request::METHOD_DELETE, '/api/admin/addresses/' . $address->getId());

        self::assertResponseStatusCodeSame(Response::HTTP_NO_CONTENT);
    }
}
