<?php
    namespace App;

use DateTimeImmutable;

    class CallAssignment {
        private int $id;
        private int $callId;
        private int $mechanicId;
        private string $assignedAt;
        private int $estArrivalMinutes;
        private string $completedAt;
        private bool $isNoShow = false;

        //GETTERS & SETTERS
        public function getId()
        {
            return $this->id;
        }

        public function getCallId()
        {
            return $this->callId;
        }

        public function getMechanicId()
        {
            return $this->mechanicId;
        }

        public function getAssignedAt()
        {
            return $this->assignedAt;
        }

        public function getEstArrivalMinutes()
        {
            return $this->estArrivalMinutes;
        }

        public function getCompletedAt()
        {
            return $this->completedAt;
        }

        public function getIsNoShow()
        {
            return $this->isNoShow;
        }
        
        public function setId(int$id)
        {
            $this->id = $id;

            return $this;
        }

        public function setCallId(int $callId)
        {
            $this->callId = $callId;

            return $this;
        }

        public function setMechanicId(int $mechanicId)
        {
            $this->mechanicId = $mechanicId;

            return $this;
        }

        public function setAssignedAt(string $assignedAt)
        {
            $this->assignedAt = $assignedAt;

            return $this;
        }

        public function setEstArrivalMinutes(?int $estArrivalMinutes)
        {
            if($estArrivalMinutes !== null && ($estArrivalMinutes < 1 || $estArrivalMinutes > 480)) {
                throw new \InvalidArgumentException("De geschatte aankomsttijd moet tussen 1 en 480 minuten liggen.");
            }

            $this->estArrivalMinutes = $estArrivalMinutes;

            return $this;
        }

        public function setCompletedAt(?string $completedAt)
        {
            $this->completedAt = $completedAt;

            return $this;
        }

        public function setIsNoShow(bool $isNoShow)
        {
            $this->isNoShow = $isNoShow;

            return $this;
        }

        //FUNCTIONS

        //nieuwe call toewijzing aanmaken
        //call komt op "In behandeling"
        public static function create(int $callId, int $mechanicId, ?int $estArrivalMinutes): CallAssignment {
            
            if(self::getCurrentForCall($callId) !== null) {
                throw new \Exception("Deze oproep is al opgenomen door een pechverhelper.");
            }

            $callAssignment = new CallAssignment();
            $callAssignment->setCallId($callId);
            $callAssignment->setMechanicId($mechanicId);
            $callAssignment->setEstArrivalMinutes($estArrivalMinutes);

            $conn = Db::getConnection();
            $stmt = $conn->prepare("
                INSERT INTO call_assignments (
                    fk_call_id, 
                    fk_mechanic_id, 
                    assigned_at,
                    estimated_arrival_minutes,
                    is_no_show) 
                VALUES 
                    (:call, :mechanic, NOW(), :minutes, false)");
            $stmt->bindValue(':call', $callAssignment->getCallId());
            $stmt->bindValue(':mechanic', $callAssignment->getMechanicId());
            $stmt->bindValue(':minutes', $callAssignment->getEstArrivalMinutes());

            $stmt->execute();

            return $callAssignment;
            //return self::getById($conn->lastInsertId());
        }

        //call afhandelen

        //call sluiten na pechverhelping
        public function complete(): void {
            if($this->getCompletedAt() !== null) {
                throw new \Exception("Deze oproep is al afgehandeld.");
            }

            if($this->getIsNoShow()) {
                throw new \Exception("Deze oproep kan niet worden afgehandeld omdat de pechverhelper niet is komen opdagen.");
            }

            $conn = Db::getConnection();
            $stmt = $conn->prepare("
                UPDATE call_assignments 
                SET completed_at = NOW() 
                WHERE id = :id");
            $stmt->bindValue(':id', $this->getId());
            $stmt->execute();

            $this->setCompletedAt(date('Y-m-d H:i:s'));
        }

        //no show aanmelden, call opnieuw open zetten voor andere pechverhelpers
        public function reportNoShow(): void {
            if($this->isNoShow) {
                throw new \Exception("Deze oproep is al gemarkeerd als no-show.");
            }

            if($this->completedAt !== null) {
                throw new \Exception("Deze oproep is al afgehandeld en kan niet als no-show worden gemarkeerd.");
            }

            $call = Call::getById($this->callId);

            if($call === null || !$call->canChangeTo(Call::STATUS_OPEN)) {
                throw new \Exception("Je kan enkel een no-show melden zolang de oproep in behandeling is.");
            }

            $conn = Db::getConnection();
            $stmt = $conn->prepare("
                UPDATE call_assignments 
                SET is_no_show = TRUE
                WHERE id = :id");
            $stmt->bindValue(':id', $this->getId());
            $stmt->execute();

            $this->setIsNoShow(true);
            $call->updateStatus(Call::STATUS_OPEN);
        }

        //verwachte aankomtstijd
        public function getExpectedArrival(): ?DateTimeImmutable {
            if($this->estArrivalMinutes === null || $this->assignedAt === null) {
                return null;
            }

            $assignedAt = new \DateTime($this->assignedAt);
            $assignedAt->modify("+{$this->estArrivalMinutes} minutes");

            return new \DateTimeImmutable($assignedAt->format('Y-m-d H:i:s'));
        }

        //OTHER FUNCTIONS

        //huidige toewijziging ophalen voor een oproep
        public static function getCurrentForCall(int $callId): ?CallAssignment {
            $conn = Db::getConnection();
            $stmt = $conn->prepare("
                SELECT * FROM call_assignments 
                WHERE fk_call_id = :call 
                AND is_no_show = FALSE
                ORDER BY assigned_at DESC, id DESC
                LIMIT 1");
            $stmt->bindValue(':call', $callId);
            $stmt->execute();

            $result = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $result ? self::fromRow($result) : null;
        }

        //ophalen van een call assignment op basis van id
        public static function getById(int $id): ?CallAssignment {
            $conn = Db::getConnection();
            $stmt = $conn->prepare("SELECT * FROM call_assignments WHERE id = :id");
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            $result = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $result ? self::fromRow($result) : null;
        }

        //resultaat van database rij omzetten naar CallAssignment object
        private static function fromRow(array $row): CallAssignment {
            $callAssignment = new CallAssignment();
            $callAssignment->setId($row['id']);
            $callAssignment->setCallId($row['fk_call_id']);
            $callAssignment->setMechanicId($row['fk_mechanic_id']);
            $callAssignment->setAssignedAt($row['assigned_at']);
            $callAssignment->setEstArrivalMinutes($row['estimated_arrival_minutes']);
            $callAssignment->setCompletedAt($row['completed_at']);
            $callAssignment->setIsNoShow((bool)$row['is_no_show']);

            return $callAssignment;
        }
    }