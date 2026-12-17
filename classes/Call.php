<?php
    namespace App;

    class Call {
        //call statusen
        public const STATUS_OPEN            = 1;
        public const STATUS_IN_BEHANDELING  = 2;
        public const STATUS_TER_PLAATSE     = 3;
        public const STATUS_AFGESLOTEN      = 4;
        public const STATUS_GEANNULEERD      = 5;

        //welke status komt na welke status
        private const STATUS_FLOW = [
            self::STATUS_OPEN => [self::STATUS_IN_BEHANDELING, self::STATUS_GEANNULEERD],
            self::STATUS_IN_BEHANDELING => [self::STATUS_TER_PLAATSE, self::STATUS_GEANNULEERD],
            self::STATUS_TER_PLAATSE => [self::STATUS_AFGESLOTEN],
            self::STATUS_AFGESLOTEN => [],
            self::STATUS_GEANNULEERD => []
        ];

        //VARIABLES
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

        //GETTERS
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

        //SETTERS
        public function setId(int $id)
        {
            $this->id = $id;
        }

        public function setMembershipId(int $membershipId)
        {
            $this->membershipId = $membershipId;
        }

        public function setCategoryId(int $categoryId)
        {
            $this->categoryId = $categoryId;
        }

        public function setStatusId(int $statusId)
        {
            $this->statusId = $statusId;
        }

        public function setUrgencyId(int $urgencyId)
        {
            $this->urgencyId = $urgencyId;
        }

        public function setLocation(float $latidue, float $longitude)
        {
            if(($latidue === null) !== ($longitude === null)){
                throw new \InvalidArgumentException("Ongeldige breedtegraad. De waarde moet tussen -90 en 90 liggen.");
            }

            if( $latidue !== null && ($latidue < -90 || $latidue > 90) || 
                $longitude !== null && ($longitude < -180 || $longitude > 180) ){
                throw new \InvalidArgumentException("Ongeldige gps-coördinaten.");
            }

            $this->latidue = $latidue;
            $this->longitude = $longitude;
        }

        public function setAddress(string $address)
        {
            $address = trim($address);
            $this->address = $address;
        }

        public function setDescription(string $description)
        {
            $description = trim($description);

            if($description !== null && mb_strlen($description) > 500){
                throw new \InvalidArgumentException("Ongeldige omschrijving. De omschrijving mag maximaal 500 tekens bevatten.");
            }

            $this->description = $description;
        }

        public function setClosingNote(string $closingNote)
        {
            $closingNote = trim($closingNote);

            if($closingNote !== null && mb_strlen($closingNote) > 500){
                throw new \InvalidArgumentException("Ongeldige afsluitnotitie. De afsluitnotitie mag maximaal 500 tekens bevatten.");
            }

            $this->closingNote = $closingNote;
        }

        public function setCreatedAt(string $createdAt)
        {
            $this->createdAt = $createdAt;
        }

        //FUNCTIONS

        // klant:
        //   maakt oproep met create()
        //   kan oproep annuleren met cancel()  
        //   ziet oproepen met getByCustomer()
        public function create(int $customerId){
            //contoleer of klant actief is
            if($this->id != null){
                throw new \Exception("Deze oproep bestaat al.");
            }

            //controleer of er een locatie is meegegeven
            if($this->latidue === null || $this->longitude === null || $this->address === null){
                throw new \Exception("Deel je gps-locatie of vul een adres in.");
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

            } catch (\Throwable $e) {
                $conn->rollback();
                throw $e;
            }

            return $this->id;
        }

        public function cancel(){
            $this->updateStatus(self::STATUS_GEANNULEERD);
        }

        public static function getByCustomer(int $customerId){
            $conn = Db::getConnection();

            $stmt = $conn->prepare(self::overviewSelect() . '
                WHERE v.fk_customer_id = :customer_id
                ORDER BY c.created_at DESC');
            $stmt->bindValue(':customer_id', $customerId);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        //pechverhelper:
        //  ziet oproepen met getOpenCalls() -> tonen met AJAX??
        //  ziet eigen oproeken met getByMechanic()
        //  past status aan met updateStatus()
        //  sluit oproep af met close()
        //  voegt notitie toe met addNote()
        public static function getOpenCalls(){
            $conn = Db::getConnection();

            $stmt = $conn->prepare(self::overviewSelect() . ' 
                WHERE c.fk_status_id = :open
                ORDER BY c.fk_urgency_id DESC, c.created_at ASC');
            $stmt->bindValue(':open', self::STATUS_OPEN);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public static function getByMechanic(int $mechanicId){
            $conn = Db::getConnection();

            $stmt = $conn->prepare(self::overviewSelect() . ' 
                JOIN call_assignments ca ON c.id = ca.fk_call_id
                WHERE c.fk_mechanic_id = :mechanic_id
                AND ca.is_no_show = FALSE
                ORDER BY c.created_at DESC');
            $stmt->bindValue(':mechanic_id', $mechanicId);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function updateStatus(int $newStatusId){

            if($this->id === null){
                throw new \Exception("Bewaar de oproep eerst voordat je de status wijzigt.");
            }

            if(!$this->canChangeto($newStatusId)){
                throw new \InvalidArgumentException("Deze statuswijziging is niet toegelaten.");
            }

            $conn = Db::getConnection();
            $conn->beginTransaction();
            try{
                $stmt = $conn->prepare('UPDATE calls SET fk_status_id = :status WHERE id = :id');
                $stmt->bindValue(':status', $newStatusId);
                $stmt->bindValue(':id', $this->id);
                $stmt->execute();

                $this->logStatus($newStatusId);
                $this->statusId = $newStatusId;

                $conn->commit();
            } catch(\Throwable $e){
                $conn->rollBack();
                throw $e;
            }

        }

        public function close(string $closingNote){

            $conn = Db::getConnection();
            $stmt = $conn->prepare('UPDATE calls SET closing_note = :closing_note WHERE id = :id');
            $stmt->bindValue(':closing_note', $closingNote);
            $stmt->bindValue(':id', $this->id);
            $stmt->execute();

            $this->setClosingNote($closingNote);
            $this->updateStatus(self::STATUS_AFGESLOTEN);
        }


        //HULPFUNCTIONS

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

        public function canChangeto(int $newStatusId){
            return in_array($newStatusId, self::STATUS_FLOW[$this->statusId] ?? []);
        }

        //statusgeschiedenis van oproep ophalen
        public function getStatusHistory(){
            $conn = Db::getConnection();
            $stmt = $conn->prepare(
                'SELECT s.name AS status, l.changed_at
                FROM call_status_log l
                JOIN statuses s ON l.fk_status_id = s.id
                WHERE l.fk_call_id = :call_id
                ORDER BY l.changed_at ASC, l.id ASC'
            );
            $stmt->execute([':call_id' => $this->id]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        //SELECT query voor gemeenschappelijk overzicht
        private static function overviewSelect(){
            return 'SELECT 
                c.id, c.created_at, c.address, c.latidue, c.longitude, c.description,
                c.fk_status_id, s.name AS status,
                c.fk_urgency_id u.name AS urgency,
                c.fk_category_id, cat.name AS category,
                v.plate_number
                FROM calls c
                JOIN statuses s ON c.fk_status_id = s.id
                JOIN urgencies u ON c.fk_urgency_id = u.id
                JOIN categories cat ON c.fk_category_id = cat.id
                JOIN memberships m ON c.fk_membership_id = m.id
                JOIN vehicles v ON m.fk_vehicle_id = v.id';
        }


        //NODIG ????

        //bestaande oproep opvragen
        public static function getById(int $id){
            $conn = Db::getConnection();
            $stmt = $conn->prepare('SELECT * FROM calls WHERE id = :id');
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        }

        //mogelijke statuswijzigingen ophalen (voor dropdown in UI)
        public function getAllowNextStatuses() {  }

        //beschrijving verplicht voor deze categorie?
        private function categoryRequiresDescription(){}

        //mag deze klant een oproep maken?
        private static function membershipBelongsToActiveCustomer(){}

        //databank rij omzetten naar object
        private static function fromRow(){}
    }