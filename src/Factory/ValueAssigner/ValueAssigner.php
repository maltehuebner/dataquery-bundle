<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Factory\ValueAssigner;

use Doctrine\Persistence\ManagerRegistry;
use MalteHuebner\DataQueryBundle\Exception\EntityNotFoundException;
use MalteHuebner\DataQueryBundle\Exception\InvalidParameterValueException;
use MalteHuebner\DataQueryBundle\FieldList\ParameterFieldList\ParameterField;
use MalteHuebner\DataQueryBundle\FieldList\QueryFieldList\QueryField;
use MalteHuebner\DataQueryBundle\Parameter\ParameterInterface;
use MalteHuebner\DataQueryBundle\Query\QueryInterface;
use MalteHuebner\DataQueryBundle\RequestParameterList\RequestParameterList;

class ValueAssigner implements ValueAssignerInterface
{
    public function __construct(
        private readonly ManagerRegistry $managerRegistry
    )
    {

    }

    #[\Override]
    public function assignQueryPropertyValueFromRequest(RequestParameterList $requestParameterList, QueryInterface $query, QueryField $queryField): QueryInterface
    {
        if (!$requestParameterList->has($queryField->getParameterName())) {
            return $query;
        }

        $methodName = $queryField->getMethodName();
        $value = $requestParameterList->get($queryField->getParameterName());
        $type = $queryField->getType();

        switch ($type) {
            case ValueType::FLOAT:
                $query->$methodName((float)$value);
                break;

            case ValueType::INT:
                $value = $this->convertToInt($value, $queryField->getParameterName());
                $query->$methodName($value);
                break;

            case ValueType::STRING:
                $query->$methodName((string)$value);
                break;

            case ValueType::MIXED:
                $query->$methodName($value);
                break;

            default:
                $query = $this->assignEntityValueFromRepository($requestParameterList, $query, $queryField);
                break;
        }

        return $query;
    }

    #[\Override]
    public function assignParameterPropertyValueFromRequest(RequestParameterList $requestParameterList, ParameterInterface $parameter, ParameterField $parameterField): ParameterInterface
    {
        if (!$parameterField->hasParameterName() || !$requestParameterList->has($parameterField->getParameterName())) {
            return $parameter;
        }

        $methodName = $parameterField->getMethodName();
        $value = $requestParameterList->get($parameterField->getParameterName());
        $type = $parameterField->getType();

        switch ($type) {
            case ValueType::FLOAT:
                $parameter->$methodName((float)$value);
                break;

            case ValueType::INT:
                $value = $this->convertToInt($value, $parameterField->getParameterName());
                $parameter->$methodName($value);
                break;

            case ValueType::STRING:
                $parameter->$methodName((string)$value);
                break;

            case ValueType::MIXED:
                $parameter->$methodName($value);
                break;
        }

        return $parameter;
    }

    protected function assignEntityValueFromRepository(RequestParameterList $requestParameterList, QueryInterface $query, QueryField $queryField): QueryInterface
    {
        $parameterName = $queryField->getParameterName();
        $entityClass = $queryField->getType();

        if (!$requestParameterList->has($parameterName)) {
            return $query;
        }

        $queryParameterValue = $requestParameterList->get($parameterName);

        if ($queryField->getRepository()) {
            $repository = $this->managerRegistry->getRepository($queryField->getRepository());
        } else {
            $repository = $this->managerRegistry->getRepository($entityClass);
        }

        if (!$repository) {
            throw new \RuntimeException(sprintf('No repository found for class %s', $entityClass));
        }

        if ($queryField->getRepositoryMethod()) {
            $methodName = $queryField->getRepositoryMethod();
        } else {
            $methodName = 'find';
        }

        $entity = $repository->$methodName($queryParameterValue);

        if (null !== $entity && $queryField->getAccessor()) {
            $accessMethodName = $queryField->getAccessor();
            $entity = $entity->$accessMethodName();
        }

        if (null === $entity) {
            throw new EntityNotFoundException($parameterName, (string) $queryParameterValue);
        }

        $setMethodName = $queryField->getMethodName();
        $query->$setMethodName($entity);

        return $query;
    }

    protected function convertToInt(string $stringValue, string $parameterName): int
    {
        $stringValue = trim($stringValue);

        if (!preg_match('/^-?\d+$/', $stringValue)) {
            throw new InvalidParameterValueException($parameterName, $stringValue, 'integer');
        }

        // Führende Nullen (month=06) sind erlaubt, filter_var() lehnt sie ab. Zahlen
        // jenseits von PHP_INT_MAX würde (int) dagegen stillschweigend kappen.
        $value = filter_var(preg_replace('/^(-?)0+(?=\d)/', '$1', $stringValue), FILTER_VALIDATE_INT);

        if (false === $value) {
            throw new InvalidParameterValueException($parameterName, $stringValue, 'integer');
        }

        return $value;
    }
}
