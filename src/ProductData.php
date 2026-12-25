<?php
declare(strict_types=1);

namespace Lombard;

/** The fields passed together when an admin saves a product. */
final readonly class ProductData
{
    private function __construct(
        public string $name,
        public string $shortDescription,
        public string $description,
        public float $price,
        public string $image,
        public string $category,
        public int $quantity,
    ) {}

    public static function fromPost(array $form): self
    {
        return new self(
            $form['name'],
            $form['short_description'],
            $form['description'],
            (float) $form['price'],
            $form['image'],
            $form['category'],
            (int) $form['quantity'],
        );
    }

    /** Values in the order expected by the product INSERT and UPDATE statements. */
    public function toSqlParameters(): array
    {
        return [
            $this->name,
            $this->shortDescription,
            $this->description,
            $this->price,
            $this->image,
            $this->category,
            $this->quantity,
        ];
    }
}
