<?php

namespace Thelia\Tests\Api;


use Thelia\Api\Resource\Address;
use Thelia\Api\Resource\Attribute;
use Thelia\Api\Resource\AttributeAv;
use Thelia\Api\Resource\Country;
use Thelia\Api\Resource\Customer;
use Thelia\Api\Resource\CustomerTitle;
use Thelia\Api\Resource\Lang;
use Thelia\Api\Resource\State;
use Thelia\Model\Admin;

class FactoryModelTest
{
    public static function createAdmin(array $overrides = []): Admin
    {
        $defaultData = [
            'username' => 'admin',
            'password' => 'admin'
        ];

        return self::create(Admin::class, array_merge($defaultData, $overrides));
    }

    public static function createAddress(array $overrides = []): Address
    {
        $country = self::createCountry();
        $state = self::createState();
        $customer = self::createCustomer();
        $customerTitle = self::createCustomerTitle();

        $defaultData = [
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
            'country' => $country->getId(),
            'state' => $state->getId(),
            'customer' => $customer->getId(),
            'customerTitle' => $customerTitle->getId()
        ];

        return self::create(Address::class, array_merge($defaultData, $overrides));
    }

    public static function createAttribute(array $overrides = []): Attribute
    {
        $defaultData = [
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

        return self::create(Attribute::class, array_merge($defaultData, $overrides));
    }

    public static function createAttributeAv(array $overrides = []): AttributeAv
    {
        $attribute = self::createAttribute();
        $defaultData = [
            'attribute' => $attribute->getId(),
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

        return self::create(AttributeAv::class, array_merge($defaultData, $overrides));
    }

    public static function createCustomer(array $overrides = []): Customer
    {
        $customerTitle = self::createCustomerTitle();
        $lang = self::createLang();
        $defaultData = [
            'customerTitle' => $customerTitle->getId(),
            'lang' => $lang->getId(),
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john.doe@example.com',
            'password' => 'securepassword',
            'reseller' => false,
            'discount' => 0.0,
            'addresses' => []
        ];

        return self::create(Customer::class, array_merge($defaultData, $overrides));
    }

    public static function createCustomerTitle(array $overrides = []): CustomerTitle
    {
        $defaultData = [
            'position' => '1',
            'byDefault' => 1,
            'i18ns' => [
                'en_US' => [
                    'locale' => 'en_US',
                    'short' => 'Mr',
                    'long' => 'Mister'
                ],
                'fr_FR' => [
                    'locale' => 'fr_FR',
                    'short' => 'M',
                    'long' => 'Monsieur'
                ]
            ]
        ];

        return self::create(CustomerTitle::class, array_merge($defaultData, $overrides));
    }

    public static function createLang(array $overrides = []): Lang
    {
        $defaultData = [
            'title' => 'English',
            'code' => 'en',
            'locale' => 'en_US',
            'url' => 'http://example.com',
            'dateFormat' => 'Y-m-d',
            'timeFormat' => 'H:i:s',
            'datetimeFormat' => 'Y-m-d H:i:s',
            'decimalSeparator' => '.',
            'thousandsSeparator' => ',',
            'active' => true,
            'visible' => true,
            'decimals' => '2',
            'byDefault' => true,
            'position' => 1,
        ];

        return self::create(Lang::class, array_merge($defaultData, $overrides));
    }

    public static function createCountry(array $overrides = []): Country
    {
        $defaultData = [
            'visible' => true,
            'isocode' => 'FR',
            'isoalpha2' => 'FR',
            'isoalpha3' => 'FR',
            'hasStates' => false,
            'needZipCode' => true,
            'zipCodeFormat' => '',
            'byDefault' => false,
            'shopCountry' => false,
        ];

        return self::create(Country::class, array_merge($defaultData, $overrides));
    }

    public static function createState(array $overrides = []): State
    {
        $country = self::createCountry();
        $defaultData = [
            'visible' => true,
            'isocode' => 'ST',
            'country' => $country->getId(),
            'i18ns' => [
                'en_US' => [
                    'locale' => 'en_US',
                    'title' => 'France'
                ],
                'fr_FR' => [
                    'locale' => 'fr_FR',
                    'title' => 'France'
                ]
            ]
        ];

        return self::create(State::class, array_merge($defaultData, $overrides));
    }


    private static function create(string $class, array $data)
    {
        $object = new $class();

        foreach ($data as $key => $value) {
            $setterMethod = 'set' . ucfirst($key);
            if (method_exists($object, $setterMethod)) {
                $object->$setterMethod($value);
            }
        }

        $object->save();

        return $object;
    }
}
