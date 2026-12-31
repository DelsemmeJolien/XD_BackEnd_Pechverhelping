<?php
    namespace App;

    class VehicleModel {
        private ?int $id = null;
        private int $brandId;
        private string $name;

        // Getters
        public function getId(): ?int {
            return $this->id;
        }

        public function getName(): string {
            return $this->name;
        }

        public function getBrandId(): int {
            return $this->brandId;
        }


        // Setters
        public function setName(string $name) {
            $name = trim($name);

            if (empty($name)) {
                throw new \InvalidArgumentException("Modelnaam mag niet leeg zijn.");
            }

            if (mb_strlen($name) > 255) {
                throw new \InvalidArgumentException("Modelnaam mag niet langer zijn dan 255 tekens.");
            }

            $this->name = $name;
        }

        public function setBrandId(int $brandId) {
            if ($brandId <= 0) {
                throw new \InvalidArgumentException("Merk ID moet een positief geheel getal zijn.");
            }

            $this->brandId = $brandId;
        }


        // Functies

        // Haal een model op basis van zijn ID
        public static function getById(int $id): ?VehicleModel {
            $conn = Db::getConnection();

            $stmt = $conn->prepare("SELECT * FROM models WHERE id = :id");
            $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $data ? self::fromRow($data) : null;
        }

        // Maak een VehicleModel-object van een databaserij
        private static function fromRow(array $row): VehicleModel {
            $model = new VehicleModel();

            $model->id = (int)$row['id'];
            $model->setBrandId((int)$row['fk_brand_id']);
            $model->setName($row['name']);

            return $model;
        }

        // Haal alle modellen op uit de database
        public static function getAllModels(): array {
            $conn = Db::getConnection();

            $stmt = $conn->query("SELECT * FROM models ORDER BY name ASC");
            $modelsData = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $models = [];

            foreach ($modelsData as $modelData) {
                $models[] = self::fromRow($modelData);
            }

            return $models;
        }

        // Haal alle modellen van een specifiek merk op
        public static function getByBrandId(int $brandId): array {
            $conn = Db::getConnection();

            $stmt = $conn->prepare("SELECT * FROM models WHERE fk_brand_id = :brand_id ORDER BY name ASC");
            $stmt->bindValue(':brand_id', $brandId, \PDO::PARAM_INT);
            $stmt->execute();

            $modelsData = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $models = [];

            foreach ($modelsData as $modelData) {
                $models[] = self::fromRow($modelData);
            }

            return $models;
        }
    }