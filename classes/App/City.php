<?php
    namespace App;

    class City {
        private ?int $id = null;
        private string $name;
        private string $postalCode;

        // Getters
        public function getId(): ?int {
            return $this->id;
        }

        public function getName(): string {
            return $this->name;
        }

        public function getPostalCode(): string {
            return $this->postalCode;
        }

        // Setters
        public function setName(string $name) {
            $name = trim($name);

            if (empty($name)) {
                throw new \InvalidArgumentException("Gemeentenaam mag niet leeg zijn.");
            }

            if (mb_strlen($name) > 255) {
                throw new \InvalidArgumentException("Gemeentenaam mag niet langer zijn dan 255 tekens.");
            }

            $this->name = $name;
        }

        public function setPostalCode(string $postalCode) {
            $postalCode = trim($postalCode);

            if (empty($postalCode)) {
                throw new \InvalidArgumentException("Postcode mag niet leeg zijn.");
            }

            if (mb_strlen($postalCode) > 10) {
                throw new \InvalidArgumentException("Postcode mag niet langer zijn dan 10 tekens.");
            }

            $this->postalCode = $postalCode;
        }

        // Functies

        public static function getById(int $id): ?City {
            $conn = Db::getConnection();

            $stmt = $conn->prepare("SELECT * FROM cities WHERE id = :id");
            $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $data ? self::fromRow($data) : null;
        }

        // Maak een City-object van een database rij
        private static function fromRow(array $row): City {
            $city = new City();

            $city->id = (int)$row['id'];
            $city->setName($row['name']);
            $city->setPostalCode($row['postal_code']);

            return $city;
        }

        // Haal alle steden op uit de database
        public static function getAllCities(): array {
            $conn = Db::getConnection();

            $stmt = $conn->query("SELECT * FROM cities ORDER BY name");
            $cities = [];

            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $cities[] = self::fromRow($row);
            }

            return $cities;
        }

    }