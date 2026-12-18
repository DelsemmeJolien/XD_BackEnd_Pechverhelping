<?php
    namespace App;

    class Mechanic extends User {
        private string $enterpriseNumber;
        private int $addressId;

        // getters
        public function getEnterpriseNumber(): string {
            return $this->enterpriseNumber;
        }

        public function getAddressId(): int {
            return $this->addressId;
        }

        // setters
        public function setEnterpriseNumber(string $enterpriseNumber){
            if (empty(trim($enterpriseNumber))) {
                throw new \Exception("Ondernemingsnummer mag niet leeg zijn.");
            }
            $this->enterpriseNumber = trim($enterpriseNumber);
        }

        public function setAddressId(int $addressId){
            if ($addressId <= 0) {
                throw new \Exception("Ongeldig adres ID.");
            }
            $this->addressId = $addressId;
        }

        // openstaande oproepen ophalen
        public function getOpenCalls(): array {
           return Call::getOpenCalls();
        }

        // oproep aannemen
        public function acceptCall($call, int $minutes) {
            if ($minutes <= 0) {
                throw new \Exception("De aankomsttijd moet groter zijn dan nul.");
            }

            throw new \Exception("Nog niet geïmplementeerd.");
        }

        // aantal 'no-shows' ophalen
        public function getNoShowCount(): int {
            throw new \Exception("Nog niet geïmplementeerd.");
        }

    }