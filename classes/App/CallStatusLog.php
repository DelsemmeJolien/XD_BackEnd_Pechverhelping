<?php

    namespace App;

    //bewaard statuswijzigingen van een call
    class CallStatusLog
    {
        private int $id;
        private int $callId;
        private int $statusId;
        private string $changed_at;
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
            return $this->changed_at;
        }

        public function getStatusName(): string
        {
            return $this->statusName;
        }

        public function setId(int $id): void
        {
            $this->id = $id;
        }

        public function setcallId(int $callId): void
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

        public function setChangedAt(string $changed_at): void
        {
            $this->changed_at = $changed_at;
        }

        public function setStatusName(string $statusName): void
        {
            $this->statusName = $statusName;
        }

    }