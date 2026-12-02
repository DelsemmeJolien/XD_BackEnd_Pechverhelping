<?php
    class Call {
        private int $id;
        private int $membershipId;
        private int $statusId;
        private int $urgencyId;
        private float $latidue;
        private float $longitude;
        private string $address;
        private string $description;
        private string $closingNote;
        private string $createdAt;

        //Getters
        public function getId()
        {
            return $this->id;
        }

        public function getMembershipId()
        {
            return $this->membershipId;
        }

        public function getStatusId()
        {
            return $this->statusId;
        }

        public function getUrgencyId()
        {
            return $this->urgencyId;
        }

        public function getLatidue()
        {
            return $this->latidue;
        }

        public function getLongitude()
        {
            return $this->longitude;
        }

        public function getAddress()
        {
            return $this->address;
        }

        public function getDescription()
        {
            return $this->description;
        }

        public function getClosingNote()
        {
            return $this->closingNote;
        }

        public function getCreatedAt()
        {
            return $this->createdAt;
        }

        //Setters
        public function setId($id)
        {
            $this->id = $id;
        }

        public function setMembershipId($membershipId)
        {
            $this->membershipId = $membershipId;
        }

        public function setStatusId($statusId)
        {
            $this->statusId = $statusId;
        }

        public function setUrgencyId($urgencyId)
        {
            $this->urgencyId = $urgencyId;
        }

        public function setLatidue($latidue)
        {
            $this->latidue = $latidue;
        }

        public function setLongitude($longitude)
        {
            $this->longitude = $longitude;
        }

        public function setAddress($address)
        {
            $this->address = $address;
        }

        public function setdescription($description)
        {
            $this->description = $description;
        }

        public function setClosingNote($closingNote)
        {
            $this->closingNote = $closingNote;
        }

        public function setCreatedAt($createdAt)
        {
            $this->createdAt = $createdAt;
        }
    }