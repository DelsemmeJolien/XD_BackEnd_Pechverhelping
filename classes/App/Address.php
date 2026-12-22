<?php
    namespace App;

    class Address {
        private ?int $id = null;
        private int $cityId;
        private string $street;
        private string $houseNumber;
        private ?string $busNumber = null;

        // Getters
        public function getId(): ?int {
            return $this->id;
        }

        public function getCityId(): int {
            return $this->cityId;
        }

        public function getStreet(): string {
            return $this->street;
        }

        public function getHouseNumber(): string {
            return $this->houseNumber;
        }

        public function getBusNumber(): ?string {
            return $this->busNumber;
        }


        // Setters
        public function setCityId(int $cityId) {
            if ($cityId <= 0) {
                throw new \InvalidArgumentException("Gemeente ID moet een positief geheel getal zijn.");
            }
            $this->cityId = $cityId;
        }

        public function setStreet(string $street) {
            $street = trim($street);

            if (empty($street)) {
                throw new \InvalidArgumentException("Straatnaam mag niet leeg zijn.");
            }

            if (mb_strlen($street) > 255) {
                throw new \InvalidArgumentException("Straatnaam mag niet langer zijn dan 255 tekens.");
            }

            $this->street = $street;
        }

        public function setHouseNumber(string $houseNumber) {
            $houseNumber = trim($houseNumber);

            if ($houseNumber === '') {
                throw new \InvalidArgumentException("Huisnummer mag niet leeg zijn.");
            }

            if (mb_strlen($houseNumber) > 10) {
                throw new \InvalidArgumentException("Huisnummer mag niet langer zijn dan 10 tekens.");
            }

            $this->houseNumber = $houseNumber;
        }

        public function setBusNumber(?string $busNumber) {
            // Bij deze setter mag de waarde leeg zijn, omdat niet iedereen een busnummer heeft
            $busNumber = trim($busNumber ?? '');

            if (mb_strlen($busNumber) > 10) {
                throw new \InvalidArgumentException("Busnummer mag niet langer zijn dan 10 tekens.");
            }

            // Als het busnummer leeg is, zetten we het op null
            $this->busNumber = $busNumber === '' ? null : $busNumber;
        }

        // Functies

        // adres opslaan in de database
        public function save(): int {
            if (!isset($this->cityId, $this->street, $this->houseNumber)) {
                throw new \Exception("Adresgegevens zijn niet volledig.");
            }

            $conn = Db::getConnection();

            if ($this->id === null) {
                // Nieuw adres toevoegen
                $stmt = $conn->prepare(
                    "INSERT INTO addresses (fk_city_id, street, house_number, bus_number)
                    VALUES (:city_id, :street, :house_number, :bus_number)"
                );

                $stmt->bindValue(':city_id', $this->cityId);
                $stmt->bindValue(':street', $this->street);
                $stmt->bindValue(':house_number', $this->houseNumber);
                $stmt->bindValue(':bus_number', $this->busNumber);

                $stmt->execute();

                $this->id = (int)$conn->lastInsertId();

            } else {
                // Bestaand adres aanpassen
                $stmt = $conn->prepare(
                    "UPDATE addresses
                    SET fk_city_id = :city_id, street = :street, house_number = :house_number, bus_number = :bus_number
                    WHERE id = :id"
                );

                $stmt->bindValue(':city_id', $this->cityId);
                $stmt->bindValue(':street', $this->street);
                $stmt->bindValue(':house_number', $this->houseNumber);
                $stmt->bindValue(':bus_number', $this->busNumber);
                $stmt->bindValue(':id', $this->id);

                $stmt->execute();
            }

            return $this->id;
        }

        public static function getById(int $id): ?Address {
            // Haal het adres op uit de database
            $conn = Db::getConnection();

            $stmt = $conn->prepare("SELECT * FROM addresses WHERE id = :id");
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            $addressData = $stmt->fetch(\PDO::FETCH_ASSOC);

            // Als er geen adres gevonden is, return null (verkorte versie van if-else)
            return $addressData ? self::fromRow($addressData) : null;
        }

        private static function fromRow(array $row): Address {
            $address = new Address();

            $address->id = (int)$row['id'];
            $address->setCityId((int)$row['fk_city_id']);
            $address->setStreet($row['street']);
            $address->setHouseNumber($row['house_number']);
            $address->setBusNumber($row['bus_number']);

            return $address;
        }
    }
