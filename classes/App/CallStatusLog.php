<?php

    namespace App;

    //bewaard statuswijzigingen van een call
    class CallStatusLog
    {
        private int $id;
        private int $callId;
        private int $statusId;
        private string $changedAt;
        private string $statusName;

        //GETTERS & SETTERS
        public function getId(): int
        {
            return $this->id;
        }

        public function getCallId(): int
        {
            return $this->callId;
        }

        public function getStatusId(): int
        {
            return $this->statusId;
        }

        public function getChangedAt(): string
        {
            return $this->changedAt;
        }

        public function getStatusName(): string
        {
            return $this->statusName;
        }

        public function setId(int $id): void
        {
            $this->id = $id;
        }

        public function setCallId(int $callId): void
        {
            if($callId < 1) {
                throw new \InvalidArgumentException("Ongeldige oproep.");
            }
            $this->callId = $callId;
        }

        public function setStatusId(int $statusId): void
        {
            if($statusId < 1) {
                throw new \InvalidArgumentException("Ongeldige status.");
            }
            $this->statusId = $statusId;
        }

        public function setChangedAt(string $changedAt): void
        {
            $this->changedAt = $changedAt;
        }

        public function setStatusName(string $statusName): void
        {
            $this->statusName = $statusName;
        }

        //FUNCTIONS
        //schrijft statuswijziging van een call naar de database
        //word opgeroepen vanuit de Call class wanneer de status van een call wordt gewijzigd
        public static function create(int $callId, int $statusId): void
        {
            $log = new CallStatusLog();
            $log->setCallId($callId);
            $log->setStatusId($statusId);

            $conn = Db::getConnection();
            $stmt = $conn->prepare(
                "INSERT INTO call_status_logs (
                fk_call_id, 
                fk_status_id, 
                changed_at) 
                VALUES (:call, :status, NOW())"
            );
            $stmt->bindValue(':call', $log->getCallId());
            $stmt->bindValue(':status', $log->getStatusId());
            $stmt->execute();
        }

        //volledige geschiedenis van een oproep oproepen, oudste eerst
        public static function getCallHistory(int $callId): array
        {
            $conn = Db::getConnection();
            $stmt = $conn->prepare(
                "SELECT csl.id, csl.fk_call_id, csl.fk_status_id, csl.changedAt, cs.name AS status_name
                FROM call_status_logs AS csl
                JOIN call_status AS cs ON csl.fk_status_id = cs.id
                WHERE csl.fk_call_id = :callId
                ORDER BY csl.changedAt ASC, csl.id ASC"
            );
            $stmt->bindValue(':callId', $callId);
            $stmt->execute();

            $logs = [];
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $logs[] = self::fromRow($row);
            }
            return $logs;
        }

        //maak object van database rij
        private static function fromRow(array $row): CallStatusLog
        {
            $log = new CallStatusLog();
            $log->id = (int)$row['id'];
            $log->callId = (int)$row['fk_call_id'];
            $log->statusId = (int)$row['fk_status_id'];
            $log->changedAt = $row['changed_at'];
            $log->statusName = $row['status_name'] ?? null;
            return $log;
        }

    }