<?php
    namespace App;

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
        
        public function setId($id)
        {
            $this->id = $id;

            return $this;
        }

        public function setCallId($callId)
        {
            $this->callId = $callId;

            return $this;
        }

        public function setMechanicId($mechanicId)
        {
            $this->mechanicId = $mechanicId;

            return $this;
        }

        public function setAssignedAt($assignedAt)
        {
            $this->assignedAt = $assignedAt;

            return $this;
        }

        public function setEstArrivalMinutes($estArrivalMinutes)
        {
            if($estArrivalMinutes !== null && ($estArrivalMinutes < 1 || $estArrivalMinutes > 480)) {
                throw new \InvalidArgumentException("De geschatte aankomsttijd moet tussen 1 en 480 minuten liggen.");
            }

            $this->estArrivalMinutes = $estArrivalMinutes;

            return $this;
        }

        public function setCompletedAt($completedAt)
        {
            $this->completedAt = $completedAt;

            return $this;
        }

        public function setIsNoShow($isNoShow)
        {
            $this->isNoShow = $isNoShow;

            return $this;
        }
    }