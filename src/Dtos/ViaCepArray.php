<?php
declare(strict_types=1);

namespace Zanchi\ViaCep\Dtos;

class ViaCepArray implements \JsonSerializable, \Countable, \ArrayAccess
{
    private array $data;

    public function __construct(array $data = [])
    {
        $this->data = [];

        foreach ($data as $item) {
            $this->add($item);
        }
    }

    public static function fromArray(array $data): self
    {
        $rows = new self();

        foreach ($data as $item) {
            $rows->add(ViaCepDto::fromArray($item));
        }

        return $rows;
    }

    public function add(ViaCepDto $dto): self
    {
        $this->data[] = $dto;

        return $this;
    }

    public function count(): int
    {
        return count($this->data);
    }

    public function all(): array
    {
        return $this->data;
    }

    public function jsonSerialize(): array
    {
        return array_map(static function (ViaCepDto $dto): array {
            return $dto->jsonSerialize();
        }, $this->data);
    }

    public function offsetExists($offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet($offset): ?ViaCepDto
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet($offset, $value): void
    {
        if (!$value instanceof ViaCepDto) {
            throw new \InvalidArgumentException('Value must be an instance of ViaCepDto');
        }

        if ($offset === null) {
            $this->data[] = $value;
            return;
        }

        $this->data[$offset] = $value;
    }

    public function offsetUnset($offset): void
    {
        unset($this->data[$offset]);
    }
}