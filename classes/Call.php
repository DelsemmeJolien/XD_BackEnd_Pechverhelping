<?php
    class Call {
        //call statusen
        public const STATUS_OPEN            = 1;
        public const STATUS_IN_BEHANDELING  = 2;
        public const STATUS_TER_PLAATSE     = 3;
        public const STATUS_AFGESLOTEN      = 4;
        public const STAUS_GEANNULEERD      = 5;

        //welke status komt na welke status
        private const STATUS_FLOW = [
            self::STATUS_OPEN => [self::STATUS_IN_BEHANDELING, self::STAUS_GEANNULEERD],
            self::STATUS_IN_BEHANDELING => [self::STATUS_TER_PLAATSE, self::STAUS_GEANNULEERD],
            self::STATUS_TER_PLAATSE => [self::STATUS_AFGESLOTEN],
            self::STATUS_AFGESLOTEN => [],
            self::STAUS_GEANNULEERD => []
        ];

        //variabelen
        private int $id;
        private int $membershipId;
        private int $categoryId;
        private int $statusId = self::STATUS_OPEN;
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

        public function getCategoryId()
        {
            return $this->categoryId;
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

        public function setCategoryId($categoryId)
        {
            $this->categoryId = $categoryId;
        }

        public function setStatusId($statusId)
        {
            $this->statusId = $statusId;
        }

        public function setUrgencyId($urgencyId)
        {
            $this->urgencyId = $urgencyId;
        }

        public function setLocation(float $latidue, float $longitude)
        {
            if(($latidue === null) !== ($longitude === null)){
                throw new InvalidArgumentException("Ongeldige breedtegraad. De waarde moet tussen -90 en 90 liggen.");
            }

            if( $latidue !== null && ($latidue < -90 || $latidue > 90) || 
                $longitude !== null && ($longitude < -180 || $longitude > 180) ){
                throw new InvalidArgumentException("Ongeldige gps-coördinaten.");
            }

            $this->latidue = $latidue;
            $this->longitude = $longitude;
        }

        public function setAddress($address)
        {
            $address = trim($address);
            $this->address = $address;
        }

        public function setDescription($description)
        {
            $description = trim($description);

            if($description !== null && mb_strlen($description) > 500){
                throw new InvalidArgumentException("Ongeldige omschrijving. De omschrijving mag maximaal 500 tekens bevatten.");
            }

            $this->description = $description;
        }

        public function setClosingNote($closingNote)
        {
            $closingNote = trim($closingNote);

            if($closingNote !== null && mb_strlen($closingNote) > 500){
                throw new InvalidArgumentException("Ongeldige afsluitnotitie. De afsluitnotitie mag maximaal 500 tekens bevatten.");
            }

            $this->closingNote = $closingNote;
        }

        public function setCreatedAt($createdAt)
        {
            $this->createdAt = $createdAt;
        }

        //Functions

        // klant:
        //   maakt oproep met create()
        //   ziet oproepen met getByCustomer()
        //   kan oproep annuleren met cancel()  
        public function create(int $customerId){
            //contoleer of klant actief is
            if($this->id != null){
                throw new Exception("Deze oproep bestaat al.");
            }

            //controleer of er een locatie is meegegeven
            if($this->latidue === null || $this->longitude === null || $this->address === null){
                throw new Exception("Deel je gps-locatie of vul een adres in.");
            }

            //controleer of er een omschrijving is meegegeven ?

            $conn = Db::getConnection();
            $conn->beginTransaction(); //???

            try{
                $stmt = $conn->prepare(
                    'INSERT INTO calls (
                        fk_membership_id, 
                        fk_category_id, 
                        fk_urgency_id, 
                        fk_status_id
                        latidue, 
                        longitude, 
                        address, 
                        description, 
                        created_at)
                    VALUES (
                        :membership_id, 
                        :category_id,
                        :urgency_id,
                        :status_id, 
                        :latidue,
                        :longitude,
                        :address,
                        :description,
                        :created_at'
                );
                $stmt->execute([
                    ':membership_id' => $this->membershipId,
                    ':category_id' => $this->categoryId,
                    ':urgency_id' => $this->urgencyId,
                    ':status_id' => $this->statusId,
                    ':latidue' => $this->latidue,
                    ':longitude' => $this->longitude,
                    ':address' => $this->address,
                    ':description' => $this->description,
                    ':created_at' => date('Y-m-d H:i:s')
                ]);

                $this->id = $conn->lastInsertId();
                $this->statusId = self::STATUS_OPEN;
                $this->logStatus(self::STATUS_OPEN);

                $conn->commit();

            } catch (Exception $e) {
                $conn->rollback();
                throw $e;
            }

            return $this->id;
        }


        //pechverhelper:
        //  ziet oproepen met getOpenCalls()
        //  ziet eigen oproeken met getByMechanic()
        //  past status aan met updateStatus()
        //  sluit oproep af met close()
        //  voegt notitie toe met addNote()


        //hulpfuncties

        //logt statuswijziging in call_status_log
        private function logStatus(int $statusId){
            $conn = Db::getConnection();
            $stmt = $conn->prepare(
                'INSERT INTO call_status_log (fk_call_id, fk_status_id, changed_at)
                VALUES (:call_id, :status_id, :changed_at)'
            );
            $stmt->execute([
                ':call_id' => $this->id,
                ':status_id' => $statusId,
                ':changed_at' => date('Y-m-d H:i:s'),
            ]);
        }

    }