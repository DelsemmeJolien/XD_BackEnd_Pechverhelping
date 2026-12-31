<?php
    namespace App;

    class Brand {
        private ?int $id = null;
        private string $name;

        // Getters
        public function getId(): ?int {
            return $this->id;
        }

        public function getName(): string {
            return $this->name;
        }

        // Setters
        public function setName(string $name) {
            $name = trim($name);

            if (empty($name)) {
                throw new \InvalidArgumentException("Merknaam mag niet leeg zijn.");
            }

            if (mb_strlen($name) > 255) {
                throw new \InvalidArgumentException("Merknaam mag niet langer zijn dan 255 tekens.");
            }

            $this->name = $name;
        }

        // Functies

        // Haal een merk op basis van zijn ID
        public static function getById(int $id): ?Brand {
            $conn = Db::getConnection();

            $stmt = $conn->prepare("SELECT * FROM brands WHERE id = :id");
            $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $data ? self::fromRow($data) : null;
        }

        // maak een Brand-object van een databaserij
        private static function fromRow(array $row): Brand {
            $brand = new Brand();
            $brand->id = (int) $row['id'];
            $brand->setName($row['name']);

            return $brand;
        }

        // Haal alle merken op uit de database
        public static function getAllBrands(): array {
            $conn = Db::getConnection();

            $stmt = $conn->query("SELECT * FROM brands ORDER BY name ASC");
            $brandsData = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $brands = [];
            foreach ($brandsData as $brandData) {
                $brands[] = self::fromRow($brandData);
            }

            return $brands;
        }
    }