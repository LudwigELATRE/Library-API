<?php

namespace App\Filter;

use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\PropertyInfo\Type;

final class AuthorSearchFilter extends AbstractFilter
{
    protected function filterProperty(
        string $property,
        $value,
        QueryBuilder $queryBuilder,
        QueryNameGeneratorInterface $queryNameGenerator,
        string $resourceClass,
        ?Operation $operation = null,
        array $context = []
    ): void {
        if ($property !== 'authorSearch' || empty($value)) {
            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];
        $parameterName = $queryNameGenerator->generateParameterName('authorSearch');

        // Split the search value into parts
        $parts = explode(' ', trim($value));

        if (count($parts) >= 2) {
            // If we have multiple parts, assume first is firstName and rest is lastName
            $firstName = $parts[0];
            $lastName = implode(' ', array_slice($parts, 1));

            $firstNameParam = $queryNameGenerator->generateParameterName('firstName');
            $lastNameParam = $queryNameGenerator->generateParameterName('lastName');

            $queryBuilder
                ->andWhere(sprintf(
                    '%s.author IS NOT NULL AND %s.author IN (SELECT a.id FROM App\Entity\Author a WHERE a.firstName LIKE :%s AND a.lastName LIKE :%s)',
                    $alias, $alias, $firstNameParam, $lastNameParam
                ))
                ->setParameter($firstNameParam, '%' . $firstName . '%')
                ->setParameter($lastNameParam, '%' . $lastName . '%');
        } else {
            // If only one part, search in both firstName OR lastName
            $queryBuilder
                ->andWhere(sprintf(
                    '%s.author IS NOT NULL AND %s.author IN (SELECT a.id FROM App\Entity\Author a WHERE a.firstName LIKE :%s OR a.lastName LIKE :%s)',
                    $alias, $alias, $parameterName, $parameterName
                ))
                ->setParameter($parameterName, '%' . $value . '%');
        }
    }

    public function getDescription(string $resourceClass): array
    {
        return [
            'authorSearch' => [
                'property' => 'authorSearch',
                'type' => Type::BUILTIN_TYPE_STRING,
                'required' => false,
                'description' => 'Search books by author name (first name and/or last name)',
                'openapi' => [
                    'description' => 'Search books by author name (first name and/or last name)',
                    'type' => 'string',
                ],
            ],
        ];
    }
}
