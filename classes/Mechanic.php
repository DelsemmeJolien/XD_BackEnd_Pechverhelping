<?php
    namespace App;

    class Mechanic extends User {
        private string $enterpriseNumber;

        // getters
        public function getEnterpriseNumber(): string {
            return $this->enterpriseNumber;
        }

        // setters
        public function setEnterpriseNumber(string $enterpriseNumber){
            if (empty(trim($enterpriseNumber))) {
                throw new InvalidArgumentException("Enterprise number cannot be empty.");
            }
            $this->enterpriseNumber = trim($enterpriseNumber);
        }

        // openstaande oproepen ophalen
        public function getOpenCalls(): array {
           return Call::getOpenCalls();
        }

        // oproep aannemen
        public function acceptCall($call, int $minutes) {
            if ($minutes <= 0) {
                throw new Exception("Arrival time must be greater than zero.");
            }

            throw new Exception("Not implemented yet.");
        }

        // aantal 'no-shows' ophalen
        public function getNoShowCount(): int {
            throw new Exception("Not implemented yet.");
        }

    }