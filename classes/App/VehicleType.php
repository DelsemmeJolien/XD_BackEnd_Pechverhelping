<?php   
    namespace App;

    class VehicleType {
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
                throw new \InvalidArgumentException("Voertuigtype mag niet leeg zijn.");
            }

            if (mb_strlen($name) > 255) {
                throw new \InvalidArgumentException("Voertuigtype mag niet langer zijn dan 255 tekens.");
            }

            $this->name = $name;
        }

        // Functies
        public static function getById(int $id): ?VehicleType {
            $conn = Db::getConnection();

            $stmt = $conn->prepare("SELECT * FROM vehicle_types WHERE id = :id");
            $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $data ? self::fromRow($data) : null;
        }

        private static function fromRow(array $row): VehicleType {
            $vehicleType = new VehicleType();
            $vehicleType->id = (int) $row['id'];
            $vehicleType->setName($row['name']);

            return $vehicleType;
        }

        public static function getAllVehicleTypes(): array {
            $conn = Db::getConnection();

            $stmt = $conn->query("SELECT * FROM vehicle_types ORDER BY name ASC");
            $vehicleTypes = [];

            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $vehicleTypes[] = self::fromRow($row);
            }

            return $vehicleTypes;
        }
    }